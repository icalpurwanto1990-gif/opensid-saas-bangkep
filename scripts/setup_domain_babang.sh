#!/bin/bash

# ==============================================================================
# SKRIP OTOMASI DOMAIN & SSL PRODUKSI: babang-bulagiselatan.desa.id
# Aman dijalankan berulang kali (idempoten) bahkan sebelum DNS aktif.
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
echo "  🌐 PERSIAPAN DOMAIN & SSL: ${DOMAIN}"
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
mkdir -p /var/www/certbot
chmod 755 /var/www/certbot

# 2. Pasang vhost hanya jika belum ada sertifikat SSL aktif di file target
#    (agar certbot SSL block yang sudah ada tidak tertimpa saat re-deploy!)
if [ -f "${NGINX_AVAIL}" ] && grep -q "ssl_certificate" "${NGINX_AVAIL}"; then
    echo "✅ [1/3] Vhost ${DOMAIN} dengan SSL HTTPS sudah terpasang — mempertahankan konfigurasi SSL aktif."
else
    echo "🔧 [1/3] Memasang vhost Nginx Host untuk ${DOMAIN} -> 127.0.0.1:8091..."
    cp "${SRC_CONF}" "${NGINX_AVAIL}"
    ln -sf "${NGINX_AVAIL}" "${NGINX_ENABLED}"
fi

# 3. Uji konfigurasi Nginx sebelum reload (aman — tidak akan merusak layanan lain jika gagal)
echo "🧪 [2/3] Menguji konfigurasi Nginx (nginx -t)..."
if nginx -t; then
    systemctl reload nginx
    echo "✅ Nginx host berhasil di-reload! Vhost ${DOMAIN} sudah aktif siap menerima trafik."
else
    echo "❌ Pengujian nginx -t gagal! Membatalkan symlink ${DOMAIN} agar layanan lain tetap aman."
    rm -f "${NGINX_ENABLED}"
    exit 1
fi

# 4. Cek apakah DNS domain sudah mengarah ke IP VPS ini (148.230.102.95)
echo "🔍 [3/3] Memeriksa propagasi DNS ${DOMAIN}..."
RESOLVED_IP=$(getent ahostsv4 "${DOMAIN}" 2>/dev/null | awk '{print $1}' | head -n 1 || true)

if [ "${RESOLVED_IP}" = "${VPS_IP}" ]; then
    echo "🎉 DNS ${DOMAIN} sudah aktif mengarah ke ${VPS_IP}!"
    if [ -f "${NGINX_AVAIL}" ] && grep -q "ssl_certificate" "${NGINX_AVAIL}"; then
        echo "✅ Sertifikat SSL HTTPS sudah aktif."
    elif command -v certbot >/dev/null 2>&1; then
        echo "🔐 Menerbitkan sertifikat SSL Let's Encrypt otomatis via Certbot..."
        WWW_IP=$(getent ahostsv4 "${WWW_DOMAIN}" 2>/dev/null | awk '{print $1}' | head -n 1 || true)
        if [ "${WWW_IP}" = "${VPS_IP}" ]; then
            certbot --nginx -d "${DOMAIN}" -d "${WWW_DOMAIN}" --non-interactive --agree-tos -m "${EMAIL}" --redirect || true
        else
            certbot --nginx -d "${DOMAIN}" --non-interactive --agree-tos -m "${EMAIL}" --redirect || true
        fi
        echo "✅ Proses penerbitan SSL selesai! Coba akses: https://${DOMAIN}"
    else
        echo "ℹ️ Certbot belum terinstall. Jalankan untuk mengaktifkan HTTPS:"
        echo "   apt-get update && apt-get install -y certbot python3-certbot-nginx"
        echo "   certbot --nginx -d ${DOMAIN} --redirect"
    fi
else
    echo "⏳ DNS ${DOMAIN} belum mengarah ke ${VPS_IP} (saat ini resolve: '${RESOLVED_IP:-BELUM TERDAFTAR}')."
    echo "   ✓ Vhost HTTP Nginx sudah SIAP & TERPASANG di VPS."
    echo "   ✓ Begitu pengajuan domain .desa.id disetujui & A Record diarahkan ke ${VPS_IP},"
    echo "     cukup jalankan ulang skrip ini untuk mengaktifkan HTTPS SSL otomatis:"
    echo "     sudo bash ${PROJECT_DIR}/scripts/setup_domain_babang.sh"
fi

echo "======================================================================"
