@php
    $namaDesaBerita = ucwords($desa['nama_desa'] ?? 'Babang');
    $beritaGrid = collect($artikel ?? [])->take(6);
    $beritaUtama = $headline ?? null;

    $utamaImage = '';
    $utamaKategori = 'Berita Utama';
    $utamaAbstract = '';
    if ($beritaUtama) {
        $utamaImage = !empty($beritaUtama->gambar) ? AmbilFotoArtikel($beritaUtama->gambar, 'sedang') : gambar_desa($desa['logo']);
        $utamaKategori = $beritaUtama->category?->kategori ?: 'Berita Utama';
        $utamaAbstract = html_entity_decode(potong_teks(strip_tags((string) $beritaUtama->isi), 220), ENT_QUOTES);
    }
@endphp

<!-- BERITA TERBARU (LANDING) -->
<div class="babang-head-row">
    <div>
        <div class="babang-section-badge">
            <i class="fas fa-newspaper babang-accent-gold"></i>
            <span>Warta &amp; Kabar Desa</span>
        </div>
        <h2 class="babang-section-title">
            Berita Terbaru <span class="babang-accent-teal">Desa {{ $namaDesaBerita }}</span>
        </h2>
        <p class="babang-section-sub">Informasi pembangunan, layanan, dan kegiatan terkini dari Pemerintah Desa {{ $namaDesaBerita }}.</p>
    </div>
    <a href="{{ site_url('arsip') }}" class="btn-babang-outline" style="flex-shrink: 0;">
        Lihat Semua Berita <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
    </a>
</div>

<div class="babang-inline-search-wrap">
    <form action="{{ site_url('/') }}" method="get" role="search" class="babang-search-form">
        <div class="babang-search-input-wrap">
            <i class="fas fa-search babang-search-icon-left" aria-hidden="true"></i>
            <input type="text"
                   name="cari"
                   value=""
                   class="babang-search-input"
                   placeholder="Cari judul atau topik berita Desa {{ $namaDesaBerita }}..."
                   aria-label="Cari berita Desa {{ $namaDesaBerita }}">
        </div>
        <button type="submit" class="babang-search-submit">
            <i class="fas fa-search" style="font-size: 11px;"></i>
            <span>Cari</span>
        </button>
    </form>
</div>

@if ($beritaUtama)
    <!-- Berita Utama (headline) -->
    <article class="babang-news-featured">
        <a href="{{ $beritaUtama->url_slug }}" class="babang-news-media">
            <img src="{{ $utamaImage }}" alt="{{ htmlspecialchars_decode($beritaUtama->judul) }}" loading="lazy">
            <span class="babang-news-tag">{{ $utamaKategori }}</span>
        </a>
        <div class="babang-news-body">
            <div class="babang-news-flag"><i class="fas fa-star"></i> Berita Utama</div>
            <div class="babang-news-meta">
                <span><i class="far fa-calendar-alt"></i> {{ tgl_indo($beritaUtama->tgl_upload) }}</span>
                @if ($beritaUtama->author?->nama)
                    <span><i class="far fa-user"></i> {{ $beritaUtama->author->nama }}</span>
                @endif
            </div>
            <h3 class="babang-news-title babang-news-title-lg">
                <a href="{{ $beritaUtama->url_slug }}">{{ htmlspecialchars_decode($beritaUtama->judul) }}</a>
            </h3>
            <p class="babang-news-excerpt">{{ $utamaAbstract }}</p>
            <a href="{{ $beritaUtama->url_slug }}" class="btn-babang-primary" style="align-self: flex-start;">
                Baca Selengkapnya <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
            </a>
        </div>
    </article>
@endif

@if ($beritaGrid->count() > 0)
    <div class="babang-news-grid">
        @foreach ($beritaGrid as $post)
            @include('theme::partials.artikel.card', ['post' => $post])
        @endforeach
    </div>
@elseif (!$beritaUtama)
    @include('theme::partials.artikel.empty', ['title' => 'Berita Terbaru', 'cariQuery' => ''])
@endif

<div class="babang-news-cta">
    <a href="{{ site_url('arsip') }}" class="btn-babang-primary">
        <i class="fas fa-archive"></i> Lihat Arsip Semua Berita
    </a>
</div>
