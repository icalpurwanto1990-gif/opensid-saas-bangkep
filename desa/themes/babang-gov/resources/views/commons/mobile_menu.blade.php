@php
    $resolveMobIcon = static function (string $name): string {
        $n = strtolower(strip_tags($name));
        if (str_contains($n, 'profil') || str_contains($n, 'tentang')) return 'fa-landmark';
        if (str_contains($n, 'pemerintah') || str_contains($n, 'aparatur') || str_contains($n, 'struktur')) return 'fa-shield-alt';
        if (str_contains($n, 'data') || str_contains($n, 'statistik')) return 'fa-chart-bar';
        if (str_contains($n, 'indeks') || str_contains($n, 'idm') || str_contains($n, 'sdgs')) return 'fa-chart-line';
        if (str_contains($n, 'wisata') || str_contains($n, 'potensi')) return 'fa-water';
        if (str_contains($n, 'lapak') || str_contains($n, 'umkm') || str_contains($n, 'bumdes')) return 'fa-store';
        if (str_contains($n, 'layanan') || str_contains($n, 'surat')) return 'fa-concierge-bell';
        if (str_contains($n, 'peta') || str_contains($n, 'wilayah')) return 'fa-map-marked-alt';
        if (str_contains($n, 'apbdes') || str_contains($n, 'keuangan') || str_contains($n, 'transparansi')) return 'fa-file-invoice-dollar';
        if (str_contains($n, 'berita') || str_contains($n, 'publikasi') || str_contains($n, 'artikel') || str_contains($n, 'regulasi')) return 'fa-newspaper';
        if (str_contains($n, 'galeri') || str_contains($n, 'foto')) return 'fa-images';
        return 'fa-compass';
    };

    $mobCurrentPath = trim(preg_replace('#^index\.php/?#', '', trim(request()->path(), '/')), '/');
    $isMobUrlActive = static function (?string $url) use ($mobCurrentPath): bool {
        $raw = trim((string) $url);
        if ($raw === '' || $raw === '#' || $raw === '#!') {
            return false;
        }
        $parsedPath = parse_url($raw, PHP_URL_PATH);
        $targetPath = trim(preg_replace('#^index\.php/?#', '', trim((string) $parsedPath, '/')), '/');
        if ($targetPath === '') {
            return $mobCurrentPath === '';
        }

        return $mobCurrentPath === $targetPath || str_starts_with($mobCurrentPath, $targetPath . '/');
    };
@endphp

<!-- Backdrop Overlay (Self-Contained CSS) -->
<div id="govMobileOverlay" class="babang-mobile-overlay" aria-hidden="true"></div>

<!-- Slide-out Drawer Menu (Desa Babang Coastal Ocean — Smooth Accordions v3.4.0) -->
<aside id="govMobileDrawer" class="babang-mobile-drawer notranslate" translate="no" aria-label="Menu Navigasi Mobile">
    <!-- Header Drawer -->
    <div class="babang-drawer-head">
        <div class="babang-drawer-brand">
            <img src="{{ gambar_desa($desa['logo']) }}" alt="Logo" class="babang-drawer-logo">
            <div>
                <span class="babang-brand-badge">PEMERINTAH DESA</span>
                <div class="babang-drawer-title">DESA {{ strtoupper($desa['nama_desa'] ?? 'BABANG') }}</div>
            </div>
        </div>
        <button id="govMobileCloseBtn" type="button" class="babang-drawer-close" aria-label="Tutup Menu">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Language & Search -->
    <div class="babang-drawer-tools">
        <div class="babang-drawer-lang-row">
            <span class="babang-drawer-lang-label">Bahasa / Language</span>
            <div class="babang-lang-pill">
                <button type="button" class="babang-lang-btn active" data-babang-lang="id">
                    <span class="babang-flag-id"></span> ID
                </button>
                <button type="button" class="babang-lang-btn" data-babang-lang="en">EN</button>
            </div>
        </div>
        <form action="{{ site_url('/') }}" method="get" role="search" class="babang-drawer-search">
            <input type="text" name="cari" value="{{ trim((string) request('cari', '')) }}" placeholder="Cari berita, layanan..." aria-label="Cari berita atau layanan">
            <button type="submit" class="babang-drawer-search-btn" aria-label="Cari">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>

    <!-- Quick Action Links -->
    <div class="babang-drawer-actions">
        <a href="{{ site_url('layanan-mandiri') }}" class="babang-drawer-btn-gold" data-nav-link>
            <i class="fas fa-id-card"></i> Mandiri NIK
        </a>
        <a href="{{ site_url('pengaduan') }}" class="babang-drawer-btn-teal" data-nav-link>
            <i class="fas fa-comment-dots"></i> Pengaduan
        </a>
    </div>

    <!-- Navigation Tree (Smooth Collapsible Accordions) -->
    <nav class="babang-drawer-nav" aria-label="Daftar Menu Mobile">
        <a href="{{ site_url('/') }}"
           class="babang-drawer-home {{ $mobCurrentPath === '' ? 'is-active' : '' }}"
           @if ($mobCurrentPath === '') aria-current="page" @endif
           data-nav-link>
            <i class="fas fa-home"></i> Beranda Utama
        </a>

        @if (menu_tema())
            @foreach (menu_tema() as $menuIdx => $menu)
                @php
                    $children = $menu['childrens'] ?? [];
                    $has_dropdown = count($children) > 0;
                    $mobIcon = $resolveMobIcon((string) ($menu['nama'] ?? ''));
                    $groupIsActive = ! $has_dropdown && $isMobUrlActive($menu['link_url'] ?? '');

                    if ($has_dropdown) {
                        foreach ($children as $chCheck) {
                            if ($isMobUrlActive($chCheck['link_url'] ?? '')) {
                                $groupIsActive = true;
                                break;
                            }
                            foreach (($chCheck['childrens'] ?? []) as $gcCheck) {
                                if ($isMobUrlActive($gcCheck['link_url'] ?? '')) {
                                    $groupIsActive = true;
                                    break 2;
                                }
                            }
                        }
                    }
                @endphp

                @if ($has_dropdown)
                    <div class="babang-drawer-accordion {{ $groupIsActive ? 'is-open' : '' }}"
                         data-drawer-accordion
                         style="--drawer-idx: {{ $menuIdx }};">
                        <button type="button"
                                class="babang-drawer-acc-btn {{ $groupIsActive ? 'is-active' : '' }}"
                                aria-expanded="{{ $groupIsActive ? 'true' : 'false' }}"
                                aria-controls="babangMobAcc-{{ $menuIdx }}"
                                data-drawer-acc-btn>
                            <span class="babang-drawer-acc-label">
                                <i class="fas {{ $mobIcon }}"></i>
                                <span>{!! $menu['nama'] !!}</span>
                            </span>
                            <span class="babang-drawer-acc-meta">
                                <span class="babang-drawer-acc-count">{{ count($children) }}</span>
                                <i class="fas fa-chevron-down babang-drawer-acc-chevron" aria-hidden="true"></i>
                            </span>
                        </button>

                        <div id="babangMobAcc-{{ $menuIdx }}" class="babang-drawer-acc-panel">
                            <div class="babang-drawer-acc-inner">
                                @foreach ($children as $child)
                                    @php
                                        $childActive = $isMobUrlActive($child['link_url'] ?? '');
                                        $grandchildren = $child['childrens'] ?? [];
                                    @endphp
                                    @if (count($grandchildren) > 0)
                                        <div class="babang-drawer-subhead">{!! $child['nama'] !!}</div>
                                        @foreach ($grandchildren as $gc)
                                            @php $gcActive = $isMobUrlActive($gc['link_url'] ?? ''); @endphp
                                            <a href="{{ $gc['link_url'] }}"
                                               class="babang-drawer-link babang-drawer-sublink babang-drawer-grandlink {{ $gcActive ? 'is-active' : '' }}"
                                               @if ($gcActive) aria-current="page" @endif
                                               data-nav-link>
                                                <i class="fas fa-angle-right"></i>
                                                <span>{!! $gc['nama'] !!}</span>
                                            </a>
                                        @endforeach
                                    @else
                                        <a href="{{ $child['link_url'] }}"
                                           class="babang-drawer-link babang-drawer-sublink {{ $childActive ? 'is-active' : '' }}"
                                           @if ($childActive) aria-current="page" @endif
                                           data-nav-link>
                                            <i class="fas fa-angle-right"></i>
                                            <span>{!! $child['nama'] !!}</span>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ $menu['link_url'] }}"
                       class="babang-drawer-link babang-drawer-top-link {{ $groupIsActive ? 'is-active' : '' }}"
                       style="--drawer-idx: {{ $menuIdx }};"
                       @if ($groupIsActive) aria-current="page" @endif
                       data-nav-link>
                        <i class="fas {{ $mobIcon }}" style="color: #f5b82e;"></i>
                        <span>{!! $menu['nama'] !!}</span>
                    </a>
                @endif
            @endforeach
        @else
            <a href="#potensi-unggulan" class="babang-drawer-link"><i class="fas fa-water" style="color: #f5b82e;"></i> Potensi Desa</a>
            <a href="{{ site_url('lapak') }}" class="babang-drawer-link" data-nav-link><i class="fas fa-store" style="color: #f5b82e;"></i> Lapak UMKM</a>
            <a href="{{ site_url('pemerintah') }}" class="babang-drawer-link" data-nav-link><i class="fas fa-shield-alt" style="color: #f5b82e;"></i> Pemerintahan</a>
            <a href="{{ site_url('peta') }}" class="babang-drawer-link" data-nav-link><i class="fas fa-map-marked-alt" style="color: #f5b82e;"></i> Peta Wilayah</a>
            <a href="{{ site_url('arsip') }}" class="babang-drawer-link" data-nav-link><i class="fas fa-newspaper" style="color: #f5b82e;"></i> Arsip &amp; Berita</a>
        @endif
    </nav>

    <!-- Footer Drawer -->
    <div class="babang-drawer-foot">
        <a href="{{ site_url('siteman') }}" class="babang-drawer-admin-btn" data-nav-link>
            <i class="fas fa-user-lock" style="margin-right: 6px;"></i> Masuk Panel Admin Desa
        </a>
        <div class="babang-drawer-loc">
            Kec. {{ ucwords($desa['nama_kecamatan'] ?? 'Bulagi Selatan') }}, {{ ucwords($desa['nama_kabupaten'] ?? 'Banggai Kepulauan') }}
        </div>
    </div>
</aside>
