@php
    $namaDesa = $desa['nama_desa'] ?? 'Babang';
    $namaKec = $desa['nama_kecamatan'] ?? 'Bulagi Selatan';
    $namaKab = $desa['nama_kabupaten'] ?? 'Banggai Kepulauan';
    $namaProv = $desa['nama_propinsi'] ?? 'Sulawesi Tengah';

    // Prioritaskan latar website unggahan admin; fallback ke gambar pesisir lokal bawaan tema
    $heroBgUrl = '';
    if (!empty($latar_website) && is_file(FCPATH . $latar_website) && !str_contains($latar_website, 'default')) {
        $heroBgUrl = base_url($latar_website);
    } else {
        $localJpg = 'desa/themes/babang-gov/assets/images/hero-babang-coastal.jpg';
        $localPng = 'desa/themes/babang-gov/assets/images/hero-babang-coastal.png';
        if (is_file(FCPATH . $localJpg)) {
            $heroBgUrl = theme_asset('images/hero-babang-coastal.jpg', ['themeVersion' => $themeVersion ?? 'v2.0.0']);
        } elseif (is_file(FCPATH . $localPng)) {
            $heroBgUrl = theme_asset('images/hero-babang-coastal.png', ['themeVersion' => $themeVersion ?? 'v2.0.0']);
        } else {
            $heroBgUrl = theme_asset('images/header-bg.jpg', ['themeVersion' => $themeVersion ?? 'v2.0.0']);
        }
    }
@endphp

<!-- IMMERSIVE FULL-BLEED COASTAL TROPICAL HERO -->
<section id="hero" class="babang-hero-section" style="background-image: url('{{ $heroBgUrl }}');">
    <div class="babang-hero-overlay"></div>

    <div class="container mx-auto px-4 lg:px-8 babang-hero-content">
        <!-- Frosted Glass Location Pill -->
        <div class="babang-hero-glass-pill">
            <span class="babang-hero-pill-gold">WONDERFUL {{ strtoupper($namaKab) }}</span>
            <span>Kec. {{ ucwords($namaKec) }} &bull; {{ ucwords($namaProv) }}</span>
        </div>

        <!-- Italic Playfair Display Sky-Cyan Tagline -->
        <div class="babang-hero-tagline">
            Pesona Pesisir Selatan Banggai Kepulauan
        </div>

        <!-- Monumental Bold Uppercase Village Title -->
        <h1 class="babang-hero-title">
            DESA {{ strtoupper($namaDesa) }}
        </h1>

        <!-- Descriptive Subtitle -->
        <p class="babang-hero-desc">
            Jelajahi keindahan pesisir tropis dan potensi bahari Desa {{ ucwords($namaDesa) }}, keramahan warga,
            produk unggulan UMKM lokal, pelayanan surat kependudukan digital, serta tata kelola pemerintahan
            Desa {{ ucwords($namaDesa) }} yang transparan dan akuntabel.
        </p>

        <!-- Dual Signature Pill CTAs -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 max-w-md sm:max-w-none mx-auto">
            <a href="#potensi-unggulan" class="btn-babang-gold w-full sm:w-auto">
                <i class="fas fa-compass"></i>
                <span>Jelajahi Potensi Desa</span>
            </a>
            <a href="{{ site_url('layanan-mandiri') }}" class="btn-babang-glass w-full sm:w-auto">
                <i class="fas fa-id-card"></i>
                <span>Layanan Surat Mandiri</span>
            </a>
        </div>
    </div>
</section>
