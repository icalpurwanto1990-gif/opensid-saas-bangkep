@php
    $namaDesa = ucwords($desa['nama_desa'] ?? 'Babang');
    $namaKec = ucwords($desa['nama_kecamatan'] ?? 'Bulagi Selatan');
@endphp

<!-- 3 POTENSI UNGGULAN DESA BABANG -->
<section id="potensi-unggulan" class="py-16 bg-white">
    <div class="container mx-auto px-4 lg:px-8">
        <!-- Centered Section Header -->
        <div class="text-center max-w-2xl mx-auto mb-12">
            <div class="babang-section-badge mb-3">
                <i class="fas fa-gem text-[#f5b82e]"></i>
                <span>Potensi &amp; Pesona Lokal</span>
            </div>
            <h2 class="text-3xl md:text-4xl font-black text-[#062f3f] mb-3">
                3 Keunggulan Utama <span class="text-[#0e7490]">Desa {{ $namaDesa }}</span>
            </h2>
            <p class="text-sm md:text-base text-slate-500">
                Harmoni kekayaan alam pesisir {{ $namaKec }}, geliat ekonomi masyarakat, serta transformasi pelayanan publik desa berbasis digital.
            </p>
        </div>

        <!-- 3 Coastal Visual Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            <!-- Card 1: Pesona Pesisir & Bahari -->
            <div class="babang-potensi-card">
                <div class="babang-potensi-visual" style="background: linear-gradient(135deg, #062f3f 0%, #0e7490 55%, #14b8a6 100%);">
                    <i class="fas fa-water text-white/15 text-[110px] absolute -right-4 -top-4"></i>
                    <div class="babang-potensi-visual-inner">
                        <span class="px-3 py-1 rounded-full bg-[#f5b82e] text-[#062f3f] text-[11px] font-extrabold uppercase tracking-wider">
                            <i class="fas fa-umbrella-beach mr-1"></i> Bahari &amp; Alam
                        </span>
                        <span class="w-10 h-10 rounded-full bg-white/15 backdrop-blur-md text-white flex items-center justify-center border border-white/25">
                            <i class="fas fa-anchor"></i>
                        </span>
                    </div>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-extrabold text-[#062f3f] mb-2">Pesona Pesisir Bulagi Selatan</h3>
                        <p class="text-xs md:text-sm text-slate-600 leading-relaxed mb-5">
                            Panorama garis pantai yang asri, perairan jernih khas Banggai Kepulauan, dan ruang geografis desa yang strategis untuk wisata bahari dan ekowisata pesisir.
                        </p>
                    </div>
                    <a href="{{ site_url('peta') }}" class="btn-babang-outline w-full !text-xs">
                        <i class="fas fa-map-marked-alt text-[#0e7490]"></i> Jelajahi Peta Wilayah
                    </a>
                </div>
            </div>

            <!-- Card 2: Perikanan, Pertanian & UMKM -->
            <div class="babang-potensi-card">
                <div class="babang-potensi-visual" style="background: linear-gradient(135deg, #064e3b 0%, #059669 55%, #14b8a6 100%);">
                    <i class="fas fa-store text-white/15 text-[110px] absolute -right-4 -top-4"></i>
                    <div class="babang-potensi-visual-inner">
                        <span class="px-3 py-1 rounded-full bg-[#f5b82e] text-[#062f3f] text-[11px] font-extrabold uppercase tracking-wider">
                            <i class="fas fa-seedling mr-1"></i> Ekonomi Warga
                        </span>
                        <span class="w-10 h-10 rounded-full bg-white/15 backdrop-blur-md text-white flex items-center justify-center border border-white/25">
                            <i class="fas fa-shopping-bag"></i>
                        </span>
                    </div>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-extrabold text-[#062f3f] mb-2">Lapak UMKM &amp; Hasil Bumi</h3>
                        <p class="text-xs md:text-sm text-slate-600 leading-relaxed mb-5">
                            Etalase pemasaran digital produk olahan hasil laut, perikanan tangkap, hasil perkebunan, serta kerajinan lokal karya masyarakat Desa {{ $namaDesa }}.
                        </p>
                    </div>
                    <a href="{{ site_url('lapak') }}" class="btn-babang-green w-full !text-xs">
                        <i class="fas fa-store"></i> Kunjungi Lapak UMKM
                    </a>
                </div>
            </div>

            <!-- Card 3: Tata Kelola Digital & Transparansi -->
            <div class="babang-potensi-card">
                <div class="babang-potensi-visual" style="background: linear-gradient(135deg, #0c4a6e 0%, #0284c7 60%, #38bdf8 100%);">
                    <i class="fas fa-landmark text-white/15 text-[110px] absolute -right-4 -top-4"></i>
                    <div class="babang-potensi-visual-inner">
                        <span class="px-3 py-1 rounded-full bg-[#f5b82e] text-[#062f3f] text-[11px] font-extrabold uppercase tracking-wider">
                            <i class="fas fa-shield-alt mr-1"></i> Desa Digital
                        </span>
                        <span class="w-10 h-10 rounded-full bg-white/15 backdrop-blur-md text-white flex items-center justify-center border border-white/25">
                            <i class="fas fa-chart-line"></i>
                        </span>
                    </div>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-extrabold text-[#062f3f] mb-2">Transparansi &amp; Layanan Publik</h3>
                        <p class="text-xs md:text-sm text-slate-600 leading-relaxed mb-5">
                            Keterbukaan realisasi APBDes, pelayanan surat administrasi mandiri warga secara cepat, serta kanal aspirasi online yang responsif dan akuntabel.
                        </p>
                    </div>
                    <a href="{{ site_url('layanan-mandiri') }}" class="btn-babang-primary w-full !text-xs">
                        <i class="fas fa-id-card"></i> Akses Layanan Mandiri
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
