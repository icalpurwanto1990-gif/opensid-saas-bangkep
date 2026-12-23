@php
    $resolveMenuIcon = static function (string $name): string {
        $n = strtolower(strip_tags($name));
        if (str_contains($n, 'profil') || str_contains($n, 'tentang')) return 'fa-landmark';
        if (str_contains($n, 'pemerintah') || str_contains($n, 'aparatur') || str_contains($n, 'struktur')) return 'fa-shield-alt';
        if (str_contains($n, 'data') || str_contains($n, 'statistik')) return 'fa-chart-bar';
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

<!-- Desktop Navigation -->
<nav class="hidden lg:flex items-center gap-1" role="navigation">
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
            <div class="relative group">
                <a href="{{ $has_dropdown ? '#!' : $menu['link_url'] }}"
                   class="babang-nav-item cursor-pointer">
                    <i class="fas {{ $menuIcon }}"></i>
                    <span>{!! $menu['nama'] !!}</span>
                    @if ($has_dropdown)
                        <i class="fas fa-chevron-down !text-[9px] !text-sky-200 ml-0.5 transition-transform duration-200 group-hover:rotate-180"></i>
                    @endif
                </a>

                @if ($has_dropdown)
                    <div class="absolute right-0 lg:left-0 top-full pt-2 hidden group-hover:block z-50 min-w-[235px]">
                        <div class="bg-[#062f3f]/95 backdrop-blur-xl border border-sky-300/20 rounded-[18px] shadow-2xl py-2 overflow-hidden">
                            @foreach ($menu['childrens'] as $child)
                                @php $child_has_dropdown = count($child['childrens'] ?? []) > 0; @endphp
                                <div class="relative group/sub">
                                    <a href="{{ $child_has_dropdown ? '#!' : $child['link_url'] }}"
                                       class="flex items-center justify-between px-4 py-2.5 text-xs font-bold text-sky-50 hover:text-[#f5b82e] hover:bg-white/10 transition-colors">
                                        <span>{!! $child['nama'] !!}</span>
                                        @if ($child_has_dropdown)
                                            <i class="fas fa-chevron-right text-[9px] text-sky-300"></i>
                                        @endif
                                    </a>

                                    @if ($child_has_dropdown)
                                        <div class="absolute left-full top-0 pl-1 hidden group-hover/sub:block z-50 min-w-[215px]">
                                            <div class="bg-[#062f3f]/95 backdrop-blur-xl border border-sky-300/20 rounded-[18px] shadow-2xl py-2 overflow-hidden">
                                                @foreach ($child['childrens'] as $grandchild)
                                                    <a href="{{ $grandchild['link_url'] }}"
                                                       class="block px-4 py-2 text-xs font-semibold text-sky-50 hover:text-[#f5b82e] hover:bg-white/10 transition-colors">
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

<!-- Mobile Toggle Button -->
<div class="lg:hidden flex items-center gap-2 shrink-0">
    <button id="govMobileMenuBtn" type="button"
            class="inline-flex items-center gap-1.5 sm:gap-2 bg-[#f5b82e] hover:bg-[#eab308] text-[#062f3f] px-3.5 sm:px-4 py-2 min-h-[38px] rounded-full text-xs font-extrabold shadow-md transition">
        <i class="fas fa-bars"></i>
        <span>Menu</span>
    </button>
</div>
