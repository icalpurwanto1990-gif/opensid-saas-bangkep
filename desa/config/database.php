<?php

/*
 * Konfigurasi Database Multi-Tenant Desa & Diskominfo (Banggai Kepulauan)
 * Mengalihkan koneksi database secara dinamis per desa (Database-per-Tenant)
 * serta mengisolasi basis data mandiri untuk Diskominfo Command Center (opensid_diskominfo).
 */

defined('BASEPATH') || exit('No direct script access allowed');

$dbHost = getenv('DB_HOST') ?: 'db';
$dbUser = getenv('DB_USERNAME') ?: 'opensid_user';
$dbPass = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : 'opensid_password';
$dbPort = (int) (getenv('DB_PORT') ?: 3306);

// 1. Konfigurasi Grup Default
$db['default']['hostname'] = $dbHost;
$db['default']['username'] = $dbUser;
$db['default']['password'] = $dbPass;
$db['default']['port']     = $dbPort;
$db['default']['dbcollat'] = 'utf8mb4_unicode_ci';
$db['default']['stricton'] = false;

// Basis data default (Desa Pilot: Babang)
$defaultDb = getenv('DB_DATABASE') ?: 'opensid_babang';
$db['default']['database'] = $defaultDb;

// 2. Konfigurasi Koneksi Khusus Diskominfo (Terisolasi dari desa)
$db['diskominfo'] = [
    'hostname' => $dbHost,
    'username' => $dbUser,
    'password' => $dbPass,
    'database' => 'opensid_diskominfo',
    'dbdriver' => 'mysqli',
    'port'     => $dbPort,
    'char_set' => 'utf8mb4',
    'dbcollat' => 'utf8mb4_unicode_ci',
    'swap_pre' => '',
    'stricton' => false,
];

// -------------------------------------------------------------
// Pemeriksaan Konteks: Diskominfo vs Portal Desa
// -------------------------------------------------------------
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$httpHost   = strtolower($_SERVER['HTTP_HOST'] ?? '');

$isDiskominfo = str_contains($requestUri, 'diskominfo')
             || str_starts_with($httpHost, 'diskominfo.')
             || (isset($_GET['app']) && $_GET['app'] === 'diskominfo');

if ($isDiskominfo) {
    // ---------------------------------------------------------
    // RUTE DISKOMINFO COMMAND CENTER: Gunakan opensid_diskominfo
    // ---------------------------------------------------------
    $diskominfoDb = 'opensid_diskominfo';

    // Auto-create basis data opensid_diskominfo dan tabel kompatibilitas jika belum ada di MariaDB
    try {
        $testConn = @mysqli_init();
        if ($testConn && @mysqli_real_connect($testConn, $dbHost, $dbUser, $dbPass, '', $dbPort, null, 0)) {
            @mysqli_query($testConn, "CREATE DATABASE IF NOT EXISTS `{$diskominfoDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            if (@mysqli_select_db($testConn, $diskominfoDb)) {
                // Pastikan tabel user dan config tersedia untuk framework OpenSID
                @mysqli_query($testConn, "CREATE TABLE IF NOT EXISTS `user` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `username` VARCHAR(50) NOT NULL UNIQUE,
                    `password` VARCHAR(255) NOT NULL,
                    `id_grup` INT NOT NULL DEFAULT 1,
                    `email` VARCHAR(100) NULL,
                    `nama` VARCHAR(150) NOT NULL,
                    `active` TINYINT NOT NULL DEFAULT 1,
                    `config_id` INT NOT NULL DEFAULT 1,
                    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

                @mysqli_query($testConn, "CREATE TABLE IF NOT EXISTS `config` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `nama_desa` VARCHAR(100) NOT NULL DEFAULT 'Diskominfo Kabupaten Banggai Kepulauan',
                    `kode_desa` VARCHAR(30) NOT NULL DEFAULT '7207000000',
                    `nama_kecamatan` VARCHAR(100) NOT NULL DEFAULT 'Tinangkung',
                    `nama_kabupaten` VARCHAR(100) NOT NULL DEFAULT 'Banggai Kepulauan',
                    `nama_propinsi` VARCHAR(100) NOT NULL DEFAULT 'Sulawesi Tengah',
                    `kode_pos` VARCHAR(10) NOT NULL DEFAULT '94785'
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

                @mysqli_query($testConn, "INSERT IGNORE INTO `config` (`id`, `nama_desa`, `kode_desa`) VALUES (1, 'Diskominfo Kabupaten Banggai Kepulauan', '7207000000')");
            }
            @mysqli_close($testConn);
        }
    } catch (\Throwable $e) {}

    $db['default']['database'] = $diskominfoDb;
    $defaultDb = $diskominfoDb;

} else {
    // ---------------------------------------------------------
    // RUTE PORTAL DESA: Multi-Tenant Resolver (Database-per-Tenant)
    // ---------------------------------------------------------
    $tenantSlug = null;
    $rawHost = strtolower($_SERVER['HTTP_HOST'] ?? '');
    $cleanHost = explode(':', $rawHost)[0];

    // Pemetaan Domain Khusus Desa (Custom Domain Mapping Banggai Kepulauan)
    $domainMap = [
        'babang-bulagiselatan.desa.id'     => 'babang',
        'www.babang-bulagiselatan.desa.id' => 'babang',
        'babang.banggaikep.go.id'          => 'babang',
        'babang.desa.id'                   => 'babang',
    ];

    if (isset($domainMap[$cleanHost])) {
        $tenantSlug = $domainMap[$cleanHost];
    } elseif (str_contains($cleanHost, 'babang-bulagiselatan') || str_contains($cleanHost, 'babang.')) {
        $tenantSlug = 'babang';
    } elseif (! empty($_GET['desa'])) {
        $tenantSlug = strtolower(trim((string) $_GET['desa']));
    } elseif (! empty($_GET['tenant'])) {
        $tenantSlug = strtolower(trim((string) $_GET['tenant']));
    } elseif (isset($_SERVER['HTTP_X_TENANT_ID'])) {
        $tenantSlug = strtolower(trim((string) $_SERVER['HTTP_X_TENANT_ID']));
    } elseif (! empty($cleanHost) && ! filter_var($cleanHost, FILTER_VALIDATE_IP)) {
        $hostParts = explode('.', $cleanHost);
        // Pola 1: {desa}-{kecamatan}.desa.id -> ambil slug desa di depan strip
        if (str_ends_with($cleanHost, '.desa.id') && str_contains($hostParts[0], '-')) {
            $tenantSlug = explode('-', $hostParts[0])[0];
        }
        // Pola 2: Subdomain multi-tenant (contoh: mansamat.banggaikep.go.id -> 'mansamat')
        elseif (count($hostParts) >= 3 && ! in_array($hostParts[0], ['www', 'diskominfo', 'admin', 'api', 'localhost'])) {
            $tenantSlug = $hostParts[0];
        }
    }

    // 2. Reset slug jika user sengaja ingin membersihkan filter (?desa=clear)
    if ($tenantSlug === 'clear' || $tenantSlug === 'reset') {
        $tenantSlug = null;
        if (session_status() === PHP_SESSION_ACTIVE) {
            unset($_SESSION['active_tenant_slug']);
        }
        if (! headers_sent()) {
            @setcookie('active_tenant_slug', '', time() - 3600, '/');
        }
    }

    // 3. Cek Session atau Cookie jika navigasi internal (misal di admin panel /siteman desa)
    if (! $tenantSlug) {
        if (session_status() === PHP_SESSION_ACTIVE && ! empty($_SESSION['active_tenant_slug'])) {
            $tenantSlug = $_SESSION['active_tenant_slug'];
        } elseif (isset($_COOKIE['active_tenant_slug']) && ! empty($_COOKIE['active_tenant_slug'])) {
            $tenantSlug = $_COOKIE['active_tenant_slug'];
        }
    }

    // 4. Verifikasi dan Tentukan Database Target Desa
    if ($tenantSlug && $tenantSlug !== 'babang' && $tenantSlug !== 'diskominfo') {
        $cleanSlug = preg_replace('/[^a-z0-9_]/', '', $tenantSlug);
        if (! empty($cleanSlug)) {
            $candidateDb = 'opensid_' . $cleanSlug;

            // Cek cepat apakah database benar-benar ada di MariaDB server
            // untuk mencegah MySQL Error 1049 jika desa belum dibuat via CLI
            $dbExists = false;
            try {
                $testConn = @mysqli_init();
                if ($testConn && @mysqli_real_connect($testConn, $dbHost, $dbUser, $dbPass, '', $dbPort, null, 0)) {
                    $dbExists = @mysqli_select_db($testConn, $candidateDb);
                    @mysqli_close($testConn);
                }
            } catch (\Throwable $e) {
                $dbExists = false;
            }

            if ($dbExists) {
                $db['default']['database'] = $candidateDb;
                if (session_status() === PHP_SESSION_ACTIVE) {
                    $_SESSION['active_tenant_slug'] = $cleanSlug;
                }
                if (! headers_sent()) {
                    @setcookie('active_tenant_slug', $cleanSlug, time() + (86400 * 30), '/');
                }
            } else {
                // Jika database desa belum dibuat, gunakan opensid_babang secara aman
                $db['default']['database'] = $defaultDb;
                if (session_status() === PHP_SESSION_ACTIVE) {
                    unset($_SESSION['active_tenant_slug']);
                }
                if (! headers_sent()) {
                    @setcookie('active_tenant_slug', '', time() - 3600, '/');
                }
            }
        }
    } elseif ($tenantSlug === 'babang') {
        $babangExists = false;
        try {
            $testConn = @mysqli_init();
            if ($testConn && @mysqli_real_connect($testConn, $dbHost, $dbUser, $dbPass, '', $dbPort, null, 0)) {
                $babangExists = @mysqli_select_db($testConn, 'opensid_babang');
                @mysqli_close($testConn);
            }
        } catch (\Throwable $e) {
            $babangExists = false;
        }

        $db['default']['database'] = $babangExists ? 'opensid_babang' : $defaultDb;
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['active_tenant_slug'] = 'babang';
        }
        if (! headers_sent()) {
            @setcookie('active_tenant_slug', 'babang', time() + (86400 * 30), '/');
        }
    }
}
