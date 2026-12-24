@php
    $cariAktif = trim((string) request('cari', ''));
@endphp

<aside class="babang-sidebar sidebar">
    <!-- Quick Search Widget (Coastal Modern v2.2 — Self-Contained CSS) -->
    <div class="babang-search-card">
        <h3 class="babang-search-card-title">
            <i class="fas fa-search"></i>
            <span>Cari Berita &amp; Informasi</span>
        </h3>
        <form action="{{ site_url('/') }}" method="get" role="search" class="babang-search-form">
            <div class="babang-search-input-wrap">
                <i class="fas fa-search babang-search-icon-left" aria-hidden="true"></i>
                <input type="text"
                       name="cari"
                       value="{{ $cariAktif }}"
                       class="babang-search-input"
                       placeholder="Cari berita, layanan..."
                       aria-label="Cari berita atau informasi">
                @if ($cariAktif !== '')
                    <a href="{{ site_url('/') }}#berita" class="babang-search-clear" title="Hapus pencarian" aria-label="Hapus pencarian">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
            <button type="submit" class="babang-search-submit" aria-label="Mulai pencarian berita">
                <span>Cari</span>
            </button>
        </form>
    </div>

    <!-- Tampilkan Widget Aktif Desa Babang -->
    @if (!empty($widgetAktif))
        @foreach ($widgetAktif as $widget)
            @php
                $judul_widget = [
                    'judul_widget' => str_replace('Desa', ucwords(setting('sebutan_desa')), strip_tags($widget['judul'])),
                ];
            @endphp
            <div class="babang-widget-card">
                @includeIf("theme::widgets.{$widget['isi']}", $judul_widget)
            </div>
        @endforeach
    @endif
</aside>
