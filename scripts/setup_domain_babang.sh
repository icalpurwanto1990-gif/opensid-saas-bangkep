#!/bin/bash

# ==============================================================================
# SKRIP OTOMASI DOMAIN & SSL PRODUKSI: babang-bulagiselatan.desa.id
# Mendukung Direct DNS maupun di balik Cloudflare Proxy (Flexible/Full/Strict).
# Aman dijalankan berulang kali (idempoten) dan terisolasi dari umkmku.online.
# Penggunaan di VPS: sudo bash /var/www/opensid-saas/scripts/setup_domain_babang.sh
# ==============================================================================

set -e

DOMAIN="babang-bulagiselatan.desa.id"
WWW_DOMAIN="www.babang-bulagiselatan.desa.id"
VPS_IP="148.230.102.95"
EMAIL="pemdes@babang-bulagiselatan.desa.id"
PROJECT_DIR="/var/www/opensid-saas"
SRC_CONF="${PROJECT_DIR}/docker/nginx/host-${DOMAIN}.conf"
NGINX_AVAIL="/etc/nginx/sites-available/${DOMAIN}"
NGINX_ENABLED="/etc/nginx/sites-enabled/${DOMAIN}"

echo "======================================================================"
echo "  🌐 PERSIAPAN DOMAIN & SSL (CLOUDFLARE-AWARE): ${DOMAIN}"
echo "======================================================================"

if ! command -v nginx >/dev/null 2>&1; then
    echo "⚠️ Nginx host tidak ditemukan di VPS ini. Melewati konfigurasi vhost host."
    exit 0
fi

if [ ! -f "${SRC_CONF}" ]; then
    echo "❌ File template vhost tidak ditemukan: ${SRC_CONF}"
    exit 1
fi

# 1. Pastikan direktori webroot certbot tersedia
mkdir -p /var/www/certbot/.well-known/acme-challenge
chmod -R 755 /var/www/certbot

# 2. Pasang atau perbarui vhost tanpa merusak blok SSL aktif
if [ -f "${NGINX_AVAIL}" ] && grep -q "ssl_certificate" "${NGINX_AVAIL}"; then
    echo "✅ [1/4] Vhost ${DOMAIN} dengan SSL HTTPS sudah terpasang — mempertahankan konfigurasi SSL aktif."
else
    echo "🔧 [1/4] Memasang vhost Nginx Host (Cloudflare-aware) untuk ${DOMAIN} -> 127.0.0.1:8091..."
    cp "${SRC_CONF}" "${NGINX_AVAIL}"
    ln -sf "${NGINX_AVAIL}" "${NGINX_ENABLED}"
fi

# 3. Uji konfigurasi Nginx sebelum reload (aman — tidak mengganggu umkmku.online)
echo "🧪 [2/4] Menguji konfigurasi Nginx (nginx -t)..."
if nginx -t; then
    systemctl reload nginx
    echo "✅ Nginx host berhasil di-reload! Vhost ${DOMAIN} aktif & terisolasi."
else
    echo "❌ Pengujian nginx -t gagal! Membatalkan perubahan agar layanan lain tetap aman."
    exit 1
fi

# 4. Uji konektivitas HTTP-01 Challenge (mendukung Direct IP maupun Cloudflare Proxy!)
echo "🔍 [3/4] Memeriksa keterjangkauan HTTP-01 untuk ${DOMAIN} (Direct / Cloudflare Proxy)..."
PROBE_TOKEN="babang-origin-ok-$(date +%s)"
PROBE_FILE="/var/www/certbot/.well-known/acme-challenge/babang-probe.txt"
echo -n "${PROBE_TOKEN}" > "${PROBE_FILE}"
chmod 644 "${PROBE_FILE}"

RESOLVED_IP=$(getent ahostsv4 "${DOMAIN}" 2>/dev/null | awk '{print $1}' | head -n 1 || true)
ROOT_PROBE=$(curl -fsS --max-time 8 "http://${DOMAIN}/.well-known/acme-challenge/babang-probe.txt" 2>/dev/null || true)
WWW_PROBE=$(curl -fsS --max-time 8 "http://${WWW_DOMAIN}/.well-known/acme-challenge/babang-probe.txt" 2>/dev/null || true)
rm -f "${PROBE_FILE}"

CAN_ISSUE_SSL="no"
if [ "${ROOT_PROBE}" = "${PROBE_TOKEN}" ] || [ "${RESOLVED_IP}" = "${VPS_IP}" ]; then
    CAN_ISSUE_SSL="yes"
fi

echo "   • DNS Resolve   : ${RESOLVED_IP:-BELUM TERDAFTAR}"
echo "   • HTTP-01 Root  : $([ "${ROOT_PROBE}" = "${PROBE_TOKEN}" ] && echo 'OK (menembus VPS ini)' || echo 'Belum terverifikasi')"
echo "   • HTTP-01 WWW   : $([ "${WWW_PROBE}" = "${PROBE_TOKEN}" ] && echo 'OK (menembus VPS ini)' || echo 'Belum terverifikasi')"

# 5. Penerbitan SSL Origin Let's Encrypt (--no-redirect agar bebas loop di Cloudflare Flexible/Full/Strict)
if [ "${CAN_ISSUE_SSL}" = "yes" ]; then
    if [ -f "${NGINX_AVAIL}" ] && grep -q "ssl_certificate" "${NGINX_AVAIL}"; then
        echo "✅ [4/4] Sertifikat SSL Origin HTTPS sudah aktif di ${NGINX_AVAIL}."
    else
        if ! command -v certbot >/dev/null 2>&1; then
            echo "📦 Menginstal certbot & python3-certbot-nginx..."
            DEBIAN_FRONTEND=noninteractive apt-get update -qq || true
            DEBIAN_FRONTEND=noninteractive apt-get install -y -qq certbot python3-certbot-nginx || true
        fi

        if command -v certbot >/dev/null 2>&1; then
            echo "🔐 [4/4] Menerbitkan sertifikat SSL Origin Let's Encrypt (--no-redirect, aman untuk Cloudflare)..."
            CERT_DOMAINS=("-d" "${DOMAIN}")
            if [ "${WWW_PROBE}" = "${PROBE_TOKEN}" ]; then
                CERT_DOMAINS+=("-d" "${WWW_DOMAIN}")
            fi

            if certbot --nginx "${CERT_DOMAINS[@]}" --non-interactive --agree-tos -m "${EMAIL}" --no-redirect; then
                nginx -t && systemctl reload nginx
                systemctl enable --now certbot.timer >/dev/null 2>&1 || true
                echo "🎉 SSL_ORIGIN_ACTIVE: Sertifikat Let's Encrypt aktif di port 443! Siap mode Cloudflare Full (Strict)."
            else
                echo "⚠️ Penerbitan Certbot otomatis belum berhasil (cek apakah Cloudflare Always Use HTTPS sedang memblokir HTTP-01)."
                echo "   Vhost HTTP tetap aktif 100% dan kompatibel dengan Cloudflare SSL Flexible."
            fi
        else
            echo "⚠️ Certbot gagal diinstal. Vhost HTTP Cloudflare-aware tetap aktif normal."
        fi
    fi
else
    echo "⏳ [4/4] HTTP-01 belum menembus VPS ini (DNS: '${RESOLVED_IP:-BELUM TERDAFTAR}')."
    echo "   ✓ Vhost HTTP Cloudflare-aware sudah aktif di VPS."
fi

echo "======================================================================"
