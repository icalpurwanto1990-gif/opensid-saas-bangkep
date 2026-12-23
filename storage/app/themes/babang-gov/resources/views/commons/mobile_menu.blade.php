<!-- Backdrop Overlay -->
<div id="govMobileOverlay" class="fixed inset-0 bg-[#041d28]/75 backdrop-blur-sm z-[70] hidden transition-opacity"></div>

<!-- Slide-out Drawer Menu (Desa Babang Coastal Ocean) -->
<div id="govMobileDrawer" class="fixed inset-y-0 left-0 w-80 max-w-[86vw] bg-[#062f3f] text-white z-[80] transform -translate-x-full transition-transform duration-300 ease-in-out flex flex-col shadow-2xl font-['Plus_Jakarta_Sans',sans-serif] notranslate" translate="no">
    <!-- Header Drawer -->
    <div class="p-5 bg-[#041d28] border-b border-sky-300/15 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ gambar_desa($desa['logo']) }}" alt="Logo" class="w-10 h-10 object-contain">
            <div>
                <span class="babang-brand-badge">PEMERINTAH DESA</span>
                <div class="text-base font-extrabold text-white mt-0.5">DESA {{ strtoupper($desa['nama_desa'] ?? 'BABANG') }}</div>
            </div>
        </div>
        <button id="govMobileCloseBtn" type="button" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-sky-100 hover:bg-[#f5b82e] hover:text-[#062f3f] transition">
            <i class="fas fa-times text-sm"></i>
        </button>
    </div>

    <!-- Language & Search -->
    <div class="p-4 border-b border-sky-300/15 space-y-3 bg-[#07394d]/60">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-sky-200">Bahasa / Language</span>
            <div class="babang-lang-pill">
                <button type="button" class="babang-lang-btn active" data-babang-lang="id">ID</button>
                <button type="button" class="babang-lang-btn" data-babang-lang="en">EN</button>
            </div>
        </div>
        <form action="{{ site_url('/') }}" method="get" class="relative">
            <input type="text" name="cari" placeholder="Cari berita, layanan..."
                   class="w-full bg-white/10 text-white placeholder-sky-200/70 text-xs rounded-full pl-9 pr-4 py-2.5 border border-sky-300/25 focus:outline-none focus:border-[#f5b82e]">
            <i class="fas fa-search absolute left-3.5 top-3 text-[#f5b82e] text-xs"></i>
        </form>
    </div>

    <!-- Quick Action Links -->
    <div class="p-4 grid grid-cols-2 gap-2 border-b border-sky-300/15">
        <a href="{{ site_url('layanan-mandiri') }}" class="p-2.5 rounded-full bg-[#f5b82e] text-[#062f3f] text-xs font-extrabold text-center hover:bg-[#eab308] transition">
            <i class="fas fa-id-card mr-1"></i> Mandiri NIK
        </a>
        <a href="{{ site_url('pengaduan') }}" class="p-2.5 rounded-full bg-[#0e7490] text-white text-xs font-bold text-center hover:bg-[#14b8a6] transition border border-sky-300/30">
            <i class="fas fa-comment-dots mr-1"></i> Pengaduan
        </a>
    </div>

    <!-- Navigation Tree -->
    <div class="flex-1 overflow-y-auto p-4 space-y-1">
        <a href="{{ site_url('/') }}" class="block px-4 py-2.5 rounded-xl text-sm font-bold bg-[#f5b82e]/15 text-[#f5b82e] border border-[#f5b82e]/30">
            <i class="fas fa-home mr-2.5"></i> Beranda Utama
        </a>

        @if (menu_tema())
            @foreach (menu_tema() as $menu)
                @php $has_dropdown = count($menu['childrens'] ?? []) > 0; @endphp
                <div class="space-y-1">
                    @if ($has_dropdown)
                        <div class="px-3 pt-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-sky-300/80 border-t border-sky-300/10">
                            {!! $menu['nama'] !!}
                        </div>
                        @foreach ($menu['childrens'] as $child)
                            <a href="{{ $child['link_url'] }}" class="block px-5 py-2 rounded-lg text-xs font-semibold text-sky-100 hover:text-[#f5b82e] hover:bg-white/10">
                                <i class="fas fa-angle-right text-[10px] text-[#f5b82e] mr-2"></i> {!! $child['nama'] !!}
                            </a>
                        @endforeach
                    @else
                        <a href="{{ $menu['link_url'] }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-sky-50 hover:bg-white/10 hover:text-[#f5b82e]">
                            <i class="fas fa-circle text-[6px] text-[#f5b82e] mr-2.5"></i> {!! $menu['nama'] !!}
                        </a>
                    @endif
                </div>
            @endforeach
        @endif
    </div>

    <!-- Footer Drawer -->
    <div class="p-4 border-t border-sky-300/15 bg-[#041d28] text-center space-y-2">
        <a href="{{ site_url('siteman') }}" class="block w-full py-2 rounded-full bg-white/10 hover:bg-[#f5b82e] hover:text-[#062f3f] text-xs font-bold text-sky-100 transition">
            <i class="fas fa-user-lock mr-1.5"></i> Masuk Panel Admin Desa
        </a>
        <div class="text-[11px] text-sky-200/70 font-medium">
            Kec. {{ ucwords($desa['nama_kecamatan'] ?? 'Bulagi Selatan') }}, {{ ucwords($desa['nama_kabupaten'] ?? 'Banggai Kepulauan') }}
        </div>
    </div>
</div>
