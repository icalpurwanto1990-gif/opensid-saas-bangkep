@php
    // Tidak ada rute /bantuan. Gunakan halaman statistik bantuan bila menunya aktif; jika tidak, arahkan ke Layanan Mandiri.
    $bantuanAktif = false;
    try {
        $bantuanAktif = \App\Models\Menu::active()->whereLink('statistik/bantuan_penduduk')->exists();
    } catch (\Throwable $e) {
        $bantuanAktif = false;
    }
    $bantuanUrl = $bantuanAktif ? site_url('data-statistik/bantuan-penduduk') : site_url('layanan-mandiri');
@endphp
<section id="layanan" class="babang-section babang-section-ice">
    <div class="babang-container">
        <div class="babang-head-row">
            <div>
                <div class="babang-section-badge">
                    <i class="fas fa-concierge-bell babang-accent-gold"></i>
                    <span>Administrasi &amp; Pelayanan Warga</span>
                </div>
                <h2 class="babang-section-title">
                    Layanan Terintegrasi <span class="babang-accent-teal">Desa {{ ucwords($desa['nama_desa'] ?? 'Babang') }}</span>
                </h2>
                <p class="babang-section-sub">
                    Kemudahan akses mandiri permohonan surat, pengaduan warga, lapak UMKM, transparansi bansos, dan informasi geografis desa.
                </p>
            </div>
            <a href="{{ site_url('layanan-mandiri') }}" class="btn-babang-primary" style="flex-shrink: 0;">
                <span>Masuk Layanan Mandiri</span>
                <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
            </a>
        </div>

        <div class="babang-grid-services">
            <div class="babang-service-card">
                <div>
                    <div class="babang-service-icon" style="background-color: #ecfeff; color: #0e7490;">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <h3 class="babang-service-title">Layanan Surat Mandiri</h3>
                    <p class="babang-service-desc">Permohonan Surat Keterangan Usaha, Domisili, Pengantar SKCK, Kelahiran &amp; Kematian secara online menggunakan PIN Warga.</p>
                </div>
                <a href="{{ site_url('layanan-mandiri') }}" class="btn-babang-primary babang-btn-block">
                    <i class="fas fa-id-card"></i> Masuk Layanan Mandiri
                </a>
            </div>

            <div class="babang-service-card">
                <div>
                    <div class="babang-service-icon" style="background-color: #ecfdf5; color: #059669;">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3 class="babang-service-title">Pengaduan Masyarakat</h3>
                    <p class="babang-service-desc">Kanal resmi penyampaian aspirasi, masukan pembangunan, pengaduan pelayanan, dan laporan fasilitas publik langsung ke pemerintah desa.</p>
                </div>
                <a href="{{ site_url('pengaduan') }}" class="btn-babang-green babang-btn-block">
                    <i class="fas fa-paper-plane"></i> Kirim Laporan Aspirasi
                </a>
            </div>

            <div class="babang-service-card">
                <div>
                    <div class="babang-service-icon" style="background-color: #fffbeb; color: #d97706;">
                        <i class="fas fa-store"></i>
                    </div>
                    <h3 class="babang-service-title">Lapak Produk UMKM</h3>
                    <p class="babang-service-desc">Etalase digital pemasaran produk lokal olahan hasil laut, perikanan, pertanian, dan kerajinan tangan khas warga Desa {{ ucwords($desa['nama_desa'] ?? 'Babang') }}.</p>
                </div>
                <a href="{{ site_url('lapak') }}" class="btn-babang-outline babang-btn-block">
                    <i class="fas fa-shopping-basket"></i> Jelajahi Produk Warga
                </a>
            </div>

            <div class="babang-service-card">
                <div>
                    <div class="babang-service-icon" style="background-color: #f0f9ff; color: #0284c7;">
                        <i class="fas fa-search-location"></i>
                    </div>
                    <h3 class="babang-service-title">Lacak Dokumen Surat</h3>
                    <p class="babang-service-desc">Pantau status verifikasi dan penandatanganan dokumen administrasi Anda secara real-time, mudah, dan transparan.</p>
                </div>
                <a href="{{ site_url('layanan-mandiri') }}" class="btn-babang-outline babang-btn-block">
                    <i class="fas fa-check-circle"></i> Cek Status Berkas
                </a>
            </div>

            <div class="babang-service-card">
                <div>
                    <div class="babang-service-icon" style="background-color: #f0fdfa; color: #0d9488;">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h3 class="babang-service-title">Cek Program Bantuan</h3>
                    <p class="babang-service-desc">Keterbukaan informasi penerima manfaat program bantuan sosial (BLT Dana Desa, PKH, BPNT) di Desa {{ ucwords($desa['nama_desa'] ?? 'Babang') }}.</p>
                </div>
                <a href="{{ $bantuanUrl }}" class="btn-babang-outline babang-btn-block">
                    <i class="fas fa-users"></i> Informasi Bantuan Sosial
                </a>
            </div>

            <div class="babang-service-card">
                <div>
                    <div class="babang-service-icon" style="background-color: #ecfeff; color: #0891b2;">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h3 class="babang-service-title">Peta Wilayah &amp; Geografis</h3>
                    <p class="babang-service-desc">Eksplorasi batas wilayah administratif dusun, sarana umum, fasilitas kesehatan, pesisir, dan letak kantor desa secara interaktif.</p>
                </div>
                <a href="{{ site_url('peta') }}" class="btn-babang-outline babang-btn-block">
                    <i class="fas fa-globe"></i> Buka Peta Interaktif
                </a>
            </div>
        </div>
    </div>
</section>
