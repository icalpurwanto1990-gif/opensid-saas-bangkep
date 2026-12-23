@php
    $namaDesa = $desa['nama_desa'] ?? 'Babang';
    $namaKec = $desa['nama_kecamatan'] ?? 'Bulagi Selatan';
    $namaKab = $desa['nama_kabupaten'] ?? 'Banggai Kepulauan';
    $alamatKantor = $desa['alamat_kantor'] ?? $desa['kantor_desa'] ?? 'Jl. Trans Bulagi Selatan, Desa Babang, Kec. Bulagi Selatan';
    $telepon = $desa['telepon'] ?? '';
    $emailDesa = $desa['email_desa'] ?? '';
    $kodepos = $desa['kode_pos'] ?? '94882';
@endphp

<!-- OCEAN WAVE SVG DIVIDER -->
<div class="babang-footer-wave bg-transparent">
    <svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,32 C240,78 480,0 720,38 C960,76 1200,12 1440,42 L1440,80 L0,80 Z" fill="#062f3f"></path>
    </svg>
</div>

<footer class="babang-footer">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- 1. Identitas Desa -->
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ gambar_desa($desa['logo']) }}" alt="Logo Desa {{ ucwords($namaDesa) }}" class="w-12 h-12 object-contain brightness-110">
                    <div>
                        <span class="babang-brand-badge">PEMERINTAH DESA</span>
                        <div class="text-xl font-black text-white tracking-wide mt-0.5">DESA {{ strtoupper($namaDesa) }}</div>
                    </div>
                </div>
                <p class="text-xs text-sky-100/75 leading-relaxed">
                    Portal Informasi &amp; Pelayanan Digital Resmi Desa {{ ucwords($namaDesa) }}, Kecamatan {{ ucwords($namaKec) }}, Kabupaten {{ ucwords($namaKab) }}. Mewujudkan tata kelola desa pesisir yang transparan, inovatif, dan melayani.
                </p>
                <div class="pt-1">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 text-[#f5b82e] text-xs font-bold border border-sky-300/20">
                        <i class="fas fa-check-circle text-[#14b8a6]"></i> Portal Pelayanan Terpadu
                    </span>
                </div>
            </div>

            <!-- 2. Kantor & Jam Pelayanan -->
            <div>
                <h4>Kantor &amp; Jam Pelayanan</h4>
                <ul class="space-y-3 text-xs text-sky-100/85">
                    <li class="flex items-start gap-2.5">
                        <i class="fas fa-map-marker-alt text-[#f5b82e] mt-1 shrink-0"></i>
                        <span>{{ $alamatKantor }}, Kode Pos {{ $kodepos }}</span>
                    </li>
                    @if ($telepon)
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-phone-alt text-[#14b8a6] shrink-0"></i>
                            <a href="tel:{{ $telepon }}">{{ $telepon }}</a>
                        </li>
                    @endif
                    @if ($emailDesa)
                        <li class="flex items-center gap-2.5">
                            <i class="far fa-envelope text-[#7dd3fc] shrink-0"></i>
                            <a href="mailto:{{ $emailDesa }}">{{ $emailDesa }}</a>
                        </li>
                    @endif
                    <li class="flex items-start gap-2.5 pt-1">
                        <i class="far fa-clock text-[#f5b82e] mt-1 shrink-0"></i>
                        <div>
                            <div class="font-bold text-white">Jam Kerja Kantor Desa:</div>
                            <div class="text-sky-200/75">Senin – Kamis : 08:00 – 15:30 WITA</div>
                            <div class="text-sky-200/75">Jumat : 08:00 – 11:30 WITA</div>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- 3. Tautan Penting -->
            <div>
                <h4>Tautan Penting</h4>
                <ul class="space-y-2.5 text-xs text-sky-100/85">
                    <li>
                        <a href="https://bangkepkab.go.id" target="_blank" rel="noopener" class="flex items-center gap-2">
                            <i class="fas fa-angle-right text-[#f5b82e]"></i> Pemkab Banggai Kepulauan
                        </a>
                    </li>
                    <li>
                        <a href="{{ site_url('diskominfo') }}" class="flex items-center gap-2">
                            <i class="fas fa-angle-right text-[#f5b82e]"></i> Diskominfo Bangkep
                        </a>
                    </li>
                    <li>
                        <a href="https://kemendesa.go.id" target="_blank" rel="noopener" class="flex items-center gap-2">
                            <i class="fas fa-angle-right text-[#f5b82e]"></i> Kementerian Desa PDTT
                        </a>
                    </li>
                    <li>
                        <a href="{{ site_url('layanan-mandiri') }}" class="flex items-center gap-2">
                            <i class="fas fa-id-card text-[#14b8a6]"></i> Masuk Layanan Mandiri
                        </a>
                    </li>
                    <li>
                        <a href="{{ site_url('pengaduan') }}" class="flex items-center gap-2">
                            <i class="fas fa-comment-dots text-[#14b8a6]"></i> Pengaduan Warga
                        </a>
                    </li>
                    <li>
                        <a href="{{ site_url('lapak') }}" class="flex items-center gap-2">
                            <i class="fas fa-store text-[#f5b82e]"></i> Lapak UMKM Desa
                        </a>
                    </li>
                </ul>
            </div>

            <!-- 4. Saluran Informasi -->
            <div>
                <h4>Saluran Informasi</h4>
                <p class="text-xs text-sky-100/80 mb-3 leading-relaxed">
                    Ikuti perkembangan kegiatan pembangunan dan pengumuman resmi Desa {{ ucwords($namaDesa) }} melalui kanal media sosial resmi:
                </p>
                <div class="flex flex-wrap gap-2 mb-4">
                    @if (!empty($sosmed))
                        @foreach ($sosmed as $social)
                            @if ($social['link'])
                                <a href="{{ $social['link'] }}" target="_blank" rel="noopener"
                                   class="w-9 h-9 rounded-full bg-white/10 border border-sky-300/20 flex items-center justify-center text-sky-100 hover:text-[#062f3f] hover:bg-[#f5b82e] transition-colors"
                                   title="{{ $social['nama'] }}">
                                    <i class="fab fa-{{ strtolower($social['nama']) == 'facebook' ? 'facebook-f' : strtolower($social['nama']) }} text-xs"></i>
                                </a>
                            @endif
                        @endforeach
                    @endif
                </div>

                <div class="p-3.5 rounded-[16px] bg-white/5 border border-sky-300/20 text-[11px] text-sky-100/80">
                    <div class="font-bold text-[#f5b82e] mb-1"><i class="fas fa-shield-alt mr-1"></i> Transparansi Publik</div>
                    Masyarakat berhak mendapatkan informasi publik desa secara transparan dan akuntabel sesuai amanat UU No. 6 Tahun 2014 tentang Desa.
                </div>
            </div>
        </div>

        <!-- Footer Bottom Bar -->
        <div class="babang-footer-bottom flex flex-col md:flex-row items-center justify-between gap-3 md:gap-4 text-center md:text-left">
            <div>
                &copy; {{ date('Y') }} Pemerintah Desa {{ ucwords($namaDesa) }}. Hak cipta dilindungi undang-undang.
            </div>
            <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1 text-xs">
                <span>Portal Resmi: <strong class="text-white">Desa {{ ucwords($namaDesa) }}</strong></span>
                <span class="hidden sm:inline text-sky-300/30">|</span>
                <span>Didukung oleh <strong class="text-[#f5b82e]">Pemerintah Desa {{ ucwords($namaDesa) }} &amp; Diskominfo Bangkep</strong></span>
            </div>
        </div>
    </div>
</footer>
