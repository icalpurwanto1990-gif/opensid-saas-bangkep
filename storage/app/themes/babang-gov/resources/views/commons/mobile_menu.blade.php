<!-- Backdrop Overlay (Self-Contained CSS) -->
<div id="govMobileOverlay" class="babang-mobile-overlay"></div>

<!-- Slide-out Drawer Menu (Desa Babang Coastal Ocean) -->
<div id="govMobileDrawer" class="babang-mobile-drawer notranslate" translate="no">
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
        <a href="{{ site_url('layanan-mandiri') }}" class="babang-drawer-btn-gold">
            <i class="fas fa-id-card"></i> Mandiri NIK
        </a>
        <a href="{{ site_url('pengaduan') }}" class="babang-drawer-btn-teal">
            <i class="fas fa-comment-dots"></i> Pengaduan
        </a>
    </div>

    <!-- Navigation Tree -->
    <div class="babang-drawer-nav">
        <a href="{{ site_url('/') }}" class="babang-drawer-home">
            <i class="fas fa-home"></i> Beranda Utama
        </a>

        @if (menu_tema())
            @foreach (menu_tema() as $menu)
                @php $has_dropdown = count($menu['childrens'] ?? []) > 0; @endphp
                @if ($has_dropdown)
                    <div class="babang-drawer-group-title">{!! $menu['nama'] !!}</div>
                    @foreach ($menu['childrens'] as $child)
                        <a href="{{ $child['link_url'] }}" class="babang-drawer-link babang-drawer-sublink">
                            <i class="fas fa-angle-right" style="font-size: 10px; color: #f5b82e;"></i>
                            <span>{!! $child['nama'] !!}</span>
                        </a>
                    @endforeach
                @else
                    <a href="{{ $menu['link_url'] }}" class="babang-drawer-link">
                        <i class="fas fa-circle" style="font-size: 6px; color: #f5b82e;"></i>
                        <span>{!! $menu['nama'] !!}</span>
                    </a>
                @endif
            @endforeach
        @else
            <a href="#potensi-unggulan" class="babang-drawer-link"><i class="fas fa-water" style="color: #f5b82e;"></i> Potensi Desa</a>
            <a href="{{ site_url('lapak') }}" class="babang-drawer-link"><i class="fas fa-store" style="color: #f5b82e;"></i> Lapak UMKM</a>
            <a href="{{ site_url('pemerintah') }}" class="babang-drawer-link"><i class="fas fa-shield-alt" style="color: #f5b82e;"></i> Pemerintahan</a>
            <a href="{{ site_url('peta') }}" class="babang-drawer-link"><i class="fas fa-map-marked-alt" style="color: #f5b82e;"></i> Peta Wilayah</a>
            <a href="{{ site_url('arsip') }}" class="babang-drawer-link"><i class="fas fa-newspaper" style="color: #f5b82e;"></i> Arsip &amp; Berita</a>
        @endif
    </div>

    <!-- Footer Drawer -->
    <div class="babang-drawer-foot">
        <a href="{{ site_url('siteman') }}" class="babang-drawer-admin-btn">
            <i class="fas fa-user-lock" style="margin-right: 6px;"></i> Masuk Panel Admin Desa
        </a>
        <div class="babang-drawer-loc">
            Kec. {{ ucwords($desa['nama_kecamatan'] ?? 'Bulagi Selatan') }}, {{ ucwords($desa['nama_kabupaten'] ?? 'Banggai Kepulauan') }}
        </div>
    </div>
</div>
