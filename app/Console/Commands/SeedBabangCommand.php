<?php

namespace App\Console\Commands;

use App\Enums\Statistik\StatistikEnum;
use App\Enums\Statistik\StatistikJenisBantuanEnum;
use App\Models\Config;
use App\Models\IndeksDesa;
use App\Models\Menu;
use App\Models\UmkmEksternal;
use Illuminate\Console\Command;
use Illuminate\Database\Schema\Blueprint;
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
                            {--force-menu : Lengkapi menu navigasi default walau tabel menu sudah berisi (tidak menghapus/mengubah menu yang ada)}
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

        // 5c. Menu navigasi publik (agar halaman Peta, Lapak, Pengaduan, dst. tidak "Menu Belum Aktif")
        $this->seedMenu();

        // 5d. Skema, migrasi menu IDM -> Indeks Desa, & data simulasi awal Indeks Desa (6 Dimensi)
        $this->seedIndeksDesa();

        // 5e. Kategori awal Lapak UMKM Desa Babang (hanya jika tabel produk_kategori kosong)
        $this->seedLapakKategori();

        // 5f. Pastikan tabel integrasi umkm_eksternal (umkmku.online) siap digunakan
        try {
            UmkmEksternal::ensureTableExists();
            $this->info('✅ [5f] Tabel integrasi umkm_eksternal (umkmku.online) siap.');
        } catch (\Throwable $e) {
            $this->warn('⚠️ [5f] Gagal menyiapkan tabel umkm_eksternal: ' . $e->getMessage());
        }

        // 5g. Pastikan tabel notifications (Laravel Database Notifications) tersedia
        $this->ensureNotificationsTable();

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
     * Isi menu navigasi publik default Desa Babang.
     *
     * Aman & idempoten:
     * - hanya berjalan bila tabel menu masih "kosong hasil instalasi" (<= 1 baris, yaitu IDM bawaan)
     *   atau bila dipanggil dengan --force-menu;
     * - tidak pernah mengubah/menghapus menu yang sudah ada; item dengan link yang sama dilewati;
     * - kunci statistik dicari saat runtime (tidak ditebak); yang tidak ditemukan dilewati.
     */
    protected function seedMenu(): void
    {
        if (! Schema::hasTable('menu')) {
            return;
        }

        try {
            $force    = (bool) $this->option('force-menu');
            $existing = Menu::query()->where('enabled', Menu::UNLOCK)->count();

            if (! $force && $existing > 1) {
                $this->info("ℹ️ [5c] Menu navigasi sudah berisi {$existing} entri aktif; mempertahankan susunan menu admin (gunakan --force-menu untuk melengkapi menu default).");

                return;
            }

            $keyPenduduk = static function (string $slug): ?string {
                $key = StatistikEnum::keyFromSlug($slug);

                return ($key === false || $key === null) ? null : (string) $key;
            };
            $keyBantuan = StatistikJenisBantuanEnum::keyFromSlug('bantuan-penduduk');

            // [nama, link, link_tipe]; null = dilewati
            $struktur = [
                'Profil Desa' => [
                    ['Pemerintah Desa', 'pemerintah', 5],
                    ['Struktur Organisasi', 'struktur-organisasi-dan-tata-kerja', 5],
                    ['Wilayah Administratif', 'data-wilayah', 5],
                    ['Peta Desa', 'peta', 5],
                ],
                'Data & Statistik' => [
                    ['Statistik Jenis Kelamin', ($k = $keyPenduduk('jenis-kelamin')) ? "statistik/{$k}" : null, 2],
                    ['Statistik Agama', ($k = $keyPenduduk('agama')) ? "statistik/{$k}" : null, 2],
                    ['Statistik Pekerjaan', ($k = $keyPenduduk('pekerjaan')) ? "statistik/{$k}" : null, 2],
                    ['Penerima Bantuan', $keyBantuan ? "statistik/{$keyBantuan}" : null, 4],
                    ['Indeks Desa', 'indeks-desa', 5],
                    ['SDGs Desa', 'status-sdgs', 5],
                ],
                'Layanan' => [
                    ['Layanan Mandiri', 'layanan-mandiri/beranda', 5],
                    ['Pengaduan', 'pengaduan', 5],
                    ['Lapak UMKM', 'lapak', 5],
                    ['Informasi Publik', 'informasi_publik', 5],
                    ['Produk Hukum', 'peraturan-desa', 5],
                ],
                'Informasi' => [
                    ['Berita & Arsip', 'arsip', 5],
                    ['Pembangunan', 'pembangunan', 5],
                    ['Galeri', 'galeri', 5],
                ],
            ];

            $semuaMenu     = Menu::query()->get(['link', 'enabled']);
            $linkAda       = $semuaMenu->pluck('link')->map(static fn ($l) => (string) $l)->all();
            $linkNonaktif  = $semuaMenu->where('enabled', '!=', Menu::UNLOCK)->pluck('link')->map(static fn ($l) => (string) $l)->all();
            $induk         = 0;
            $anak          = 0;

            foreach ($struktur as $namaInduk => $items) {
                $parent = Menu::query()->where('parrent', 0)->where('nama', $namaInduk)->first();
                if (! $parent) {
                    $parent = Menu::create([
                        'nama'      => $namaInduk,
                        'link'      => '#',
                        'link_tipe' => 99,
                        'parrent'   => 0,
                        'enabled'   => Menu::UNLOCK,
                    ]);
                    $induk++;
                }

                foreach ($items as [$nama, $link, $tipe]) {
                    if ($link === null) {
                        $this->warn("   ↷ Menu '{$nama}' dilewati (kunci/slug tidak ditemukan).");

                        continue;
                    }
                    if (in_array($link, $linkAda, true)) {
                        if (in_array($link, $linkNonaktif, true)) {
                            $this->warn("   ↷ Menu '{$nama}' ({$link}) sudah ada tetapi NONAKTIF; aktifkan manual di Admin Desa > Web > Menu.");
                        }

                        continue;
                    }

                    Menu::create([
                        'nama'      => $nama,
                        'link'      => $link,
                        'link_tipe' => $tipe,
                        'parrent'   => $parent->id,
                        'enabled'   => Menu::UNLOCK,
                    ]);
                    $linkAda[] = $link;
                    $anak++;
                }
            }

            $this->info("✅ [5c] Menu navigasi default terpasang: {$induk} induk & {$anak} sub-menu baru (menu lama tidak diubah).");
        } catch (\Throwable $e) {
            // Jangan menggagalkan deploy bila menu gagal diisi; admin tetap bisa mengatur manual
            $this->warn('⚠️ [5c] Menu navigasi default gagal diisi: ' . $e->getMessage());
        }
    }

    /**
     * Siapkan tabel indeks_desa (6 Dimensi), migrasikan label menu IDM -> Indeks Desa,
     * serta sisipkan 1 data simulasi awal (is_demo=1) hanya jika tabel masih kosong.
     */
    protected function seedIndeksDesa(): void
    {
        try {
            IndeksDesa::ensureTableExists();

            $configId = (int) (DB::table('config')->value('id') ?? 1);

            // Migrasikan menu IDM bawaan (status-idm/...) menjadi Indeks Desa (indeks-desa) secara aman,
            // atau tambahkan submenu 'Indeks Desa' di bawah 'Data & Statistik' bila belum ada sama sekali.
            if (Schema::hasTable('menu')) {
                $migratedMenus = DB::table('menu')
                    ->where(static function ($q): void {
                        $q->where('link', 'status-idm')
                            ->orWhere('link', 'like', 'status-idm/%');
                    })
                    ->update([
                        'nama'      => 'Indeks Desa',
                        'link'      => 'indeks-desa',
                        'link_tipe' => 5,
                        'enabled'   => Menu::UNLOCK,
                    ]);

                if ($migratedMenus > 0) {
                    $this->info("✅ [5d] {$migratedMenus} tautan menu lama (status-idm) dimigrasikan ke 'Indeks Desa' (/indeks-desa).");
                }

                $hasIndeksMenu = DB::table('menu')
                    ->where('link', 'indeks-desa')
                    ->where(static function ($q) use ($configId): void {
                        $q->where('config_id', $configId)->orWhereNull('config_id');
                    })
                    ->exists();

                if (! $hasIndeksMenu) {
                    $parentData = DB::table('menu')
                        ->where('parrent', 0)
                        ->where('nama', 'Data & Statistik')
                        ->where(static function ($q) use ($configId): void {
                            $q->where('config_id', $configId)->orWhereNull('config_id');
                        })
                        ->first();

                    $parentId = $parentData ? (int) $parentData->id : 0;
                    $maxUrut  = (int) DB::table('menu')
                        ->where('parrent', $parentId)
                        ->max('urut');

                    DB::table('menu')->insert([
                        'config_id' => $configId,
                        'nama'      => 'Indeks Desa',
                        'link'      => 'indeks-desa',
                        'parrent'   => $parentId,
                        'link_tipe' => 5,
                        'enabled'   => Menu::UNLOCK,
                        'urut'      => $maxUrut + 1,
                    ]);

                    $this->info('✅ [5d] Submenu publik "Indeks Desa" (/indeks-desa) ditambahkan ke navigasi.');
                }
            }

            $existing = DB::table('indeks_desa')
                ->where(static function ($q) use ($configId): void {
                    $q->where('config_id', $configId)->orWhereNull('config_id');
                })
                ->count();

            if ($existing > 0) {
                $this->info("ℹ️ [5d] Data Indeks Desa sudah berisi {$existing} tahun penilaian; mempertahankan data resmi admin.");

                return;
            }

            $now = date('Y-m-d H:i:s');
            DB::table('indeks_desa')->insert([
                'config_id'          => $configId,
                'tahun'              => 2026,
                'skor_layanan_dasar' => 74.50,
                'skor_sosial'        => 78.20,
                'skor_ekonomi'       => 68.40,
                'skor_lingkungan'    => 72.80,
                'skor_aksesibilitas' => 66.10,
                'skor_tata_kelola'   => 81.00,
                'skor_total'         => 73.50,
                'status_desa'        => 'Desa Maju',
                'target_status'      => 'Desa Mandiri',
                'nomor_sk'           => null,
                'catatan'            => 'Data simulasi awal 6 Dimensi Indeks Desa. Silakan perbarui melalui Panel Admin > Info Desa > Status Desa sesuai rekap resmi Kemendesa (id.kemendesa.go.id).',
                'sumber_url'         => IndeksDesa::DEFAULT_SUMBER_URL,
                'is_demo'            => 1,
                'created_at'         => $now,
                'updated_at'         => $now,
            ]);

            $this->info('✅ [5d] Data simulasi awal Indeks Desa (6 Dimensi) tahun 2026 berhasil disiapkan (is_demo=1).');
        } catch (\Throwable $e) {
            $this->warn('⚠️ [5d] Gagal menginisialisasi tabel/data Indeks Desa: ' . $e->getMessage());
        }
    }

    /**
     * Siapkan 4 kategori awal UMKM pesisir pada Lapak Desa Babang (idempoten, hanya bila kosong).
     */
    protected function seedLapakKategori(): void
    {
        if (! Schema::hasTable('produk_kategori')) {
            return;
        }

        try {
            $configId = (int) (DB::table('config')->value('id') ?? 1);
            $existing = DB::table('produk_kategori')
                ->where(static function ($q) use ($configId): void {
                    $q->where('config_id', $configId)->orWhereNull('config_id');
                })
                ->count();

            if ($existing > 0) {
                $this->info("ℹ️ [5e] Kategori Lapak UMKM sudah berisi {$existing} entri; mempertahankan kategori admin.");

                return;
            }

            $kategoriAwal = [
                ['kategori' => 'Hasil Laut dan Perikanan', 'slug' => 'hasil-laut-dan-perikanan'],
                ['kategori' => 'Kuliner dan Olahan', 'slug' => 'kuliner-dan-olahan'],
                ['kategori' => 'Hasil Pertanian', 'slug' => 'hasil-pertanian'],
                ['kategori' => 'Kerajinan dan Jasa', 'slug' => 'kerajinan-dan-jasa'],
            ];

            foreach ($kategoriAwal as $item) {
                DB::table('produk_kategori')->insert([
                    'config_id' => $configId,
                    'kategori'  => $item['kategori'],
                    'slug'      => $item['slug'],
                    'status'    => 1,
                ]);
            }

            $this->info('✅ [5e] 4 kategori awal Lapak UMKM pesisir Desa Babang berhasil disiapkan.');
        } catch (\Throwable $e) {
            $this->warn('⚠️ [5e] Gagal menginisialisasi kategori Lapak UMKM: ' . $e->getMessage());
        }
    }

    /**
     * Pastikan tabel notifications tersedia untuk notifikasi panel admin (permohonan surat, pesan masuk, dll.).
     */
    protected function ensureNotificationsTable(): void
    {
        try {
            if (! Schema::hasTable('notifications')) {
                Schema::create('notifications', static function (Blueprint $table): void {
                    $table->uuid('id')->primary();
                    if (Blueprint::hasMacro('configId')) {
                        $table->configId();
                    } else {
                        $table->integer('config_id')->nullable()->index();
                    }
                    $table->string('type');
                    $table->morphs('notifiable');
                    $table->text('data');
                    $table->timestamp('read_at')->nullable();
                    $table->timestamps();
                    $table->index(['notifiable_type', 'notifiable_id']);
                });
                $this->info('✅ [5g] Tabel notifications berhasil dibuat untuk notifikasi permohonan surat & pesan admin.');
            } else {
                $this->info('ℹ️ [5g] Tabel notifications sudah tersedia.');
            }
        } catch (\Throwable $e) {
            $this->warn('⚠️ [5g] Gagal menyiapkan tabel notifications: ' . $e->getMessage());
        }
    }

    /**
     * Bersihkan cache sistem.
     */
    protected function flushCache(): void
    {
        try {
            (new Config())->flushQueryCache();
            (new Menu())->flushQueryCache();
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
