@php
    $namaDesa = $desa['nama_desa'] ?? 'Babang';
    $namaKec = $desa['nama_kecamatan'] ?? 'Bulagi Selatan';
    $namaKab = $desa['nama_kabupaten'] ?? 'Banggai Kepulauan';
    $namaProv = $desa['nama_propinsi'] ?? 'Sulawesi Tengah';

    // 1. Kumpulkan slide dari pengaturan Admin Web -> Slider ($slider_gambar)
    $heroSlides = [];
    $sliderSumber = (string) ($slider_gambar['sumber'] ?? '');
    $sliderLokasi = (string) ($slider_gambar['lokasi'] ?? '');

    if (!empty($slider_gambar['gambar']) && is_array($slider_gambar['gambar'])) {
        foreach ($slider_gambar['gambar'] as $slideItem) {
            $rawImg = trim((string) ($slideItem['gambar'] ?? ''));
            if ($rawImg === '') {
                continue;
            }

            $imgUrl = '';
            $isExternalUrl = (($slideItem['jenis'] ?? 1) == 2) || (bool) filter_var($rawImg, FILTER_VALIDATE_URL);

            if ($isExternalUrl) {
                $imgUrl = $rawImg;
            } else {
                $sedangPath = $sliderLokasi . 'sedang_' . $rawImg;
                $rawPath = $sliderLokasi . $rawImg;
                if (is_file(FCPATH . $sedangPath)) {
                    $imgUrl = base_url($sedangPath);
                } elseif (is_file(FCPATH . $rawPath)) {
                    $imgUrl = base_url($rawPath);
                }
            }

            if ($imgUrl === '') {
                continue;
            }

            $slideCaption = trim(html_entity_decode(strip_tags((string) ($slideItem['judul'] ?? $slideItem['nama'] ?? '')), ENT_QUOTES));
            $slideLink = '';
            if ($sliderSumber !== '3' && !empty($slideItem['slug']) && !empty($slideItem['thn'])) {
                $slideLink = site_url('artikel/' . buat_slug($slideItem));
            }

            $heroSlides[] = [
                'url'     => $imgUrl,
                'caption' => $slideCaption,
                'link'    => $slideLink,
                'type'    => $sliderSumber === '3' ? 'galeri' : 'artikel',
            ];
        }
    }

    // 2. Fallback berjenjang jika Admin Slider belum berisi foto: Latar Website -> Foto Pesisir Bawaan
    if (empty($heroSlides)) {
        $fallbackBgUrl = '';
        if (!empty($latar_website) && is_file(FCPATH . $latar_website) && !str_contains($latar_website, 'default')) {
            $fallbackBgUrl = base_url($latar_website);
        } else {
            $localJpg = 'desa/themes/babang-gov/assets/images/hero-babang-coastal.jpg';
            $localPng = 'desa/themes/babang-gov/assets/images/hero-babang-coastal.png';
            if (is_file(FCPATH . $localJpg)) {
                $fallbackBgUrl = theme_asset('images/hero-babang-coastal.jpg', ['themeVersion' => $themeVersion ?? 'v3.1.0']);
            } elseif (is_file(FCPATH . $localPng)) {
                $fallbackBgUrl = theme_asset('images/hero-babang-coastal.png', ['themeVersion' => $themeVersion ?? 'v3.1.0']);
            } else {
                $fallbackBgUrl = theme_asset('images/header-bg.jpg', ['themeVersion' => $themeVersion ?? 'v3.1.0']);
            }
        }

        $heroSlides[] = [
            'url'     => $fallbackBgUrl,
            'caption' => '',
            'link'    => '',
            'type'    => 'default',
        ];
    }

    $hasMultipleSlides = count($heroSlides) > 1;
    $firstSlide = $heroSlides[0];
@endphp

<!-- IMMERSIVE FULL-BLEED COASTAL TROPICAL HERO SLIDER (v3.1.0 — ADMIN MANAGED) -->
<section id="hero"
         class="babang-hero-section {{ $hasMultipleSlides ? 'has-hero-slider' : '' }}"
         data-hero-slider="{{ $hasMultipleSlides ? 'true' : 'false' }}"
         data-hero-interval="6000"
         aria-label="Banner Utama Desa {{ ucwords($namaDesa) }}">

    <!-- Background Slide Layers (GPU Crossfade + Subtle Ken Burns) -->
    <div class="babang-hero-slides" aria-hidden="true">
        @foreach ($heroSlides as $idx => $slide)
            <div class="babang-hero-slide {{ $idx === 0 ? 'is-active' : '' }}"
                 data-hero-slide="{{ $idx }}"
                 data-slide-caption="{{ $slide['caption'] }}"
                 data-slide-link="{{ $slide['link'] }}"
                 data-slide-type="{{ $slide['type'] }}">
                <img src="{{ $slide['url'] }}"
                     alt="{{ $slide['caption'] !== '' ? $slide['caption'] : 'Pesona Pesisir Desa ' . ucwords($namaDesa) }}"
                     class="babang-hero-slide-img"
                     @if ($idx === 0) fetchpriority="high" decoding="async" @else loading="lazy" decoding="async" @endif>
            </div>
        @endforeach
    </div>

    <div class="babang-hero-overlay"></div>

    @if ($hasMultipleSlides)
        <!-- Frosted Glass Left / Right Arrows (Desktop & Tablet) -->
        <button type="button" class="babang-hero-nav-btn babang-hero-prev" id="babangHeroPrev" aria-label="Slide sebelumnya" title="Slide sebelumnya">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button type="button" class="babang-hero-nav-btn babang-hero-next" id="babangHeroNext" aria-label="Slide berikutnya" title="Slide berikutnya">
            <i class="fas fa-chevron-right"></i>
        </button>
    @endif

    <div class="babang-container babang-hero-content">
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
        <div class="babang-hero-actions">
            <a href="#potensi-unggulan" class="btn-babang-gold">
                <i class="fas fa-compass"></i>
                <span>Jelajahi Potensi Desa</span>
            </a>
            <a href="{{ site_url('layanan-mandiri') }}" class="btn-babang-glass">
                <i class="fas fa-id-card"></i>
                <span>Layanan Surat Mandiri</span>
            </a>
        </div>
    </div>

    @if ($hasMultipleSlides)
        <!-- Bottom Frosted Controls: Animated Progress Dots + Optional Slide Caption + Play/Pause -->
        <div class="babang-hero-controls">
            <div class="babang-container babang-hero-controls-inner">
                <div class="babang-hero-caption-wrap {{ $firstSlide['caption'] === '' ? 'is-empty' : '' }}" id="babangHeroCaptionWrap">
                    @if ($firstSlide['link'] !== '')
                        <a href="{{ $firstSlide['link'] }}" class="babang-hero-caption-pill" id="babangHeroCaptionLink">
                            <i class="fas fa-newspaper"></i>
                            <span id="babangHeroCaptionText">{{ $firstSlide['caption'] }}</span>
                            <i class="fas fa-arrow-right babang-hero-caption-arrow"></i>
                        </a>
                    @else
                        <span class="babang-hero-caption-pill is-static" id="babangHeroCaptionLink">
                            <i class="fas fa-camera"></i>
                            <span id="babangHeroCaptionText">{{ $firstSlide['caption'] }}</span>
                        </span>
                    @endif
                </div>

                <div class="babang-hero-pager" role="tablist" aria-label="Pilih slide banner">
                    <div class="babang-hero-dots" id="babangHeroDots">
                        @foreach ($heroSlides as $idx => $slide)
                            <button type="button"
                                    class="babang-hero-dot {{ $idx === 0 ? 'is-active' : '' }}"
                                    data-hero-dot="{{ $idx }}"
                                    role="tab"
                                    aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                                    aria-label="Tampilkan slide {{ $idx + 1 }}">
                                <span class="babang-hero-dot-fill"></span>
                            </button>
                        @endforeach
                    </div>

                    <button type="button"
                            class="babang-hero-play-btn"
                            id="babangHeroPlayToggle"
                            aria-label="Jeda slider"
                            title="Jeda / Jalankan slider">
                        <i class="fas fa-pause"></i>
                    </button>
                </div>
            </div>
        </div>
    @endif
</section>
