@php
    $cariQuery = trim((string) ($cari ?? request('cari', '')));
    $isHome = $cariQuery === '' && request()->segment(2) != 'kategori' && (request()->segment(2) !== 'index' && request()->segment(1) !== 'index');
    $title = !empty($judul_kategori) ? $judul_kategori : 'Berita & Kabar Desa Babang';
    if (is_array($title)) {
        $title = $title['kategori'] ?? 'Berita & Kabar Desa';
    }
    $totalFound = (isset($links) && is_object($links) && method_exists($links, 'total'))
        ? (int) $links->total()
        : (is_countable($artikel ?? []) ? count($artikel) : 0);
@endphp

{{-- Beranda = landing page satu kolom (tanpa sidebar). Pencarian & kategori tetap memakai sidebar. --}}
@extends($isHome ? 'theme::layouts.landing' : 'theme::layouts.right-sidebar')

@if ($isHome)
    @section('top_showcase')
        @include('theme::partials.hero')
        @include('theme::partials.stats')
        @include('theme::partials.potensi')
        @include('theme::partials.layanan')
    @endsection
@endif

@section('content')
    @if ($isHome)
        @include('theme::partials.berita_landing')
    @else
        <div id="berita" class="babang-head-row" style="margin-bottom: 18px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
            <div>
                <div class="babang-section-badge">
                    <i class="fas fa-newspaper babang-accent-gold"></i>
                    <span>{{ $cariQuery !== '' ? 'Pencarian Berita' : 'Warta & Kabar Desa' }}</span>
                </div>
                <h2 class="babang-section-title" style="margin-bottom: 0;">
                    {{ $cariQuery !== '' ? 'Hasil Pencarian Berita' : $title }}
                </h2>
            </div>
            <a href="{{ site_url('arsip') }}" style="font-size: 0.78rem; font-weight: 800; color: #0e7490; display: inline-flex; align-items: center; gap: 6px; flex-shrink: 0;">
                Arsip Lengkap <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
            </a>
        </div>

        <!-- Inline Search Bar langsung di atas daftar berita (mudah diakses di HP tanpa scroll ke sidebar) -->
        <div class="babang-inline-search-wrap">
            <form action="{{ site_url('/') }}" method="get" role="search" class="babang-search-form">
                <div class="babang-search-input-wrap">
                    <i class="fas fa-search babang-search-icon-left" aria-hidden="true"></i>
                    <input type="text"
                           name="cari"
                           value="{{ $cariQuery }}"
                           class="babang-search-input"
                           placeholder="Ketik judul atau topik berita Desa Babang..."
                           aria-label="Cari berita Desa Babang">
                    @if ($cariQuery !== '')
                        <a href="{{ site_url('/') }}#berita" class="babang-search-clear" title="Hapus kata kunci" aria-label="Hapus kata kunci">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </div>
                <button type="submit" class="babang-search-submit">
                    <i class="fas fa-search" style="font-size: 11px;"></i>
                    <span>Cari</span>
                </button>
            </form>
        </div>

        @if ($cariQuery !== '')
            <div class="babang-search-banner">
                <div class="babang-search-banner-info">
                    Menampilkan <strong>{{ number_format($totalFound, 0, ',', '.') }}</strong> berita untuk kata kunci
                    <span class="babang-search-keyword">{{ $cariQuery }}</span>
                </div>
                <a href="{{ site_url('/') }}#berita" class="babang-search-reset-btn">
                    <i class="fas fa-undo-alt"></i>
                    <span>Reset Pencarian</span>
                </a>
            </div>
        @endif

        @if ($artikel->count() > 0)
            <div class="space-y-4">
                @foreach ($artikel as $post)
                    @include('theme::partials.artikel.list', ['post' => $post])
                @endforeach
            </div>

            <div class="pt-6">
                @include('theme::commons.paging', ['paging_page' => $paging_page])
            </div>
        @else
            @include('theme::partials.artikel.empty', ['title' => $title, 'cariQuery' => $cariQuery])
        @endif
    @endif
@endsection

@if ($isHome)
    @section('bottom_showcase')
        @include('theme::partials.apbdes_section')
        @include('theme::partials.pamong_section')
    @endsection
@endif
