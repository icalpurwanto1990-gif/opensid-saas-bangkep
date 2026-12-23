#!/bin/bash

# ==============================================================================
# SCRIPT UPDATE KODE DI VPS VIA GITHUB (PULL & RELOAD)
# Lokasi di VPS: /var/www/opensid-saas/update_from_github.sh
# ==============================================================================

set -e

echo "🚀 [1/5] Menarik kode pembaruan terbaru dari GitHub (icalpurwanto1990-gif/opensid-saas-bangkep)..."
git fetch origin main
git reset --hard origin/main

echo "🔒 [2/5] Menyiapkan .env (migrasi aman Desa Babang) & hak akses folder storage/desa..."
if [ -f .env ]; then
    sed -i 's/^APP_PORT=8090/APP_PORT=8091/' .env
    sed -i 's/^PMA_PORT=8091/PMA_PORT=8092/' .env
    sed -i 's/^DB_DATABASE=opensid_bobu/DB_DATABASE=opensid_babang/' .env
    sed -i 's/^KECAMATAN=Tinangkung Selatan/KECAMATAN=Bulagi Selatan/' .env
    sed -i 's/^DESA_PILOT=Desa Bobu/DESA_PILOT=Desa Babang/' .env
    sed -i 's/^SUBDOMAIN_PILOT=bobu\.banggaikep\.go\.id/SUBDOMAIN_PILOT=babang.banggaikep.go.id/' .env
else
    cp .env.docker .env
fi
if command -v ufw >/dev/null 2>&1; then
    ufw allow 8091/tcp || true
fi

mkdir -p storage/logs storage/framework/cache storage/framework/views storage/framework/sessions desa/upload desa/config
chmod -R 777 storage desa
chmod +x update_from_github.sh deploy_staging.sh scripts/setup_domain_babang.sh || true

# Pastikan desa/config/database.php dan app_key tersedia
if [ ! -f "desa/config/database.php" ]; then
    cat << 'EOF' > desa/config/database.php
<?php
defined('BASEPATH') || exit('No direct script access allowed');
$db['default']['hostname'] = getenv('DB_HOST') ?: 'db';
$db['default']['username'] = getenv('DB_USERNAME') ?: 'opensid_user';
$db['default']['password'] = getenv('DB_PASSWORD') ?: 'opensid_password';
$db['default']['port']     = (int)(getenv('DB_PORT') ?: 3306);
$db['default']['database'] = getenv('DB_DATABASE') ?: 'opensid_babang';
$db['default']['dbcollat'] = 'utf8mb4_general_ci';
$db['default']['stricton'] = false;
EOF
fi

if [ ! -f "desa/app_key" ]; then
    echo "base64:rN3vXWFRHDKFP2sMySe9f4gna7WulisoXTqn7Yo4Ye8=" > desa/app_key
fi

echo "🐳 [3/5] Memperbarui dan merestart kontainer Docker Staging..."
docker compose -f docker-compose.staging.yml up -d --build
sleep 5

echo "🗄️ [4/5] Memastikan basis data opensid_babang tersedia & menyalin data lama (jika ada)..."
DB_ROOT_PASS=$(grep -E '^DB_ROOT_PASSWORD=' .env 2>/dev/null | cut -d'=' -f2- | tr -d '\r')
DB_ROOT_PASS=${DB_ROOT_PASS:-opensid_root_secret}
DB_USER=$(grep -E '^DB_USERNAME=' .env 2>/dev/null | cut -d'=' -f2- | tr -d '\r')
DB_USER=${DB_USER:-opensid_user}

docker exec opensid_staging_db mysql -u root -p"${DB_ROOT_PASS}" -e "CREATE DATABASE IF NOT EXISTS \`opensid_babang\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; GRANT ALL PRIVILEGES ON \`opensid_babang\`.* TO '${DB_USER}'@'%'; GRANT ALL PRIVILEGES ON \`opensid_%\`.* TO '${DB_USER}'@'%'; FLUSH PRIVILEGES;" || true

BABANG_TABLES=$(docker exec opensid_staging_db mysql -N -s -u root -p"${DB_ROOT_PASS}" -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='opensid_babang';" 2>/dev/null || echo "0")
BOBU_TABLES=$(docker exec opensid_staging_db mysql -N -s -u root -p"${DB_ROOT_PASS}" -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='opensid_bobu';" 2>/dev/null || echo "0")

if [ "${BABANG_TABLES:-0}" -eq 0 ] && [ "${BOBU_TABLES:-0}" -gt 0 ]; then
    echo "📋 Menyalin seluruh tabel & data dari opensid_bobu ke opensid_babang..."
    docker exec opensid_staging_db sh -c "mysqldump -u root -p'${DB_ROOT_PASS}' --single-transaction --routines --triggers opensid_bobu | mysql -u root -p'${DB_ROOT_PASS}' opensid_babang" || true
fi

# Sinkronisasi langsung SQL untuk opensid_diskominfo.diskominfo_tenants (Bobu -> Babang & port 8090 -> 8091)
docker exec opensid_staging_db mysql -u root -p"${DB_ROOT_PASS}" -e "
ALTER TABLE \`opensid_diskominfo\`.\`diskominfo_tenants\` ADD COLUMN IF NOT EXISTS subdomain VARCHAR(100) NULL AFTER vendor_contact;
ALTER TABLE \`opensid_diskominfo\`.\`diskominfo_tenants\` ADD COLUMN IF NOT EXISTS custom_domain VARCHAR(150) NULL AFTER subdomain;
UPDATE \`opensid_diskominfo\`.\`diskominfo_tenants\`
SET nama_desa='Desa Babang', slug='babang', kecamatan='Bulagi Selatan', kode_desa='72.07.09.2015',
    subdomain='babang.banggaikep.go.id', custom_domain='babang-bulagiselatan.desa.id',
    url_portal='http://babang-bulagiselatan.desa.id:8091', api_token='token_babang_bangkep_2026',
    db_name='opensid_babang', lat=-1.543200, lng=122.944500
WHERE slug='bobu';
UPDATE \`opensid_diskominfo\`.\`diskominfo_tenants\`
SET subdomain = CONCAT(slug, '.banggaikep.go.id')
WHERE subdomain IS NULL OR subdomain = '';
UPDATE \`opensid_diskominfo\`.\`diskominfo_tenants\`
SET custom_domain = CONCAT(slug, '.desa.id')
WHERE custom_domain IS NULL OR custom_domain = '';
UPDATE \`opensid_diskominfo\`.\`diskominfo_tenants\`
SET url_portal = REPLACE(url_portal, ':8090', ':8091')
WHERE url_portal LIKE '%:8090%';
" 2>/dev/null || true

# Sinkronisasi langsung SQL untuk opensid_babang.config & brand title (setting_aplikasi)
docker exec opensid_staging_db mysql -u root -p"${DB_ROOT_PASS}" -e "
UPDATE \`opensid_babang\`.\`config\`
SET nama_desa='Babang', kode_desa='7207092015', kode_desa_bps='7207092015',
    nama_kecamatan='Bulagi Selatan', kode_kecamatan='720709', kode_pos='94882',
    email_desa='pemdes@babang-bulagiselatan.desa.id',
    website='https://babang-bulagiselatan.desa.id',
    alamat_kantor='Jl. Trans Bulagi Selatan, Desa Babang, Kec. Bulagi Selatan',
    lat=-1.543200, lng=122.944500
WHERE LOWER(COALESCE(nama_desa, '')) LIKE '%bobu%' OR COALESCE(nama_desa, '') = '';
UPDATE \`opensid_babang\`.\`setting_aplikasi\`
SET value='Portal Admin'
WHERE \`key\`='login_title' AND (LOWER(COALESCE(value, '')) LIKE '%opensid%' OR COALESCE(value, '') = '');
UPDATE \`opensid_babang\`.\`setting_aplikasi\`
SET value='Sistem Informasi'
WHERE \`key\`='admin_title' AND (LOWER(COALESCE(value, '')) LIKE '%opensid%' OR COALESCE(value, '') = '');
UPDATE \`opensid_babang\`.\`artikel\`
SET isi = REPLACE(isi, 'berbasis OpenSID SaaS Cloud Terpadu', 'berbasis Platform Digital Desa Terpadu')
WHERE isi LIKE '%OpenSID SaaS Cloud Terpadu%';
" 2>/dev/null || true

echo "📦 [5/5] Menjalankan pembaruan data Desa Babang, Diskominfo, tema babang-gov & pembersihan cache..."
docker exec opensid_staging_app chown -R www-data:www-data /var/www/html/storage /var/www/html/desa || true
docker exec opensid_staging_app chmod -R 777 /var/www/html/storage /var/www/html/desa || true
docker exec -u www-data opensid_staging_app php artisan migrate --force || true
docker exec -u www-data opensid_staging_app php artisan opensid:seed-babang || true
docker exec -u www-data opensid_staging_app php artisan diskominfo:setup-db || true
docker exec -u www-data opensid_staging_app php artisan opensid:activate-theme babang-gov || true
docker exec -u www-data opensid_staging_app php artisan view:clear || true
docker exec -u www-data opensid_staging_app php artisan optimize:clear || true
docker exec opensid_staging_app chown -R www-data:www-data /var/www/html/storage /var/www/html/desa || true
docker exec opensid_staging_app chmod -R 777 /var/www/html/storage /var/www/html/desa || true
docker restart opensid_staging_web opensid_staging_app
bash scripts/setup_domain_babang.sh || true

echo ""
echo "🎉 PEMBARUAN DESA BABANG DARI GITHUB BERHASIL DITERAPKAN DI VPS!"
echo "=============================================================================="
docker compose -f docker-compose.staging.yml ps
