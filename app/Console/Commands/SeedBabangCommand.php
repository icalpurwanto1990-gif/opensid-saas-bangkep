<?php

namespace App\Console\Commands;

use App\Models\Config;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class SeedBabangCommand extends Command
{
    /**
     * Signature command artisan.
     *
     * @var string
     */
    protected $signature = 'opensid:seed-babang
                            {--force : Paksa timpa identitas desa, artikel demo, dan wilayah}
                            {--reset-password : Reset password akun admin menjadi Babang@2026!}';

    /**
     * Deskripsi command artisan.
     *
     * @var string
     */
    protected $description = 'Inisialisasi dan migrasi data Desa Babang (Kec. Bulagi Selatan, Banggai Kepulauan) secara aman & idempoten';

    /**
     * Jalankan perintah pengisian data.
     */
    public function handle(): int
    {
        $this->info('🚀 Memulai inisialisasi & migrasi data Desa Babang (Pilot Project Smart Village)...');

        // 1. Identitas Desa (Tabel: config)
        $this->seedIdentitasDesa();

        // 2. Kategori Berita (Tabel: kategori)
        $this->seedKategori();

        // 3. User Admin OpenSID (Tabel: user)
        $this->seedUserAdmin();

        // 4. Berita & Artikel Sambutan (Tabel: artikel)
        $this->seedArtikel();

        // 5. Dusun / Wilayah Administratif (Tabel: tweb_wilayah)
        $this->seedWilayah();

        // 5b. Sinkronisasi Brand Title pada tabel setting_aplikasi
        $this->seedBrandSettings();

        // 6. Reset & Refresh Cache + Aktivasi Tema babang-gov
        $this->flushCache();

        $this->info('🎉 Data Desa Babang berhasil terpasang dan aktif di database!');
        $this->info('👉 Silakan akses: http://148.230.102.95:8091/index.php?desa=babang');

        return Command::SUCCESS;
    }

    /**
     * Pasang atau migrasikan data Identitas Desa Babang pada tabel config.
     */
    protected function seedIdentitasDesa(): void
    {
        $data = [
            'nama_desa'         => 'Babang',
            'kode_desa'         => '7207092015',
            'kode_desa_bps'     => '7207092015',
            'nama_kecamatan'    => 'Bulagi Selatan',
            'kode_kecamatan'    => '720709',
            'nama_kabupaten'    => 'Banggai Kepulauan',
            'kode_kabupaten'    => '7207',
            'nama_propinsi'     => 'Sulawesi Tengah',
            'kode_propinsi'     => '72',
            'kode_pos'          => '94882',
            'email_desa'        => 'pemdes@babang-bulagiselatan.desa.id',
            'telepon'           => '082199887766',
            'website'           => 'https://babang-bulagiselatan.desa.id',
            'alamat_kantor'     => 'Jl. Trans Bulagi Selatan, Desa Babang, Kec. Bulagi Selatan',
            'nama_kepala_camat' => 'Camat Bulagi Selatan',
            'lat'               => -1.543200,
            'lng'               => 122.944500,
            'zoom'              => 14,
        ];

        if (Schema::hasTable('config')) {
            $config = Config::first();
            $force  = (bool) $this->option('force');

            if ($config) {
                $currentName = strtolower(trim((string) ($config->nama_desa ?? '')));
                if ($force || empty($currentName) || str_contains($currentName, 'bobu')) {
                    $config->update($data);
                    $this->info('✅ [1/5] Identitas Desa Babang (Kec. Bulagi Selatan) berhasil dimigrasikan di tabel config.');
                } else {
                    $currentWebsite = (string) ($config->website ?? '');
                    if (
                        str_contains($currentWebsite, ':8090')
                        || str_contains($currentWebsite, ':8091')
                        || $currentWebsite === 'http://babang-bulagiselatan.desa.id'
                    ) {
                        $config->update(['website' => 'https://babang-bulagiselatan.desa.id']);
                    }
                    $this->info("ℹ️ [1/5] Identitas desa sudah '{$config->nama_desa}'; mempertahankan kustomisasi admin panel (gunakan --force untuk menimpa).");
                }
            } else {
                Config::create(array_merge($data, [
                    'app_key' => function_exists('get_app_key') ? get_app_key() : 'base64:rN3vXWFRHDKFP2sMySe9f4gna7WulisoXTqn7Yo4Ye8=',
                ]));
                $this->info('✅ [1/5] Identitas Desa Babang berhasil dibuat di tabel config.');
            }
        }
    }

    /**
     * Pastikan kategori artikel tersedia.
     */
    protected function seedKategori(): void
    {
        if (Schema::hasTable('kategori')) {
            DB::table('kategori')->updateOrInsert(
                ['id' => 1],
                [
                    'kategori' => 'Berita Desa',
                    'tipe'     => 1,
                    'urut'     => 1,
                    'enabled'  => 1,
                ]
            );

            DB::table('kategori')->updateOrInsert(
                ['id' => 2],
                [
                    'kategori' => 'Pengumuman',
                    'tipe'     => 2,
                    'urut'     => 2,
                    'enabled'  => 1,
                ]
            );
            $this->info('✅ [2/5] Kategori artikel (Berita Desa & Pengumuman) siap.');
        }
    }

    /**
     * Pastikan user Administrator tersedia tanpa menimpa password produksi secara tidak sengaja.
     */
    protected function seedUserAdmin(): void
    {
        if (Schema::hasTable('user')) {
            $configId  = DB::table('config')->value('id') ?? 1;
            $resetPass = (bool) $this->option('reset-password');
            $existing  = DB::table('user')->where('username', 'admin')->first();

            if (! $existing) {
                DB::table('user')->insert([
                    'username'  => 'admin',
                    'config_id' => $configId,
                    'password'  => Hash::make('Babang@2026!'),
                    'nama'      => 'Administrator Desa Babang',
                    'id_grup'   => 1,
                    'email'     => 'admin@babang-bulagiselatan.desa.id',
                    'active'    => 1,
                ]);
                $this->info("✅ [3/5] Akun Admin baru dibuat (user: admin / pass: Babang@2026!, config_id: {$configId}).");
            } else {
                $updates = ['config_id' => $configId, 'active' => 1];
                if (stripos((string) ($existing->nama ?? ''), 'bobu') !== false || empty($existing->nama)) {
                    $updates['nama'] = 'Administrator Desa Babang';
                }
                if (stripos((string) ($existing->email ?? ''), 'bobu') !== false || empty($existing->email)) {
                    $updates['email'] = 'admin@babang-bulagiselatan.desa.id';
                }
                if ($resetPass) {
                    $updates['password'] = Hash::make('Babang@2026!');
                }

                DB::table('user')->where('id', $existing->id)->update($updates);
                $this->info('✅ [3/5] Akun Admin disinkronisasi untuk Desa Babang' . ($resetPass ? ' (password direset).' : ' (password eksisting dipertahankan).'));
            }

            // Samakan seluruh user agar config_id konsisten
            DB::table('user')->whereNull('config_id')->orWhere('config_id', 0)->update(['config_id' => $configId]);
        }
    }

    /**
     * Masukkan artikel dan berita pembuka website Desa Babang.
     */
    protected function seedArtikel(): void
    {
        if (Schema::hasTable('artikel')) {
            $force = (bool) $this->option('force');

            // Hapus artikel demo lama (jika migrasi dari data seed sebelumnya)
            $deletedLegacy = DB::table('artikel')->whereIn('slug', [
                'selamat-datang-di-portal-resmi-desa-bobu',
                'transformasi-digital-desa-bobu-pilot-project-smart-village',
                'layanan-administrasi-kependudukan-cepat-dan-mandiri-desa-bobu',
            ])->delete();

            $hasBabangArtikel = DB::table('artikel')
                ->where('slug', 'selamat-datang-di-portal-resmi-desa-babang')
                ->exists();

            // Pastikan artikel demo yang sudah ada tidak lagi memuat label brand legacy OpenSID
            DB::table('artikel')
                ->where('isi', 'like', '%OpenSID%')
                ->update([
                    'isi' => DB::raw("REPLACE(REPLACE(REPLACE(isi, 'OpenSID SaaS Cloud Terpadu', 'Platform Digital Desa Terpadu'), 'OpenSID SaaS Cloud', 'Platform Digital Desa Terpadu'), 'OpenSID', 'Sistem Informasi Desa')"),
                ]);

            if (! $force && $hasBabangArtikel && $deletedLegacy === 0) {
                $this->info('ℹ️ [4/5] Artikel sambutan Desa Babang sudah tersedia.');
                return;
            }

            $artikelList = [
                [
                    'judul'          => 'Selamat Datang di Portal Resmi Desa Babang, Kec. Bulagi Selatan',
                    'slug'           => 'selamat-datang-di-portal-resmi-desa-babang',
                    'isi'            => '<p>Selamat datang di portal informasi resmi dan layanan digital publik Pemerintah Desa Babang, Kecamatan Bulagi Selatan, Kabupaten Banggai Kepulauan.</p><p>Sebagai wujud transparansi tata kelola pemerintahan dan keterbukaan informasi publik, portal ini terintegrasi langsung dengan platform Command Center SaaS Diskominfo Kabupaten Banggai Kepulauan. Warga Desa Babang kini dapat mengakses informasi pembangunan desa, anggaran APBDes, serta mengajukan layanan administrasi persuratan secara mandiri dan transparan.</p>',
                    'enabled'        => 1,
                    'headline'       => 1,
                    'slider'         => 1,
                    'id_kategori'    => 1,
                    'id_user'        => 1,
                    'tgl_upload'     => date('Y-m-d H:i:s'),
                    'boleh_komentar' => 1,
                ],
                [
                    'judul'          => 'Transformasi Digital: Desa Babang Resmi Menjadi Pilot Project Smart Village Banggai Kepulauan',
                    'slug'           => 'transformasi-digital-desa-babang-pilot-project-smart-village',
                    'isi'            => '<p>Dinas Komunikasi dan Informatika (Diskominfo) Kabupaten Banggai Kepulauan secara resmi menetapkan Desa Babang sebagai Desa Percontohan (Pilot Project) implementasi Smart Village berbasis Platform Digital Desa Terpadu.</p><p>Dengan integrasi ini, seluruh data kependudukan dan statistik desa tersinkronisasi secara otomatis ke dashboard pimpinan daerah di Salakan guna mendukung perumusan kebijakan yang akurat dan berbasis data real-time.</p>',
                    'enabled'        => 1,
                    'headline'       => 0,
                    'slider'         => 1,
                    'id_kategori'    => 1,
                    'id_user'        => 1,
                    'tgl_upload'     => date('Y-m-d H:i:s', strtotime('-1 day')),
                    'boleh_komentar' => 1,
                ],
                [
                    'judul'          => 'Layanan Administrasi Kependudukan Cepat & Mandiri Kini Hadir di Desa Babang',
                    'slug'           => 'layanan-administrasi-kependudukan-cepat-dan-mandiri-desa-babang',
                    'isi'            => '<p>Pemerintah Desa Babang terus berkomitmen meningkatkan kualitas pelayanan publik. Melalui sistem pelayanan mandiri, warga dapat mengajukan permohonan Surat Keterangan Usaha (UMKM), Domisili, Pengantar SKCK, maupun Keterangan DTKS dengan proses yang cepat dan terarsip digital.</p>',
                    'enabled'        => 1,
                    'headline'       => 0,
                    'slider'         => 1,
                    'id_kategori'    => 1,
                    'id_user'        => 1,
                    'tgl_upload'     => date('Y-m-d H:i:s', strtotime('-2 days')),
                    'boleh_komentar' => 1,
                ],
            ];

            foreach ($artikelList as $item) {
                DB::table('artikel')->updateOrInsert(
                    ['slug' => $item['slug']],
                    $item
                );
            }

            $this->info('✅ [4/5] 3 Artikel & Banner Berita Desa Babang berhasil dipasang.');
        }
    }

    /**
     * Masukkan dusun dan wilayah administratif.
     */
    protected function seedWilayah(): void
    {
        if (Schema::hasTable('tweb_wilayah')) {
            $force = (bool) $this->option('force');

            // Bersihkan dusun demo lama jika berasal dari migrasi
            $deletedLegacy = DB::table('tweb_wilayah')->whereIn('dusun', [
                'Dusun I Bobu Pantai',
                'Dusun II Bobu Tengah',
                'Dusun III Bobu Timur',
            ])->delete();

            $existingCount = DB::table('tweb_wilayah')->count();
            if (! $force && $existingCount > 0 && $deletedLegacy === 0) {
                $this->info('ℹ️ [5/5] Data wilayah administratif sudah terisi; mempertahankan data eksisting.');
                return;
            }

            $wilayahList = ['Dusun I Babang Pantai', 'Dusun II Babang Tengah', 'Dusun III Babang Selatan'];

            foreach ($wilayahList as $idx => $dusun) {
                DB::table('tweb_wilayah')->updateOrInsert(
                    ['dusun' => $dusun],
                    [
                        'rw'   => '-',
                        'rt'   => '-',
                        'urut' => $idx + 1,
                    ]
                );
            }

            $this->info('✅ [5/5] Wilayah administratif 3 Dusun Desa Babang siap.');
        }
    }

    /**
     * Sinkronisasi judul brand (login_title, admin_title, website_title) pada setting_aplikasi.
     */
    protected function seedBrandSettings(): void
    {
        if (Schema::hasTable('setting_aplikasi')) {
            $brandDefaults = [
                'login_title'   => 'Portal Admin',
                'admin_title'   => 'Sistem Informasi',
                'website_title' => 'Website Resmi',
            ];

            foreach ($brandDefaults as $key => $targetVal) {
                $row = DB::table('setting_aplikasi')->where('key', $key)->first();
                if ($row) {
                    $curVal = trim((string) ($row->value ?? ''));
                    if ($curVal === '' || stripos($curVal, 'opensid') !== false || (bool) $this->option('force')) {
                        DB::table('setting_aplikasi')->where('key', $key)->update(['value' => $targetVal]);
                    }
                }
            }

            $this->info('✅ [5b] Pengaturan judul brand Desa Babang pada setting_aplikasi tersinkronisasi.');
        }
    }

    /**
     * Bersihkan cache sistem.
     */
    protected function flushCache(): void
    {
        try {
            (new Config())->flushQueryCache();
        } catch (\Throwable $e) {
            // Abaikan jika cache query tidak aktif
        }

        if (function_exists('resetCacheDesa')) {
            resetCacheDesa();
        }

        $this->callSilent('cache:clear');
        $this->callSilent('view:clear');

        try {
            $this->call('opensid:activate-theme', ['slug' => 'babang-gov']);
        } catch (\Throwable $e) {
            // Fallback aktivasi tema manual jika command belum termuat
            if (Schema::hasTable('theme')) {
                DB::table('theme')->update(['status' => 0]);
                DB::table('theme')->where('slug', 'like', '%babang%')->orWhere('path', 'like', '%babang%')->update(['status' => 1]);
            }
        }
    }
}
