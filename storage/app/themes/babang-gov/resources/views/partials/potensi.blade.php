@php
    $namaDesa = ucwords($desa['nama_desa'] ?? 'Babang');
    $namaKec  = ucwords($desa['nama_kecamatan'] ?? 'Bulagi Selatan');

    // Baca opsi tema sekali saja (zero disk I/O berulang)
    $temaOpsi = [];
    try {
        $activeTheme = function_exists('theme_active') ? theme_active() : null;
        if ($activeTheme && is_array($activeTheme->opsi ?? null)) {
            $temaOpsi = $activeTheme->opsi;
        }
    } catch (\Throwable $e) {
        $temaOpsi = [];
    }

    $optStr = static function (string $key, string $default = '') use ($temaOpsi): string {
        $val = trim((string) ($temaOpsi[$key] ?? ''));

        return $val !== '' ? $val : $default;
    };

    $resolveImg = static function (string $key) use ($temaOpsi): string {
        $localPath = trim((string) ($temaOpsi[$key] ?? ''));
        if ($localPath !== '' && is_file(FCPATH . ltrim($localPath, '/'))) {
            return base_url($localPath);
        }
        $extUrl = trim((string) ($temaOpsi['url_' . $key] ?? ''));
        if ($extUrl !== '' && filter_var($extUrl, FILTER_VALIDATE_URL)) {
            return $extUrl;
        }

        return '';
    };

    $resolveLink = static function (string $raw, string $fallback) {
        $link = trim($raw !== '' ? $raw : $fallback);
        if (str_starts_with($link, '#') || filter_var($link, FILTER_VALIDATE_URL)) {
            return $link;
        }

        return site_url(ltrim($link, '/'));
    };

    $potensiBadge    = $optStr('potensi_badge', 'Potensi & Pesona Lokal');
    $potensiJudul    = $optStr('potensi_judul', '');
    $potensiSubjudul = $optStr(
        'potensi_subjudul',
        "Harmoni kekayaan alam pesisir {$namaKec}, geliat ekonomi masyarakat, serta transformasi pelayanan publik desa berbasis digital."
    );

    $potensiCards = [
        [
            'photo'     => $resolveImg('potensi_1_gambar'),
            'gradient'  => 'linear-gradient(135deg, #062f3f 0%, #0e7490 55%, #14b8a6 100%)',
            'bg_icon'   => 'fa-water',
            'tag_icon'  => 'fa-umbrella-beach',
            'circle_ic' => 'fa-anchor',
            'tag'       => $optStr('potensi_1_tag', 'Bahari & Alam'),
            'title'     => $optStr('potensi_1_judul', "Pesona Pesisir {$namaKec}"),
            'desc'      => $optStr('potensi_1_deskripsi', 'Panorama garis pantai yang asri, perairan jernih khas Banggai Kepulauan, dan ruang geografis desa yang strategis untuk wisata bahari dan ekowisata pesisir.'),
            'btn_label' => $optStr('potensi_1_btn_label', 'Jelajahi Peta Wilayah'),
            'btn_href'  => $resolveLink($optStr('potensi_1_btn_link', 'peta'), 'peta'),
            'btn_class' => 'btn-babang-outline babang-btn-block',
            'btn_icon'  => 'fa-map-marked-alt babang-accent-teal',
        ],
        [
            'photo'     => $resolveImg('potensi_2_gambar'),
            'gradient'  => 'linear-gradient(135deg, #064e3b 0%, #059669 55%, #14b8a6 100%)',
            'bg_icon'   => 'fa-store',
            'tag_icon'  => 'fa-seedling',
            'circle_ic' => 'fa-shopping-bag',
            'tag'       => $optStr('potensi_2_tag', 'Ekonomi Warga'),
            'title'     => $optStr('potensi_2_judul', 'Lapak UMKM & Hasil Bumi'),
            'desc'      => $optStr('potensi_2_deskripsi', "Etalase pemasaran digital produk olahan hasil laut, perikanan tangkap, hasil perkebunan, serta kerajinan lokal karya masyarakat Desa {$namaDesa}."),
            'btn_label' => $optStr('potensi_2_btn_label', 'Kunjungi Lapak UMKM'),
            'btn_href'  => $resolveLink($optStr('potensi_2_btn_link', 'lapak'), 'lapak'),
            'btn_class' => 'btn-babang-green babang-btn-block',
            'btn_icon'  => 'fa-store',
        ],
        [
            'photo'     => $resolveImg('potensi_3_gambar'),
            'gradient'  => 'linear-gradient(135deg, #0c4a6e 0%, #0284c7 60%, #38bdf8 100%)',
            'bg_icon'   => 'fa-landmark',
            'tag_icon'  => 'fa-shield-alt',
            'circle_ic' => 'fa-chart-line',
            'tag'       => $optStr('potensi_3_tag', 'Desa Digital'),
            'title'     => $optStr('potensi_3_judul', 'Transparansi & Layanan Publik'),
            'desc'      => $optStr('potensi_3_deskripsi', 'Keterbukaan realisasi APBDes, pelayanan surat administrasi mandiri warga secara cepat, serta kanal aspirasi online yang responsif dan akuntabel.'),
            'btn_label' => $optStr('potensi_3_btn_label', 'Akses Layanan Mandiri'),
            'btn_href'  => $resolveLink($optStr('potensi_3_btn_link', 'layanan-mandiri'), 'layanan-mandiri'),
            'btn_class' => 'btn-babang-primary babang-btn-block',
            'btn_icon'  => 'fa-id-card',
        ],
    ];
@endphp

<!-- 3 POTENSI UNGGULAN DESA (ADMIN-CUSTOMIZABLE v3.3.0) -->
<section id="potensi-unggulan" class="babang-section babang-section-white">
    <div class="babang-container">
        <div class="babang-head-center">
            <div class="babang-section-badge">
                <i class="fas fa-gem babang-accent-gold"></i>
                <span>{{ $potensiBadge }}</span>
            </div>
            <h2 class="babang-section-title">
                @if ($potensiJudul !== '')
                    {{ $potensiJudul }}
                @else
                    3 Keunggulan Utama <span class="babang-accent-teal">Desa {{ $namaDesa }}</span>
                @endif
            </h2>
            <p class="babang-section-sub">{{ $potensiSubjudul }}</p>
        </div>

        <div class="babang-grid-3">
            @foreach ($potensiCards as $card)
                @php
                    $isExternalBtn = (bool) filter_var($card['btn_href'], FILTER_VALIDATE_URL)
                        && ! str_starts_with($card['btn_href'], base_url());
                @endphp
                <div class="babang-potensi-card">
                    <div class="babang-potensi-visual {{ $card['photo'] !== '' ? 'has-photo' : '' }}" style="background: {{ $card['gradient'] }};">
                        @if ($card['photo'] !== '')
                            <img src="{{ $card['photo'] }}"
                                 alt="{{ $card['title'] }}"
                                 class="babang-potensi-photo"
                                 loading="lazy"
                                 decoding="async">
                        @else
                            <i class="fas {{ $card['bg_icon'] }} babang-potensi-bgicon" aria-hidden="true"></i>
                        @endif
                        <div class="babang-potensi-visual-inner">
                            <span class="babang-potensi-tag">
                                <i class="fas {{ $card['tag_icon'] }}"></i> {{ $card['tag'] }}
                            </span>
                            <span class="babang-potensi-circle">
                                <i class="fas {{ $card['circle_ic'] }}"></i>
                            </span>
                        </div>
                    </div>
                    <div class="babang-potensi-body">
                        <div>
                            <h3 class="babang-potensi-title">{{ $card['title'] }}</h3>
                            <p class="babang-potensi-desc">{{ $card['desc'] }}</p>
                        </div>
                        <a href="{{ $card['btn_href'] }}"
                           class="{{ $card['btn_class'] }}"
                           @if ($isExternalBtn) target="_blank" rel="noopener noreferrer" @endif>
                            <i class="fas {{ $card['btn_icon'] }}"></i> {{ $card['btn_label'] }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
