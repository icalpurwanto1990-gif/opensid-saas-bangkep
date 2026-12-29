@extends('theme::layouts.full-content')

@php
    $namaDesa = ucwords($desa['nama_desa'] ?? 'Babang');
    $namaKec  = ucwords($desa['nama_kecamatan'] ?? 'Bulagi Selatan');
    $baseUrlPortal = site_url($baseRoute ?? 'arsip');

    $hasActiveFilter = ($cari !== '' || $kategoriSlug !== '' || $tahun > 0 || $urut !== 'terbaru');
    $totalFound = isset($artikelList) ? (int) $artikelList->total() : 0;

    $cleanExcerpt = static function (?string $html, int $limit): string {
        $plain = strip_tags(html_entity_decode((string) $html, ENT_QUOTES, 'UTF-8'));
        $plain = preg_replace('/\s+/u', ' ', trim($plain)) ?? '';

        return potong_teks($plain, $limit);
    };

    $buildFilterUrl = static function (array $override = []) use ($baseUrlPortal, $cari, $kategoriSlug, $tahun, $urut): string {
        $params = [
            'cari'     => $cari,
            'kategori' => $kategoriSlug,
            'tahun'    => $tahun > 0 ? $tahun : '',
            'urut'     => $urut !== 'terbaru' ? $urut : '',
        ];
        foreach ($override as $k => $v) {
            $params[$k] = $v;
        }
        $filtered = array_filter($params, static fn ($v) => $v !== '' && $v !== null && $v !== 0);

        return $filtered !== [] ? $baseUrlPortal . '?' . http_build_query($filtered) : $baseUrlPortal;
    };

    $readingMinutes = static function (?string $html): int {
        $words = str_word_count(trim(strip_tags((string) $html)));

        return max(1, (int) ceil($words / 200));
    };

    $resolveArticleMedia = static function ($item) use ($desa): array {
        $rawImg = trim((string) ($item->gambar ?? ''));
        $hasPhoto = $rawImg !== '' && (is_file(FCPATH . LOKASI_FOTO_ARTIKEL . 'sedang_' . $rawImg) || is_file(FCPATH . LOKASI_FOTO_ARTIKEL . $rawImg));

        return [
            'has_photo' => $hasPhoto,
            'src'       => $hasPhoto ? AmbilFotoArtikel($rawImg, 'sedang') : gambar_desa($desa['logo'] ?? ''),
        ];
    };
@endphp

@section('content')
<div class="babang-portal-page">
    <!-- 1. COASTAL EDITORIAL HERO BANNER -->
    <section class="babang-portal-hero">
        <div class="babang-portal-hero-glow" aria-hidden="true"></div>
        <div class="babang-portal-hero-inner">
            <nav class="babang-portal-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ site_url('/') }}"><i class="fas fa-home"></i> Beranda</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <span aria-current="page">Portal Berita</span>
            </nav>

            <div class="babang-portal-hero-grid">
                <div>
                    <div class="babang-portal-badge">
                        <i class="fas fa-newspaper"></i>
                        <span>WARTA &amp; KABAR DESA</span>
                    </div>
                    <h1 class="babang-portal-title">
                        Portal Berita <span>Desa {{ $namaDesa }}</span>
                    </h1>
                    <p class="babang-portal-subtitle">
                        Informasi resmi pemerintahan, liputan kegiatan masyarakat, transparansi pembangunan, dan pengumuman terkini dari Pemerintah Desa {{ $namaDesa }}, Kecamatan {{ $namaKec }}.
                    </p>
                </div>

                <div class="babang-portal-stats">
                    <div class="babang-portal-stat-pill">
                        <span class="babang-portal-stat-icon"><i class="fas fa-file-alt"></i></span>
                        <div>
                            <strong>{{ number_format($totalSemuaArtikel, 0, ',', '.') }}</strong>
                            <span>Total Berita</span>
                        </div>
                    </div>
                    <div class="babang-portal-stat-pill">
                        <span class="babang-portal-stat-icon"><i class="fas fa-folder-open"></i></span>
                        <div>
                            <strong>{{ number_format($kategoriList->count(), 0, ',', '.') }}</strong>
                            <span>Kategori</span>
                        </div>
                    </div>
                    <div class="babang-portal-stat-pill">
                        <span class="babang-portal-stat-icon"><i class="fas fa-eye"></i></span>
                        <div>
                            <strong>{{ number_format($totalPembaca, 0, ',', '.') }}</strong>
                            <span>Total Pembaca</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. FLOATING SEARCH, CATEGORY PILLS & SORT TOOLBAR -->
    <section class="babang-portal-toolbar" aria-label="Pencarian dan Filter Berita">
        <form action="{{ $baseUrlPortal }}" method="get" class="babang-portal-search-row" id="babangPortalFilterForm">
            @if ($kategoriSlug !== '')
                <input type="hidden" name="kategori" value="{{ $kategoriSlug }}">
            @endif

            <div class="babang-portal-search-box">
                <i class="fas fa-search babang-portal-search-ic" aria-hidden="true"></i>
                <input type="text"
                       name="cari"
                       value="{{ $cari }}"
                       class="babang-portal-search-input"
                       placeholder="Cari judul, topik, atau kegiatan Desa {{ $namaDesa }}..."
                       aria-label="Cari berita Desa {{ $namaDesa }}">
                @if ($cari !== '')
                    <a href="{{ $buildFilterUrl(['cari' => '']) }}" class="babang-portal-search-clear" title="Hapus pencarian" aria-label="Hapus kata kunci">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>

            <div class="babang-portal-select-group">
                @if (count($tahunList) > 0)
                    <select name="tahun" class="babang-portal-select" aria-label="Filter Tahun" data-portal-autosubmit>
                        <option value="">Semua Tahun</option>
                        @foreach ($tahunList as $th)
                            <option value="{{ $th }}" @selected($tahun === $th)>Tahun {{ $th }}</option>
                        @endforeach
                    </select>
                @endif

                <select name="urut" class="babang-portal-select" aria-label="Urutkan Berita" data-portal-autosubmit>
                    <option value="terbaru" @selected($urut === 'terbaru')>Terbaru</option>
                    <option value="terpopuler" @selected($urut === 'terpopuler')>Terpopuler</option>
                    <option value="terlama" @selected($urut === 'terlama')>Terlama</option>
                </select>

                <button type="submit" class="babang-portal-search-btn">
                    <i class="fas fa-search"></i>
                    <span>Cari</span>
                </button>
            </div>
        </form>

        <div class="babang-portal-filter-bar">
            <div class="babang-portal-pills" role="navigation" aria-label="Filter Kategori Berita">
                <a href="{{ $buildFilterUrl(['kategori' => '']) }}"
                   class="babang-portal-pill {{ $kategoriSlug === '' ? 'is-active' : '' }}"
                   data-nav-link>
                    <span>Semua Berita</span>
                    <span class="babang-portal-pill-count">{{ $totalSemuaArtikel }}</span>
                </a>

                @foreach ($kategoriList as $kat)
                    @php
                        $katKey = $kat->slug ?: (string) $kat->id;
                        $isKatActive = $activeKategoriObj && (int) $activeKategoriObj->id === (int) $kat->id;
                    @endphp
                    <a href="{{ $buildFilterUrl(['kategori' => $katKey]) }}"
                       class="babang-portal-pill {{ $isKatActive ? 'is-active' : '' }}"
                       data-nav-link>
                        <span>{{ $kat->kategori }}</span>
                        <span class="babang-portal-pill-count">{{ $kat->jumlah_artikel }}</span>
                    </a>
                @endforeach
            </div>

            <div class="babang-portal-view-toggle" role="group" aria-label="Mode tampilan">
                <button type="button" class="babang-portal-view-btn is-active" data-portal-view="grid" title="Tampilan Grid" aria-label="Tampilan Grid">
                    <i class="fas fa-th-large"></i>
                </button>
                <button type="button" class="babang-portal-view-btn" data-portal-view="list" title="Tampilan Daftar" aria-label="Tampilan Daftar">
                    <i class="fas fa-list"></i>
                </button>
            </div>
        </div>

        @if ($hasActiveFilter)
            <div class="babang-portal-active-bar">
                <div class="babang-portal-active-text">
                    Menampilkan <strong>{{ number_format($totalFound, 0, ',', '.') }}</strong> berita
                    @if ($cari !== '')
                        untuk <span class="babang-portal-chip">"{{ $cari }}"</span>
                    @endif
                    @if ($activeKategoriObj)
                        di kategori <span class="babang-portal-chip">{{ $activeKategoriObj->kategori }}</span>
                    @endif
                    @if ($tahun > 0)
                        tahun <span class="babang-portal-chip">{{ $tahun }}</span>
                    @endif
                </div>
                <a href="{{ $baseUrlPortal }}" class="babang-portal-reset-link" data-nav-link>
                    <i class="fas fa-undo-alt"></i> Reset Filter
                </a>
            </div>
        @endif
    </section>

    <!-- 3. FEATURED EDITORIAL SPOTLIGHT CARD (Halaman 1 Tanpa Filter) -->
    @if (!empty($featuredArtikel))
        @php
            $featMedia   = $resolveArticleMedia($featuredArtikel);
            $featJudul   = trim(strip_tags(html_entity_decode((string) $featuredArtikel->judul, ENT_QUOTES, 'UTF-8')));
            $featExcerpt = $cleanExcerpt($featuredArtikel->isi, 240);
            $featKat     = $featuredArtikel->category?->kategori ?: 'Berita Desa';
            $featAuthor  = $featuredArtikel->author?->nama ?: 'Redaksi Desa';
            $featReadMin = $readingMinutes($featuredArtikel->isi);
        @endphp
        <article class="babang-portal-featured">
            <a href="{{ $featuredArtikel->url_slug }}" class="babang-portal-featured-media {{ $featMedia['has_photo'] ? '' : 'is-fallback' }}" data-nav-link>
                <img src="{{ $featMedia['src'] }}" alt="{{ $featJudul }}" fetchpriority="high" decoding="async">
                <div class="babang-portal-media-badges">
                    <span class="babang-portal-star-badge"><i class="fas fa-star"></i> Berita Utama</span>
                    <span class="babang-portal-cat-badge">{{ $featKat }}</span>
                </div>
            </a>

            <div class="babang-portal-featured-body">
                <div class="babang-portal-meta">
                    <span><i class="far fa-calendar-alt"></i> {{ tgl_indo($featuredArtikel->tgl_upload) }}</span>
                    <span><i class="far fa-clock"></i> {{ $featReadMin }} mnt baca</span>
                    <span><i class="far fa-eye"></i> {{ number_format((int) ($featuredArtikel->hit ?? 0), 0, ',', '.') }}</span>
                </div>

                <h2 class="babang-portal-featured-title">
                    <a href="{{ $featuredArtikel->url_slug }}" data-nav-link>{{ $featJudul }}</a>
                </h2>

                <p class="babang-portal-featured-excerpt">{{ $featExcerpt }}</p>

                <div class="babang-portal-featured-foot">
                    <div class="babang-portal-author">
                        <span class="babang-portal-author-av"><i class="fas fa-user-edit"></i></span>
                        <div>
                            <small>Ditulis oleh</small>
                            <strong>{{ $featAuthor }}</strong>
                        </div>
                    </div>

                    <a href="{{ $featuredArtikel->url_slug }}" class="btn-babang-primary" data-nav-link>
                        <span>Baca Selengkapnya</span>
                        <i class="fas fa-arrow-right" style="font-size: 11px;"></i>
                    </a>
                </div>
            </div>
        </article>
    @endif

    <!-- 4. NEWS GRID / EDITORIAL LIST -->
    @if ($artikelList->count() > 0)
        @if (!empty($featuredArtikel))
            <div class="babang-portal-subhead">
                <h3><i class="fas fa-stream"></i> Berita &amp; Artikel Lainnya</h3>
                <span>Halaman {{ $artikelList->currentPage() }} dari {{ $artikelList->lastPage() }}</span>
            </div>
        @endif

        <div class="babang-portal-grid" id="babangPortalGrid">
            @foreach ($artikelList as $post)
                @php
                    $media     = $resolveArticleMedia($post);
                    $judul     = trim(strip_tags(html_entity_decode((string) $post->judul, ENT_QUOTES, 'UTF-8')));
                    $excerpt   = $cleanExcerpt($post->isi, 165);
                    $katLabel  = $post->category?->kategori ?: 'Kabar Desa';
                    $author    = $post->author?->nama ?: 'Redaksi Desa';
                    $readMin   = $readingMinutes($post->isi);
                    $hitCount  = (int) ($post->hit ?? 0);
                @endphp
                <article class="babang-portal-card">
                    <a href="{{ $post->url_slug }}" class="babang-portal-card-media {{ $media['has_photo'] ? '' : 'is-fallback' }}" data-nav-link>
                        <img src="{{ $media['src'] }}" alt="{{ $judul }}" loading="lazy" decoding="async">
                        <span class="babang-portal-cat-badge">{{ $katLabel }}</span>
                    </a>

                    <div class="babang-portal-card-body">
                        <div class="babang-portal-meta">
                            <span><i class="far fa-calendar-alt"></i> {{ tgl_indo($post->tgl_upload) }}</span>
                            <span><i class="far fa-clock"></i> {{ $readMin }} mnt</span>
                            <span><i class="far fa-eye"></i> {{ number_format($hitCount, 0, ',', '.') }}</span>
                        </div>

                        <h3 class="babang-portal-card-title">
                            <a href="{{ $post->url_slug }}" data-nav-link>{{ $judul }}</a>
                        </h3>

                        <p class="babang-portal-card-excerpt">{{ $excerpt }}</p>

                        <div class="babang-portal-card-foot">
                            <span class="babang-portal-card-author">
                                <i class="far fa-user"></i> {{ $author }}
                            </span>
                            <a href="{{ $post->url_slug }}" class="babang-portal-read-link" data-nav-link>
                                <span>Baca</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- 5. COASTAL PILL PAGINATION -->
        @if ($artikelList->hasPages())
            @php
                $curPage  = $artikelList->currentPage();
                $lastPage = $artikelList->lastPage();
                $startPg  = max(1, $curPage - 2);
                $endPg    = min($lastPage, $curPage + 2);
            @endphp
            <nav class="babang-portal-pagination" aria-label="Navigasi halaman berita">
                <div class="babang-portal-page-info">
                    Halaman <strong>{{ $curPage }}</strong> dari <strong>{{ $lastPage }}</strong>
                </div>
                <div class="babang-portal-page-list">
                    @if ($artikelList->onFirstPage())
                        <span class="babang-portal-page-btn is-disabled" aria-disabled="true">
                            <i class="fas fa-chevron-left"></i> <span>Sebelumnya</span>
                        </span>
                    @else
                        <a href="{{ $artikelList->previousPageUrl() }}" class="babang-portal-page-btn" rel="prev" data-nav-link>
                            <i class="fas fa-chevron-left"></i> <span>Sebelumnya</span>
                        </a>
                    @endif

                    @if ($startPg > 1)
                        <a href="{{ $artikelList->url(1) }}" class="babang-portal-page-num" data-nav-link>1</a>
                        @if ($startPg > 2)
                            <span class="babang-portal-page-dots">&hellip;</span>
                        @endif
                    @endif

                    @for ($p = $startPg; $p <= $endPg; $p++)
                        @if ($p === $curPage)
                            <span class="babang-portal-page-num is-active" aria-current="page">{{ $p }}</span>
                        @else
                            <a href="{{ $artikelList->url($p) }}" class="babang-portal-page-num" data-nav-link>{{ $p }}</a>
                        @endif
                    @endfor

                    @if ($endPg < $lastPage)
                        @if ($endPg < $lastPage - 1)
                            <span class="babang-portal-page-dots">&hellip;</span>
                        @endif
                        <a href="{{ $artikelList->url($lastPage) }}" class="babang-portal-page-num" data-nav-link>{{ $lastPage }}</a>
                    @endif

                    @if ($artikelList->hasMorePages())
                        <a href="{{ $artikelList->nextPageUrl() }}" class="babang-portal-page-btn" rel="next" data-nav-link>
                            <span>Berikutnya</span> <i class="fas fa-chevron-right"></i>
                        </a>
                    @else
                        <span class="babang-portal-page-btn is-disabled" aria-disabled="true">
                            <span>Berikutnya</span> <i class="fas fa-chevron-right"></i>
                        </span>
                    @endif
                </div>
            </nav>
        @endif
    @elseif (empty($featuredArtikel))
        <!-- EMPTY STATE -->
        <div class="babang-empty-state" style="margin-top: 24px;">
            <div class="babang-empty-icon">
                <i class="fas fa-newspaper"></i>
            </div>
            <h3 class="babang-empty-title">Belum Ada Berita yang Cocok</h3>
            <p class="babang-empty-desc">
                @if ($cari !== '')
                    Tidak ditemukan berita untuk kata kunci <strong>"{{ $cari }}"</strong>. Coba gunakan kata kunci lain atau hapus filter aktif.
                @else
                    Belum ada berita yang diterbitkan pada filter ini. Silakan pilih kategori lain atau tampilkan semua berita Desa {{ $namaDesa }}.
                @endif
            </p>
            <div class="babang-empty-actions">
                <a href="{{ $baseUrlPortal }}" class="btn-babang-primary" data-nav-link>
                    <i class="fas fa-th-list"></i> Tampilkan Semua Berita
                </a>
                <a href="{{ site_url('/') }}" class="btn-babang-outline" data-nav-link>
                    <i class="fas fa-home"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Auto-submit saat dropdown Tahun / Urutkan diubah
        var filterForm = document.getElementById('babangPortalFilterForm');
        if (filterForm) {
            filterForm.querySelectorAll('[data-portal-autosubmit]').forEach(function (sel) {
                sel.addEventListener('change', function () {
                    filterForm.submit();
                });
            });
        }

        // 2. Toggle Grid <-> Editorial List (disimpan di localStorage)
        var gridEl = document.getElementById('babangPortalGrid');
        var viewBtns = document.querySelectorAll('[data-portal-view]');
        var VIEW_KEY = 'babang_portal_news_view';

        function applyView(mode) {
            if (!gridEl) return;
            var isList = mode === 'list';
            gridEl.classList.toggle('is-list-view', isList);
            viewBtns.forEach(function (btn) {
                btn.classList.toggle('is-active', btn.getAttribute('data-portal-view') === (isList ? 'list' : 'grid'));
            });
            try { localStorage.setItem(VIEW_KEY, isList ? 'list' : 'grid'); } catch (e) {}
        }

        if (gridEl && viewBtns.length > 0) {
            var savedMode = 'grid';
            try { savedMode = localStorage.getItem(VIEW_KEY) || 'grid'; } catch (e) {}
            applyView(savedMode);

            viewBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    applyView(btn.getAttribute('data-portal-view'));
                });
            });
        }
    });
</script>
@endpush
