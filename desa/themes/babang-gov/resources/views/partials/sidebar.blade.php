@php
    $cariAktif = trim((string) request('cari', ''));
    $kategoriList = is_array($menu_kiri ?? null) ? $menu_kiri : [];
    $beritaTerbaru = array_slice(is_array($arsip_terkini ?? null) ? $arsip_terkini : [], 0, 5);
    $beritaPopuler = array_slice(is_array($arsip_populer ?? null) ? $arsip_populer : [], 0, 5);
@endphp

<aside class="babang-sidebar babang-editorial-sidebar sidebar" aria-label="Navigasi Editorial">
    <!-- 1. Quick Search Widget -->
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

    <!-- 2. Kategori Berita -->
    @if (! empty($kategoriList))
        <section class="babang-ed-card">
            <div class="babang-ed-head">
                <h3 class="babang-ed-title">
                    <i class="fas fa-folder-open"></i>
                    <span>Kategori Berita</span>
                </h3>
            </div>
            <div class="babang-ed-body">
                <ul class="babang-ed-cat-list">
                    @foreach ($kategoriList as $kat)
                        <li>
                            <a href="{{ site_url('artikel/kategori/' . ($kat['slug'] ?? '')) }}" class="babang-ed-cat-link">
                                <i class="fas fa-angle-right" aria-hidden="true"></i>
                                <span>{{ $kat['kategori'] ?? 'Berita' }}</span>
                            </a>
                            @if (! empty($kat['submenu']) && is_array($kat['submenu']))
                                <ul class="babang-ed-subcat-list">
                                    @foreach ($kat['submenu'] as $sub)
                                        <li>
                                            <a href="{{ site_url('artikel/kategori/' . ($sub['slug'] ?? '')) }}" class="babang-ed-cat-link is-sub">
                                                <i class="fas fa-circle" aria-hidden="true"></i>
                                                <span>{{ $sub['kategori'] ?? '' }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    <!-- 3. Berita Terbaru & Populer (Ringkas, tanpa gambar rusak) -->
    @if (! empty($beritaTerbaru) || ! empty($beritaPopuler))
        <section class="babang-ed-card" data-babang-ed-tabs>
            <div class="babang-ed-head">
                <h3 class="babang-ed-title">
                    <i class="fas fa-newspaper"></i>
                    <span>Sorotan Berita</span>
                </h3>
            </div>
            <div class="babang-ed-tabs" role="tablist" aria-label="Filter Berita">
                <button type="button" class="babang-ed-tab is-active" role="tab" aria-selected="true" data-ed-tab="terbaru">Terbaru</button>
                <button type="button" class="babang-ed-tab" role="tab" aria-selected="false" data-ed-tab="populer">Populer</button>
            </div>
            <div class="babang-ed-body">
                <div class="babang-ed-panel is-active" data-ed-panel="terbaru">
                    @forelse ($beritaTerbaru as $item)
                        <a href="{{ site_url('artikel/' . buat_slug($item)) }}" class="babang-ed-post">
                            <span class="babang-ed-post-title">{{ $item['judul'] }}</span>
                            <span class="babang-ed-post-meta">
                                <i class="far fa-calendar-alt" aria-hidden="true"></i>
                                {{ tgl_indo($item['tgl_upload']) }}
                            </span>
                        </a>
                    @empty
                        <p class="babang-ed-empty">Belum ada berita terbaru.</p>
                    @endforelse
                </div>

                <div class="babang-ed-panel" data-ed-panel="populer">
                    @forelse ($beritaPopuler as $item)
                        <a href="{{ site_url('artikel/' . buat_slug($item)) }}" class="babang-ed-post">
                            <span class="babang-ed-post-title">{{ $item['judul'] }}</span>
                            <span class="babang-ed-post-meta">
                                <i class="far fa-eye" aria-hidden="true"></i>
                                {{ hit($item['hit'] ?? 0) }} dibaca &bull; {{ tgl_indo($item['tgl_upload']) }}
                            </span>
                        </a>
                    @empty
                        <p class="babang-ed-empty">Belum ada berita populer.</p>
                    @endforelse
                </div>

                <a href="{{ site_url('arsip') }}" class="babang-ed-all-link">
                    <span>Lihat Semua Arsip Berita</span>
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </section>
    @endif

    <!-- 4. Akses Cepat Layanan Publik Desa -->
    <section class="babang-ed-card babang-ed-service-card">
        <div class="babang-ed-head">
            <h3 class="babang-ed-title">
                <i class="fas fa-concierge-bell"></i>
                <span>Layanan Cepat Desa</span>
            </h3>
        </div>
        <div class="babang-ed-body">
            <div class="babang-ed-quick-links">
                <a href="{{ site_url('layanan-mandiri') }}" class="babang-ed-quick-btn is-gold">
                    <i class="fas fa-id-card" aria-hidden="true"></i>
                    <span>Layanan Surat Mandiri</span>
                </a>
                <a href="{{ site_url('pengaduan') }}" class="babang-ed-quick-btn is-teal">
                    <i class="fas fa-comment-dots" aria-hidden="true"></i>
                    <span>Pengaduan Masyarakat</span>
                </a>
                <a href="{{ site_url('indeks-desa') }}" class="babang-ed-quick-btn is-outline">
                    <i class="fas fa-chart-line" aria-hidden="true"></i>
                    <span>Indeks Desa (6 Dimensi)</span>
                </a>
                <a href="{{ site_url('peraturan-desa') }}" class="babang-ed-quick-btn is-outline">
                    <i class="fas fa-balance-scale" aria-hidden="true"></i>
                    <span>Produk Hukum Desa</span>
                </a>
            </div>
            <div class="babang-ed-hours">
                <i class="far fa-clock" aria-hidden="true"></i>
                <span>Pelayanan Kantor: Sen–Kam 08.00–15.30 &bull; Jum 08.00–11.30 WITA</span>
            </div>
        </div>
    </section>
</aside>

@once
    @push('scripts')
        <script type="text/javascript">
            (function() {
                document.querySelectorAll('[data-babang-ed-tabs]').forEach(function(box) {
                    var tabs = box.querySelectorAll('[data-ed-tab]');
                    var panels = box.querySelectorAll('[data-ed-panel]');
                    tabs.forEach(function(btn) {
                        btn.addEventListener('click', function() {
                            var target = btn.getAttribute('data-ed-tab');
                            tabs.forEach(function(t) {
                                var active = t.getAttribute('data-ed-tab') === target;
                                t.classList.toggle('is-active', active);
                                t.setAttribute('aria-selected', active ? 'true' : 'false');
                            });
                            panels.forEach(function(p) {
                                p.classList.toggle('is-active', p.getAttribute('data-ed-panel') === target);
                            });
                        });
                    });
                });
            })();
        </script>
    @endpush
@endonce
