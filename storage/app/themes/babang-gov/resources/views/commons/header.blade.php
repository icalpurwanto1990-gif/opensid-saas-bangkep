@php
    $namaDesa = $desa['nama_desa'] ?? 'Babang';
    $namaKec = $desa['nama_kecamatan'] ?? 'Bulagi Selatan';
    $namaKab = $desa['nama_kabupaten'] ?? 'Banggai Kepulauan';
    $headerSolidClass = !empty($isHomePage) ? '' : 'header-solid';
@endphp

<!-- FLOATING DUAL-LAYER HEADER (COASTAL TROPICAL MODERN v3.4.0) -->
<header id="babangHeaderWrapper" class="babang-header-wrapper {{ $headerSolidClass }} notranslate" translate="no">
    <!-- Instant Page Navigation Loading Bar (appears immediately on menu click) -->
    <div id="babangNavLoader" class="babang-nav-loader" aria-hidden="true"></div>

    <!-- 1. TOP UTILITY BAR (DEEP OCEAN NAVY) -->
    <div class="babang-topbar">
        <div class="babang-container babang-topbar-inner">
            <!-- Left: BABANG INFO Pill + Live Ticker (>= 640px) -->
            <div class="babang-topbar-left">
                <span class="babang-info-pill">
                    <i class="fas fa-bolt"></i>
                    <span>{{ strtoupper($namaDesa) }} INFO</span>
                </span>
                <div class="babang-marquee-wrap">
                    <div class="babang-marquee-track">
                        @if (!empty($teks_berjalan) && count($teks_berjalan) > 0)
                            @foreach ($teks_berjalan as $marquee)
                                <span class="babang-marquee-item">
                                    <i class="fas fa-circle babang-marquee-dot"></i>
                                    <span>{{ $marquee['teks'] }}</span>
                                    @if (trim($marquee['tautan'] ?? '') && !empty($marquee['judul_tautan']))
                                        <a href="{{ $marquee['tautan'] }}" class="babang-marquee-link">{{ $marquee['judul_tautan'] }}</a>
                                    @endif
                                </span>
                            @endforeach
                        @else
                            <span class="babang-marquee-item">
                                <i class="fas fa-circle babang-marquee-dot"></i>
                                <span>Portal Resmi Pemerintah Desa {{ ucwords($namaDesa) }}, Kec. {{ ucwords($namaKec) }}, Kab. {{ ucwords($namaKab) }} — Pesona Pesisir Selatan &amp; Tata Kelola Desa Digital yang Transparan</span>
                            </span>
                            <span class="babang-marquee-item">
                                <i class="fas fa-circle babang-marquee-dot"></i>
                                <span>Jam Pelayanan Kantor Desa: Senin – Kamis (08:00 – 15:30 WITA) &amp; Jumat (08:00 – 11:30 WITA)</span>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right: Language Switcher (>=768px) + Layanan Mandiri (>=640px) + Login Admin (All) -->
            <div class="babang-topbar-right">
                <div class="babang-lang-pill babang-lang-pill-desktop" role="group" aria-label="Pilih Bahasa">
                    <button type="button" class="babang-lang-btn active" data-babang-lang="id" title="Bahasa Indonesia">
                        <span class="babang-flag-id"></span>
                        <span>Indonesia</span>
                    </button>
                    <button type="button" class="babang-lang-btn" data-babang-lang="en" title="English">
                        <i class="fas fa-globe" style="font-size: 10px; color: #7dd3fc;"></i>
                        <span>English</span>
                    </button>
                </div>

                <a href="{{ site_url('layanan-mandiri') }}" class="babang-top-glass-btn">
                    <i class="fas fa-id-card" style="color: #f5b82e;"></i>
                    <span>Layanan Mandiri</span>
                </a>

                <a href="{{ site_url('siteman') }}" class="babang-top-gold-btn">
                    <i class="fas fa-user-lock"></i>
                    <span>Login Admin</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. MAIN GLASS NAVIGATION BAR -->
    <div class="babang-navbar">
        <div class="babang-container babang-navbar-inner">
            <!-- Brand Crest & Identity (Explicit locked dimensions) -->
            <a href="{{ site_url('/') }}" class="babang-brand-link">
                <img src="{{ gambar_desa($desa['logo']) }}" alt="Logo Desa {{ ucwords($namaDesa) }}" class="babang-brand-logo">
                <div class="babang-brand-text">
                    <span class="babang-brand-badge">PEMERINTAH DESA</span>
                    <div class="babang-brand-name">DESA {{ strtoupper($namaDesa) }}</div>
                    <div class="babang-brand-sub">{{ ucwords($namaKec) }} &bull; {{ ucwords($namaKab) }}</div>
                </div>
            </a>

            <!-- Desktop & Mobile Nav -->
            @include('theme::commons.main_menu')
        </div>
    </div>

    <!-- 3. SMOOTH READING / SCROLL PROGRESS BAR -->
    <div class="babang-scroll-progress-track" aria-hidden="true">
        <div id="babangScrollProgress" class="babang-scroll-progress-bar"></div>
    </div>
</header>

<!-- Mobile Drawer Overlay -->
@include('theme::commons.mobile_menu')
