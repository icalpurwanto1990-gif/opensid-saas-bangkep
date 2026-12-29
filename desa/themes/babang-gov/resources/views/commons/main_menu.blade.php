@php
    $resolveMenuIcon = static function (string $name): string {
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

    $currentNormPath = trim(preg_replace('#^index\.php/?#', '', trim(request()->path(), '/')), '/');
    $isMenuUrlActive = static function (?string $url) use ($currentNormPath): bool {
        $raw = trim((string) $url);
        if ($raw === '' || $raw === '#' || $raw === '#!') {
            return false;
        }
        $parsedPath = parse_url($raw, PHP_URL_PATH);
        $targetPath = trim(preg_replace('#^index\.php/?#', '', trim((string) $parsedPath, '/')), '/');
        if ($targetPath === '') {
            return $currentNormPath === '';
        }

        return $currentNormPath === $targetPath || str_starts_with($currentNormPath, $targetPath . '/');
    };
@endphp

<!-- Desktop Navigation (Hybrid Click + Hover Intent, WAI-ARIA, Staggered Smooth Reveal v3.4.0) -->
<nav class="babang-desktop-nav" role="navigation" aria-label="Navigasi Utama">
    <a href="{{ site_url('/') }}"
       class="babang-nav-item {{ $currentNormPath === '' ? 'active' : '' }}"
       @if ($currentNormPath === '') aria-current="page" @endif
       title="Beranda Utama"
       data-nav-link>
        <i class="fas fa-home"></i>
        <span>Beranda</span>
    </a>

    @if (menu_tema())
        @foreach (menu_tema() as $menuIdx => $menu)
            @php
                $children = $menu['childrens'] ?? [];
                $has_dropdown = count($children) > 0;
                $menuIcon = $resolveMenuIcon((string) ($menu['nama'] ?? ''));
                $groupActive = ! $has_dropdown && $isMenuUrlActive($menu['link_url'] ?? '');

                if ($has_dropdown) {
                    foreach ($children as $chCheck) {
                        if ($isMenuUrlActive($chCheck['link_url'] ?? '')) {
                            $groupActive = true;
                            break;
                        }
                        foreach (($chCheck['childrens'] ?? []) as $gcCheck) {
                            if ($isMenuUrlActive($gcCheck['link_url'] ?? '')) {
                                $groupActive = true;
                                break 2;
                            }
                        }
                    }
                }
            @endphp
            <div class="babang-nav-group" data-nav-group>
                @if ($has_dropdown)
                    <button type="button"
                            class="babang-nav-item babang-nav-trigger {{ $groupActive ? 'active' : '' }}"
                            aria-haspopup="true"
                            aria-expanded="false"
                            aria-controls="babangDrop-{{ $menuIdx }}"
                            data-nav-trigger>
                        <i class="fas {{ $menuIcon }}"></i>
                        <span>{!! $menu['nama'] !!}</span>
                        <i class="fas fa-chevron-down babang-nav-chevron" aria-hidden="true"></i>
                    </button>

                    <div id="babangDrop-{{ $menuIdx }}" class="babang-dropdown" role="menu">
                        <div class="babang-dropdown-card">
                            @foreach ($children as $childIdx => $child)
                                @php
                                    $grandchildren = $child['childrens'] ?? [];
                                    $child_has_dropdown = count($grandchildren) > 0;
                                    $childActive = $isMenuUrlActive($child['link_url'] ?? '');
                                    if (! $childActive && $child_has_dropdown) {
                                        foreach ($grandchildren as $gc) {
                                            if ($isMenuUrlActive($gc['link_url'] ?? '')) {
                                                $childActive = true;
                                                break;
                                            }
                                        }
                                    }
                                @endphp
                                <div class="babang-sub-group" data-sub-group style="--nav-idx: {{ $childIdx }};">
                                    @if ($child_has_dropdown)
                                        <button type="button"
                                                class="babang-dropdown-link babang-sub-trigger {{ $childActive ? 'is-active' : '' }}"
                                                role="menuitem"
                                                aria-haspopup="true"
                                                aria-expanded="false"
                                                data-sub-trigger>
                                            <span>{!! $child['nama'] !!}</span>
                                            <i class="fas fa-chevron-right babang-sub-chevron" aria-hidden="true"></i>
                                        </button>

                                        <div class="babang-sub-dropdown" role="menu">
                                            <div class="babang-dropdown-card">
                                                @foreach ($grandchildren as $gcIdx => $grandchild)
                                                    @php $gcActive = $isMenuUrlActive($grandchild['link_url'] ?? ''); @endphp
                                                    <a href="{{ $grandchild['link_url'] }}"
                                                       class="babang-dropdown-link {{ $gcActive ? 'is-active' : '' }}"
                                                       role="menuitem"
                                                       style="--nav-idx: {{ $gcIdx }};"
                                                       @if ($gcActive) aria-current="page" @endif
                                                       data-nav-link>
                                                        <span>{!! $grandchild['nama'] !!}</span>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <a href="{{ $child['link_url'] }}"
                                           class="babang-dropdown-link {{ $childActive ? 'is-active' : '' }}"
                                           role="menuitem"
                                           @if ($childActive) aria-current="page" @endif
                                           data-nav-link>
                                            <span>{!! $child['nama'] !!}</span>
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $menu['link_url'] }}"
                       class="babang-nav-item {{ $groupActive ? 'active' : '' }}"
                       @if ($groupActive) aria-current="page" @endif
                       data-nav-link>
                        <i class="fas {{ $menuIcon }}"></i>
                        <span>{!! $menu['nama'] !!}</span>
                    </a>
                @endif
            </div>
        @endforeach
    @else
        <a href="#potensi-unggulan" class="babang-nav-item"><i class="fas fa-water"></i><span>Potensi</span></a>
        <a href="{{ site_url('layanan-mandiri') }}" class="babang-nav-item" data-nav-link><i class="fas fa-concierge-bell"></i><span>Layanan</span></a>
        <a href="{{ site_url('lapak') }}" class="babang-nav-item" data-nav-link><i class="fas fa-store"></i><span>Lapak UMKM</span></a>
        <a href="{{ site_url('pemerintah') }}" class="babang-nav-item" data-nav-link><i class="fas fa-shield-alt"></i><span>Pemerintahan</span></a>
        <a href="{{ site_url('peta') }}" class="babang-nav-item" data-nav-link><i class="fas fa-map-marked-alt"></i><span>Peta Desa</span></a>
        <a href="{{ site_url('arsip') }}" class="babang-nav-item" data-nav-link><i class="fas fa-newspaper"></i><span>Publikasi</span></a>
    @endif
</nav>

<!-- Mobile Toggle Button (Explicit Gold Pill) -->
<div class="babang-mobile-menu-wrap">
    <button id="govMobileMenuBtn"
            type="button"
            class="babang-mobile-menu-btn"
            aria-label="Buka Menu Navigasi"
            aria-expanded="false"
            aria-controls="govMobileDrawer">
        <i class="fas fa-bars"></i>
        <span>Menu</span>
    </button>
</div>
