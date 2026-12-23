@php
    $namaDesa = ucwords($desa['nama_desa'] ?? 'Babang');
    $namaKec = ucwords($desa['nama_kecamatan'] ?? 'Bulagi Selatan');
@endphp

<!-- 3 POTENSI UNGGULAN DESA BABANG -->
<section id="potensi-unggulan" class="babang-section babang-section-white">
    <div class="babang-container">
        <div class="babang-head-center">
            <div class="babang-section-badge">
                <i class="fas fa-gem babang-accent-gold"></i>
                <span>Potensi &amp; Pesona Lokal</span>
            </div>
            <h2 class="babang-section-title">
                3 Keunggulan Utama <span class="babang-accent-teal">Desa {{ $namaDesa }}</span>
            </h2>
            <p class="babang-section-sub">
                Harmoni kekayaan alam pesisir {{ $namaKec }}, geliat ekonomi masyarakat, serta transformasi pelayanan publik desa berbasis digital.
            </p>
        </div>

        <div class="babang-grid-3">
            <!-- Card 1: Pesona Pesisir & Bahari -->
            <div class="babang-potensi-card">
                <div class="babang-potensi-visual" style="background: linear-gradient(135deg, #062f3f 0%, #0e7490 55%, #14b8a6 100%);">
                    <i class="fas fa-water babang-potensi-bgicon"></i>
                    <div class="babang-potensi-visual-inner">
                        <span class="babang-potensi-tag">
                            <i class="fas fa-umbrella-beach"></i> Bahari &amp; Alam
                        </span>
                        <span class="babang-potensi-circle">
                            <i class="fas fa-anchor"></i>
                        </span>
                    </div>
                </div>
                <div class="babang-potensi-body">
                    <div>
                        <h3 class="babang-potensi-title">Pesona Pesisir Bulagi Selatan</h3>
                        <p class="babang-potensi-desc">
                            Panorama garis pantai yang asri, perairan jernih khas Banggai Kepulauan, dan ruang geografis desa yang strategis untuk wisata bahari dan ekowisata pesisir.
                        </p>
                    </div>
                    <a href="{{ site_url('peta') }}" class="btn-babang-outline babang-btn-block">
                        <i class="fas fa-map-marked-alt babang-accent-teal"></i> Jelajahi Peta Wilayah
                    </a>
                </div>
            </div>

            <!-- Card 2: Perikanan, Pertanian & UMKM -->
            <div class="babang-potensi-card">
                <div class="babang-potensi-visual" style="background: linear-gradient(135deg, #064e3b 0%, #059669 55%, #14b8a6 100%);">
                    <i class="fas fa-store babang-potensi-bgicon"></i>
                    <div class="babang-potensi-visual-inner">
                        <span class="babang-potensi-tag">
                            <i class="fas fa-seedling"></i> Ekonomi Warga
                        </span>
                        <span class="babang-potensi-circle">
                            <i class="fas fa-shopping-bag"></i>
                        </span>
                    </div>
                </div>
                <div class="babang-potensi-body">
                    <div>
                        <h3 class="babang-potensi-title">Lapak UMKM &amp; Hasil Bumi</h3>
                        <p class="babang-potensi-desc">
                            Etalase pemasaran digital produk olahan hasil laut, perikanan tangkap, hasil perkebunan, serta kerajinan lokal karya masyarakat Desa {{ $namaDesa }}.
                        </p>
                    </div>
                    <a href="{{ site_url('lapak') }}" class="btn-babang-green babang-btn-block">
                        <i class="fas fa-store"></i> Kunjungi Lapak UMKM
                    </a>
                </div>
            </div>

            <!-- Card 3: Tata Kelola Digital & Transparansi -->
            <div class="babang-potensi-card">
                <div class="babang-potensi-visual" style="background: linear-gradient(135deg, #0c4a6e 0%, #0284c7 60%, #38bdf8 100%);">
                    <i class="fas fa-landmark babang-potensi-bgicon"></i>
                    <div class="babang-potensi-visual-inner">
                        <span class="babang-potensi-tag">
                            <i class="fas fa-shield-alt"></i> Desa Digital
                        </span>
                        <span class="babang-potensi-circle">
                            <i class="fas fa-chart-line"></i>
                        </span>
                    </div>
                </div>
                <div class="babang-potensi-body">
                    <div>
                        <h3 class="babang-potensi-title">Transparansi &amp; Layanan Publik</h3>
                        <p class="babang-potensi-desc">
                            Keterbukaan realisasi APBDes, pelayanan surat administrasi mandiri warga secara cepat, serta kanal aspirasi online yang responsif dan akuntabel.
                        </p>
                    </div>
                    <a href="{{ site_url('layanan-mandiri') }}" class="btn-babang-primary babang-btn-block">
                        <i class="fas fa-id-card"></i> Akses Layanan Mandiri
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
