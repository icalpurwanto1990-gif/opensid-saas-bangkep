@php
    $tahunAnggaran = setting('apbdes_tahun') ?: date('Y');
    $lat = $desa['lat'] ?? '-1.5432';
    $lng = $desa['lng'] ?? '122.9445';
    $namaDesa = $desa['nama_desa'] ?? 'Babang';
    $alamatKantor = $desa['alamat_kantor'] ?? $desa['kantor_desa'] ?? 'Jl. Trans Bulagi Selatan, Desa Babang';

    // Tidak ada rute /apbdes. Tautkan ke artikel bertipe keuangan terbaru; bila belum ada, tombol disembunyikan.
    $apbdesUrl = null;
    try {
        $apbdesArtikel = \App\Models\Artikel::keuangan()->enable()->where('tgl_upload', '<=', now())->orderByDesc('tgl_upload')->first();
        $apbdesUrl     = $apbdesArtikel?->url_slug;
    } catch (\Throwable $e) {
        $apbdesUrl = null;
    }
@endphp

<section id="transparansi" class="babang-section babang-section-ice">
    <div class="babang-container">
        <div class="babang-grid-apbdes">
            <!-- Left: Transparansi Keuangan APBDes (7 cols desktop) -->
            <div class="babang-span-7 babang-col-flex">
                <div>
                    <div class="babang-section-badge">
                        <i class="fas fa-chart-pie babang-accent-gold"></i>
                        <span>Akuntabilitas Publik</span>
                    </div>
                    <h2 class="babang-section-title">Transparansi APBDes {{ $tahunAnggaran }}</h2>
                    <p class="babang-section-sub">Laporan keterbukaan anggaran pendapatan, belanja, dan pembiayaan pembangunan Desa {{ ucwords($namaDesa) }}.</p>

                    @if (!empty($transparansi) && is_array($transparansi))
                        <div class="babang-grid-apbdes-cards">
                            @if (isset($transparansi['pendapatan']))
                                <div class="babang-apbdes-card">
                                    <div class="babang-apbdes-top">
                                        <span class="babang-apbdes-label" style="color: #059669;">Pendapatan</span>
                                        <span class="babang-apbdes-badge" style="background: #ecfdf5; color: #059669;"><i class="fas fa-arrow-down"></i></span>
                                    </div>
                                    <div class="babang-apbdes-amount">{{ rupiah($transparansi['pendapatan']['anggaran'] ?? 0) }}</div>
                                    <div style="font-size: 11px; color: #64748b;">Realisasi: {{ $transparansi['pendapatan']['persen'] ?? 0 }}%</div>
                                    <div class="babang-progress-track">
                                        <div class="babang-progress-fill" style="background: #059669; width: {{ min(100, $transparansi['pendapatan']['persen'] ?? 0) }}%;"></div>
                                    </div>
                                </div>
                            @endif

                            @if (isset($transparansi['belanja']))
                                <div class="babang-apbdes-card">
                                    <div class="babang-apbdes-top">
                                        <span class="babang-apbdes-label" style="color: #d97706;">Belanja</span>
                                        <span class="babang-apbdes-badge" style="background: #fffbeb; color: #d97706;"><i class="fas fa-arrow-up"></i></span>
                                    </div>
                                    <div class="babang-apbdes-amount">{{ rupiah($transparansi['belanja']['anggaran'] ?? 0) }}</div>
                                    <div style="font-size: 11px; color: #64748b;">Realisasi: {{ $transparansi['belanja']['persen'] ?? 0 }}%</div>
                                    <div class="babang-progress-track">
                                        <div class="babang-progress-fill" style="background: #f5b82e; width: {{ min(100, $transparansi['belanja']['persen'] ?? 0) }}%;"></div>
                                    </div>
                                </div>
                            @endif

                            @if (isset($transparansi['pembiayaan']))
                                <div class="babang-apbdes-card">
                                    <div class="babang-apbdes-top">
                                        <span class="babang-apbdes-label" style="color: #0e7490;">Pembiayaan</span>
                                        <span class="babang-apbdes-badge" style="background: #ecfeff; color: #0e7490;"><i class="fas fa-balance-scale"></i></span>
                                    </div>
                                    <div class="babang-apbdes-amount">{{ rupiah($transparansi['pembiayaan']['anggaran'] ?? 0) }}</div>
                                    <div style="font-size: 11px; color: #64748b;">Realisasi: {{ $transparansi['pembiayaan']['persen'] ?? 0 }}%</div>
                                    <div class="babang-progress-track">
                                        <div class="babang-progress-fill" style="background: #0e7490; width: {{ min(100, $transparansi['pembiayaan']['persen'] ?? 0) }}%;"></div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="babang-apbdes-fallback">
                            <div class="babang-service-icon" style="margin-bottom: 0; flex-shrink: 0;">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            <div>
                                <h4 style="font-size: 1rem; font-weight: 800; color: #062f3f; margin: 0 0 6px 0;">Keterbukaan Informasi Pengelolaan Dana Desa</h4>
                                <p style="font-size: 0.8rem; color: #64748b; margin: 0;">Data realisasi pelaksanaan anggaran pendapatan dan belanja desa dikelola secara transparan melalui Sistem Keuangan Desa (Siskeudes) dan Portal Informasi Desa {{ ucwords($namaDesa) }}.</p>
                            </div>
                        </div>
                    @endif
                </div>

                @if ($apbdesUrl)
                    <div>
                        <a href="{{ $apbdesUrl }}" class="btn-babang-primary">
                            <i class="fas fa-file-alt"></i> Lihat Detail Laporan APBDes
                        </a>
                    </div>
                @endif
            </div>

            <!-- Right: Peta Wilayah Desa Babang (5 cols desktop) -->
            <div class="babang-span-5 babang-col-flex">
                <div>
                    <div class="babang-section-badge">
                        <i class="fas fa-map-marked-alt" style="color: #14b8a6;"></i>
                        <span>Geografis &amp; Wilayah</span>
                    </div>
                    <h2 class="babang-section-title">Peta Wilayah Desa</h2>
                    <p class="babang-section-sub">Lokasi kantor desa, batas wilayah administratif, dan pemetaan potensi ruang Desa {{ ucwords($namaDesa) }}.</p>

                    <div class="babang-map-frame">
                        <iframe frameborder="0" scrolling="no" marginheight="0" marginwidth="0"
                                src="https://www.openstreetmap.org/export/embed.html?bbox=122.84%2C-1.60%2C123.04%2C-1.48&amp;layer=mapnik&amp;marker={{ $lat }}%2C{{ $lng }}"
                                loading="lazy">
                        </iframe>
                        <div class="babang-map-overlay">
                            <span style="display:inline-flex;align-items:center;gap:6px;font-weight:700;">
                                <i class="fas fa-map-pin babang-accent-gold"></i>
                                Kantor Desa {{ ucwords($namaDesa) }}
                            </span>
                            <span style="font-size: 10px; color: #bae6fd; font-family: monospace;">{{ $lat }}, {{ $lng }}</span>
                        </div>
                    </div>
                </div>

                <div class="babang-map-footer">
                    <span style="font-size: 0.78rem; color: #475569; font-weight: 500; line-height: 1.5;">
                        <i class="fas fa-building babang-accent-teal" style="margin-right: 4px;"></i> {{ $alamatKantor }}
                    </span>
                    <a href="{{ site_url('peta') }}" class="btn-babang-green" style="flex-shrink: 0;">
                        <i class="fas fa-external-link-alt"></i> Peta Penuh
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
