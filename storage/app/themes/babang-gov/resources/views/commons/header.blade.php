@php
    $namaDesa = $desa['nama_desa'] ?? 'Babang';
    $namaKec = $desa['nama_kecamatan'] ?? 'Bulagi Selatan';
    $namaKab = $desa['nama_kabupaten'] ?? 'Banggai Kepulauan';
    $headerSolidClass = !empty($isHomePage) ? '' : 'header-solid';
@endphp

<!-- FLOATING DUAL-LAYER HEADER (COASTAL TROPICAL MODERN) -->
<header id="babangHeaderWrapper" class="babang-header-wrapper {{ $headerSolidClass }} notranslate" translate="no">
    <!-- 1. TOP UTILITY BAR (DEEP OCEAN NAVY) -->
    <div class="babang-topbar px-3 lg:px-8">
        <div class="container mx-auto flex items-center justify-between gap-3">
            <!-- Left: BABANG INFO Pill + Live Ticker -->
            <div class="flex items-center gap-3 flex-1 min-w-0">
                <span class="babang-info-pill shrink-0">
                    <i class="fas fa-bolt text-[10px]"></i>
                    <span>{{ strtoupper($namaDesa) }} INFO</span>
                </span>
                <div class="babang-marquee-wrap hidden sm:block">
                    <div class="babang-marquee-track text-xs font-medium text-sky-50">
                        @if (!empty($teks_berjalan) && count($teks_berjalan) > 0)
                            @foreach ($teks_berjalan as $marquee)
                                <span class="inline-flex items-center gap-2">
                                    <i class="fas fa-circle text-[5px] text-[#f5b82e]"></i>
                                    <span>{{ $marquee['teks'] }}</span>
                                    @if (trim($marquee['tautan'] ?? '') && !empty($marquee['judul_tautan']))
                                        <a href="{{ $marquee['tautan'] }}" class="text-[#f5b82e] underline font-bold hover:text-white">{{ $marquee['judul_tautan'] }}</a>
                                    @endif
                                </span>
                            @endforeach
                        @else
                            <span class="inline-flex items-center gap-2">
                                <i class="fas fa-circle text-[5px] text-[#f5b82e]"></i>
                                <span>Portal Resmi Pemerintah Desa {{ ucwords($namaDesa) }}, Kec. {{ ucwords($namaKec) }}, Kab. {{ ucwords($namaKab) }} — Pesona Pesisir Selatan &amp; Tata Kelola Desa Digital yang Transparan</span>
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <i class="fas fa-circle text-[5px] text-[#f5b82e]"></i>
                                <span>Jam Pelayanan Kantor Desa: Senin – Kamis (08:00 – 15:30 WITA) &amp; Jumat (08:00 – 11:30 WITA)</span>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right: Language Switcher + Quick CTA + Login Admin -->
            <div class="flex items-center gap-2 shrink-0">
                <!-- Indonesia | English Pill Switcher -->
                <div class="babang-lang-pill hidden md:inline-flex" role="group" aria-label="Pilih Bahasa">
                    <button type="button" class="babang-lang-btn active" data-babang-lang="id" title="Bahasa Indonesia">
                        <span class="inline-block w-3.5 h-2.5 rounded-[2px] overflow-hidden border border-black/15" style="background: linear-gradient(to bottom, #dc2626 50%, #ffffff 50%);"></span>
                        <span>Indonesia</span>
                    </button>
                    <button type="button" class="babang-lang-btn" data-babang-lang="en" title="English">
                        <i class="fas fa-globe text-[10px] text-[#7dd3fc]"></i>
                        <span>English</span>
                    </button>
                </div>

                <!-- Quick Citizen Service Pill -->
                <a href="{{ site_url('layanan-mandiri') }}" class="babang-top-glass-btn hidden sm:inline-flex">
                    <i class="fas fa-id-card text-[#f5b82e]"></i>
                    <span>Layanan Mandiri</span>
                </a>

                <!-- Gold Login Admin Pill -->
                <a href="{{ site_url('siteman') }}" class="babang-top-gold-btn">
                    <i class="fas fa-user-lock"></i>
                    <span>Login Admin</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. MAIN GLASS NAVIGATION BAR -->
    <div class="babang-navbar px-3 lg:px-8">
        <div class="container mx-auto flex items-center justify-between gap-2.5 sm:gap-4">
            <!-- Brand Crest & Identity -->
            <a href="{{ site_url('/') }}" class="flex items-center gap-2.5 sm:gap-3 group min-w-0 flex-1 lg:flex-initial lg:shrink-0">
                <img src="{{ gambar_desa($desa['logo']) }}" alt="Logo Desa {{ ucwords($namaDesa) }}"
                     class="w-9 h-9 sm:w-11 sm:h-11 lg:w-12 lg:h-12 object-contain shrink-0 drop-shadow-md group-hover:scale-105 transition-transform duration-300">
                <div class="min-w-0">
                    <span class="babang-brand-badge">PEMERINTAH DESA</span>
                    <div class="babang-brand-name truncate">DESA {{ strtoupper($namaDesa) }}</div>
                    <div class="babang-brand-sub truncate">{{ ucwords($namaKec) }} &bull; {{ ucwords($namaKab) }}</div>
                </div>
            </a>

            <!-- Desktop & Mobile Nav -->
            @include('theme::commons.main_menu')
        </div>
    </div>
</header>

<!-- Mobile Drawer Overlay -->
@include('theme::commons.mobile_menu')
