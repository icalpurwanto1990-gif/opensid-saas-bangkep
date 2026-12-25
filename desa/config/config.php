<?php

defined('BASEPATH') || exit('No direct script access allowed');

$config['nama_desa']      = 'Desa Babang';
$config['kode_desa']      = '72.07.09.2015';
$config['kecamatan']      = 'Bulagi Selatan';
$config['kabupaten']      = 'Banggai Kepulauan';
$config['provinsi']       = 'Sulawesi Tengah';
$config['kode_pos']       = '94882';
$config['demo_mode']      = false;

// Clean URL tanpa /index.php/ (Nginx try_files sudah aktif di docker/nginx/default.conf)
$config['index_page']     = '';

// Identitas Brand Resmi Platform (White-Label Desa Babang)
$config['nama_aplikasi']  = 'Desa Babang';
$config['brand_short']    = 'DBB';
$config['nama_lembaga']   = 'Pemerintah Desa Babang';
$config['brand_tagline']  = 'Portal Resmi & Sistem Informasi Pemerintah Desa Babang';
$config['brand_url']      = 'https://babang-bulagiselatan.desa.id';

// Pertahankan token CSRF selama sesi agar multi-tab (Command Center + Admin Desa) tidak memicu Error 403
$config['csrf_regenerate'] = false;

// Pengecualian CSRF untuk rute Web Admin Diskominfo & Universal API Ingestion
$config['csrf_exclude_uris'] = [
    'api.*+',
    'external_api.*+',
    'internal_api.*+',
    'playwright.*+',
    'pelanggan/pemesanan',
    'diskominfo/login',
    'diskominfo/logout',
    'diskominfo/api.*+',
    'diskominfo/api/ingest',
    'diskominfo/desa/store',
    'diskominfo/sla/ping.*+',
];

// Matikan batas URI karakter saat berjalan di mode CLI / Artisan runner
if ((function_exists('is_cli') && is_cli()) || (defined('STDIN') || PHP_SAPI === 'cli' || defined('ARTISAN_CLI'))) {
    $config['permitted_uri_chars'] = '';
}
