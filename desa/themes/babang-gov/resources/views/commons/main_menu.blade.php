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
@endphp

<!-- Desktop Navigation (100% Self-Contained CSS) -->
<nav class="babang-desktop-nav" role="navigation">
    <a href="{{ site_url('/') }}" class="babang-nav-item {{ request()->is('/') ? 'active' : '' }}" title="Beranda Utama">
        <i class="fas fa-home"></i>
        <span>Beranda</span>
    </a>

    @if (menu_tema())
        @foreach (menu_tema() as $menu)
            @php
                $has_dropdown = count($menu['childrens'] ?? []) > 0;
                $menuIcon = $resolveMenuIcon((string) ($menu['nama'] ?? ''));
            @endphp
            <div class="babang-nav-group">
                <a href="{{ $has_dropdown ? '#!' : $menu['link_url'] }}" class="babang-nav-item">
                    <i class="fas {{ $menuIcon }}"></i>
                    <span>{!! $menu['nama'] !!}</span>
                    @if ($has_dropdown)
                        <i class="fas fa-chevron-down babang-nav-chevron"></i>
                    @endif
                </a>

                @if ($has_dropdown)
                    <div class="babang-dropdown">
                        <div class="babang-dropdown-card">
                            @foreach ($menu['childrens'] as $child)
                                @php $child_has_dropdown = count($child['childrens'] ?? []) > 0; @endphp
                                <div class="babang-sub-group">
                                    <a href="{{ $child_has_dropdown ? '#!' : $child['link_url'] }}" class="babang-dropdown-link">
                                        <span>{!! $child['nama'] !!}</span>
                                        @if ($child_has_dropdown)
                                            <i class="fas fa-chevron-right" style="font-size: 9px; color: #7dd3fc;"></i>
                                        @endif
                                    </a>

                                    @if ($child_has_dropdown)
                                        <div class="babang-sub-dropdown">
                                            <div class="babang-dropdown-card">
                                                @foreach ($child['childrens'] as $grandchild)
                                                    <a href="{{ $grandchild['link_url'] }}" class="babang-dropdown-link">
                                                        {!! $grandchild['nama'] !!}
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    @else
        <a href="#potensi-unggulan" class="babang-nav-item"><i class="fas fa-water"></i><span>Potensi</span></a>
        <a href="{{ site_url('layanan-mandiri') }}" class="babang-nav-item"><i class="fas fa-concierge-bell"></i><span>Layanan</span></a>
        <a href="{{ site_url('lapak') }}" class="babang-nav-item"><i class="fas fa-store"></i><span>Lapak UMKM</span></a>
        <a href="{{ site_url('pemerintah') }}" class="babang-nav-item"><i class="fas fa-shield-alt"></i><span>Pemerintahan</span></a>
        <a href="{{ site_url('peta') }}" class="babang-nav-item"><i class="fas fa-map-marked-alt"></i><span>Peta Desa</span></a>
        <a href="{{ site_url('arsip') }}" class="babang-nav-item"><i class="fas fa-newspaper"></i><span>Publikasi</span></a>
    @endif
</nav>

<!-- Mobile Toggle Button (Explicit Gold Pill) -->
<div class="babang-mobile-menu-wrap">
    <button id="govMobileMenuBtn" type="button" class="babang-mobile-menu-btn" aria-label="Buka Menu Navigasi">
        <i class="fas fa-bars"></i>
        <span>Menu</span>
    </button>
</div>
