@php
    $cardUrl = $post->url_slug;
    $cardImage = $post['gambar'] ? AmbilFotoArtikel($post['gambar'], 'sedang') : gambar_desa($desa['logo']);
    $cardKategori = !empty($post['kategori']) ? $post['kategori'] : 'Kabar Desa';
    $cardAbstract = html_entity_decode(potong_teks(strip_tags((string) $post['isi']), 150), ENT_QUOTES);
@endphp

<article class="babang-news-card">
    <a href="{{ $cardUrl }}" class="babang-news-media">
        <img src="{{ $cardImage }}" alt="{{ $post['judul'] }}" loading="lazy">
        <span class="babang-news-tag">{{ $cardKategori }}</span>
    </a>
    <div class="babang-news-body">
        <div class="babang-news-meta">
            <span><i class="far fa-calendar-alt"></i> {{ tgl_indo($post['tgl_upload']) }}</span>
            @if (!empty($post['owner']))
                <span><i class="far fa-user"></i> {{ $post['owner'] }}</span>
            @endif
        </div>
        <h3 class="babang-news-title">
            <a href="{{ $cardUrl }}">{{ $post['judul'] }}</a>
        </h3>
        <p class="babang-news-excerpt">{{ $cardAbstract }}</p>
        <a href="{{ $cardUrl }}" class="babang-news-more">
            <span>Baca Selengkapnya</span> <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</article>
