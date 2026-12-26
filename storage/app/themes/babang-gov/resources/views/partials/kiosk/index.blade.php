@php
    $namaDesa = ucwords((string) ($desa['nama_desa'] ?? 'Babang'));
    $namaKec = ucwords((string) ($desa['nama_kecamatan'] ?? 'Bulagi Selatan'));
    $namaKab = ucwords((string) ($desa['nama_kabupaten'] ?? 'Banggai Kepulauan'));
    $themeVersion = 'v2.9.0';
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiosk Informasi Mandiri — Desa {{ $namaDesa }}</title>
    <link rel="shortcut icon" href="{{ favico_desa() }}" />
    @if (cek_koneksi_internet())
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    @endif
    <link rel="stylesheet" href="{{ theme_asset('css/babang-gov.css', ['themeVersion' => $themeVersion]) }}">
</head>

<body class="babang-kiosk-body">
    <div class="babang-kiosk-shell">
        <!-- Top Kiosk Header -->
        <header class="babang-kiosk-header">
            <div class="babang-kiosk-brand">
                <img src="{{ gambar_desa($desa['logo']) }}" alt="Logo Desa {{ $namaDesa }}" class="babang-kiosk-logo">
                <div>
                    <span class="babang-kiosk-badge">KIOSK LAYANAN MANDIRI KANTOR DESA</span>
                    <h1 class="babang-kiosk-title">PEMERINTAH DESA {{ strtoupper($namaDesa) }}</h1>
                    <p class="babang-kiosk-sub">Kec. {{ $namaKec }} &bull; Kab. {{ $namaKab }} &bull; Sulawesi Tengah</p>
                </div>
            </div>

            <div class="babang-kiosk-meta">
                <div class="babang-kiosk-clock-box" aria-live="polite">
                    <div id="kioskTime" class="babang-kiosk-time">--:--:--</div>
                    <div id="kioskDate" class="babang-kiosk-date">Memuat tanggal WITA...</div>
                </div>
                <div class="babang-kiosk-head-actions">
                    <button type="button" id="kioskFullscreenBtn" class="babang-kiosk-head-btn is-gold" title="Aktifkan Layar Penuh">
                        <i class="fas fa-expand"></i>
                        <span>Layar Penuh</span>
                    </button>
                    <a href="{{ site_url('/') }}" class="babang-kiosk-head-btn is-glass">
                        <i class="fas fa-globe"></i>
                        <span>Portal Web</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Live Running Ticker -->
        <div class="babang-kiosk-ticker" role="region" aria-label="Informasi Desa">
            <span class="babang-kiosk-ticker-pill"><i class="fas fa-bullhorn"></i> INFO DESA</span>
            <div class="babang-kiosk-ticker-track">
                @if (! empty($teks_berjalan) && count($teks_berjalan) > 0)
                    @foreach ($teks_berjalan as $tb)
                        <span class="babang-kiosk-ticker-item">&bull; {{ $tb['teks'] }}</span>
                    @endforeach
                @else
                    <span class="babang-kiosk-ticker-item">&bull; Selamat datang di Kiosk Layanan Mandiri Pemerintah Desa {{ $namaDesa }} — Sentuh menu layanan di bawah untuk pengajuan surat, pengaduan, atau informasi UMKM desa.</span>
                    <span class="babang-kiosk-ticker-item">&bull; Jam Pelayanan Kantor Desa: Senin – Kamis 08.00 – 15.30 WITA | Jumat 08.00 – 11.30 WITA.</span>
                @endif
            </div>
        </div>

        <!-- Main Kiosk Grid: Left Touch Tiles, Right Live Info -->
        <main class="babang-kiosk-grid">
            <!-- 6 Large Touch Service Tiles -->
            <section class="babang-kiosk-tiles" aria-label="Menu Utama Kiosk">
                <a href="{{ site_url('layanan-mandiri/masuk') }}" class="babang-kiosk-tile is-primary">
                    <div class="babang-kiosk-tile-icon"><i class="fas fa-id-card"></i></div>
                    <div class="babang-kiosk-tile-text">
                        <h2>Layanan Surat Mandiri</h2>
                        <p>Masuk dengan NIK &amp; PIN untuk mengajukan surat keterangan &amp; cek bantuan</p>
                    </div>
                </a>

                <a href="{{ site_url('lapak') }}" class="babang-kiosk-tile is-emerald">
                    <div class="babang-kiosk-tile-icon"><i class="fas fa-store"></i></div>
                    <div class="babang-kiosk-tile-text">
                        <h2>Lapak UMKM &amp; umkmku.online</h2>
                        <p>Jelajahi katalog produk unggulan warga Desa {{ $namaDesa }} &amp; mitra terintegrasi</p>
                    </div>
                </a>

                <a href="{{ site_url('pengaduan') }}" class="babang-kiosk-tile is-amber">
                    <div class="babang-kiosk-tile-icon"><i class="fas fa-comment-dots"></i></div>
                    <div class="babang-kiosk-tile-text">
                        <h2>Pengaduan Masyarakat</h2>
                        <p>Sampaikan aspirasi, laporan pelayanan, atau usulan pembangunan desa</p>
                    </div>
                </a>

                <a href="{{ site_url('indeks-desa') }}" class="babang-kiosk-tile is-cyan">
                    <div class="babang-kiosk-tile-icon"><i class="fas fa-chart-line"></i></div>
                    <div class="babang-kiosk-tile-text">
                        <h2>Indeks Desa (6 Dimensi)</h2>
                        <p>Capaian kemandirian pembangunan Desa {{ $namaDesa }} sesuai standar Kemendesa</p>
                    </div>
                </a>

                <a href="{{ site_url('peraturan-desa') }}" class="babang-kiosk-tile is-navy">
                    <div class="babang-kiosk-tile-icon"><i class="fas fa-balance-scale"></i></div>
                    <div class="babang-kiosk-tile-text">
                        <h2>Produk Hukum &amp; Perdes</h2>
                        <p>Akses dokumen Peraturan Desa, SK Kepala Desa, dan keterbukaan informasi</p>
                    </div>
                </a>

                <a href="{{ site_url('peta') }}" class="babang-kiosk-tile is-teal">
                    <div class="babang-kiosk-tile-icon"><i class="fas fa-map-marked-alt"></i></div>
                    <div class="babang-kiosk-tile-text">
                        <h2>Peta Wilayah &amp; Profil</h2>
                        <p>Lihat peta geografis pesisir, dusun, serta titik layanan Desa {{ $namaDesa }}</p>
                    </div>
                </a>
            </section>

            <!-- Right Live Panels -->
            <aside class="babang-kiosk-side">
                <!-- Indeks Desa Compact Summary -->
                <div class="babang-kiosk-panel">
                    <div class="babang-kiosk-panel-head">
                        <h3><i class="fas fa-award"></i> Indeks Desa {{ $indeksDesa ? $indeksDesa->tahun : date('Y') }}</h3>
                        <a href="{{ site_url('indeks-desa') }}">Detail &rarr;</a>
                    </div>
                    @if ($indeksDesa)
                        <div class="babang-kiosk-indeks-row">
                            <div class="babang-kiosk-indeks-score">{{ number_format((float) $indeksDesa->skor_total, 2, ',', '.') }}<small>/100</small></div>
                            <div>
                                <span class="babang-kiosk-status-pill">{{ $indeksDesa->status_desa }}</span>
                                <div class="babang-kiosk-indeks-target">Target: {{ $indeksDesa->target_status ?: 'Desa Mandiri' }}</div>
                            </div>
                        </div>
                    @else
                        <p class="babang-kiosk-muted">Data Indeks Desa belum dipublikasikan.</p>
                    @endif
                </div>

                <!-- Berita Terbaru -->
                <div class="babang-kiosk-panel">
                    <div class="babang-kiosk-panel-head">
                        <h3><i class="fas fa-newspaper"></i> Berita &amp; Pengumuman</h3>
                        <a href="{{ site_url('arsip') }}">Semua &rarr;</a>
                    </div>
                    <div class="babang-kiosk-list">
                        @forelse ($beritaTerbaru as $brt)
                            <a href="{{ site_url('artikel/' . buat_slug($brt->toArray())) }}" class="babang-kiosk-list-item">
                                <span class="babang-kiosk-list-title">{{ $brt->judul }}</span>
                                <span class="babang-kiosk-list-meta">{{ tgl_indo($brt->tgl_upload) }}</span>
                            </a>
                        @empty
                            <p class="babang-kiosk-muted">Belum ada berita terbaru.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Sorotan Produk UMKM (Lokal + Mitra umkmku.online) -->
                <div class="babang-kiosk-panel">
                    <div class="babang-kiosk-panel-head">
                        <h3><i class="fas fa-shopping-bag"></i> Sorotan UMKM Desa</h3>
                        <a href="{{ site_url('lapak') }}">Etalase &rarr;</a>
                    </div>
                    <div class="babang-kiosk-list">
                        @foreach ($produkLokal as $pl)
                            <a href="{{ site_url('lapak') }}" class="babang-kiosk-list-item">
                                <span class="babang-kiosk-list-title">{{ $pl->nama }}</span>
                                <span class="babang-kiosk-list-meta">{{ rupiah($pl->harga_diskon ?? $pl->harga) }} / {{ $pl->satuan }} &bull; Lapak Desa</span>
                            </a>
                        @endforeach
                        @foreach ($produkMitra as $pm)
                            <a href="{{ site_url('lapak') }}" class="babang-kiosk-list-item">
                                <span class="babang-kiosk-list-title">{{ $pm->nama_produk }}</span>
                                <span class="babang-kiosk-list-meta">{{ rupiah($pm->harga_diskon ?? $pm->harga) }} / {{ $pm->satuan }} &bull; Mitra umkmku.online</span>
                            </a>
                        @endforeach
                        @if ($produkLokal->isEmpty() && $produkMitra->isEmpty())
                            <p class="babang-kiosk-muted">Belum ada produk UMKM yang dipublikasikan.</p>
                        @endif
                    </div>
                </div>
            </aside>
        </main>

        <footer class="babang-kiosk-footer">
            <span>&copy; {{ date('Y') }} Pemerintah Desa {{ $namaDesa }} &bull; Terintegrasi Ekosistem UMKM <strong>umkmku.online</strong></span>
            <span>Sentuh layar atau klik menu di atas untuk memulai layanan</span>
        </footer>
    </div>

    <script type="text/javascript">
        (function() {
            function updateWitaClock() {
                var now = new Date();
                try {
                    var timeStr = new Intl.DateTimeFormat('id-ID', {
                        timeZone: 'Asia/Makassar',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: false
                    }).format(now);
                    var dateStr = new Intl.DateTimeFormat('id-ID', {
                        timeZone: 'Asia/Makassar',
                        weekday: 'long',
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    }).format(now);
                    document.getElementById('kioskTime').textContent = timeStr + ' WITA';
                    document.getElementById('kioskDate').textContent = dateStr;
                } catch (e) {
                    document.getElementById('kioskTime').textContent = now.toTimeString().slice(0, 8);
                }
            }
            updateWitaClock();
            setInterval(updateWitaClock, 1000);

            var fsBtn = document.getElementById('kioskFullscreenBtn');
            if (fsBtn) {
                fsBtn.addEventListener('click', function() {
                    if (!document.fullscreenElement) {
                        document.documentElement.requestFullscreen && document.documentElement.requestFullscreen();
                    } else {
                        document.exitFullscreen && document.exitFullscreen();
                    }
                });
            }
        })();
    </script>
</body>

</html>
