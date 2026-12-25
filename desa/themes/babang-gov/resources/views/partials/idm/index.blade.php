@extends('theme::layouts.full-content')
@include('theme::commons.asset_highcharts')

@php
    $namaDesa = ucwords((string) ($desa['nama_desa'] ?? 'Babang'));
    $namaKec = ucwords((string) ($desa['nama_kecamatan'] ?? 'Bulagi Selatan'));
    $namaKab = ucwords((string) ($desa['nama_kabupaten'] ?? 'Banggai Kepulauan'));
    $namaProv = ucwords((string) ($desa['nama_propinsi'] ?? 'Sulawesi Tengah'));
    $kodeDesaRaw = preg_replace('/[^0-9]/', '', (string) ($desa['kode_desa'] ?? '7207092015'));
    $kodeDesaFmt = strlen($kodeDesaRaw) === 10
        ? substr($kodeDesaRaw, 0, 2) . '.' . substr($kodeDesaRaw, 2, 2) . '.' . substr($kodeDesaRaw, 4, 2) . '.' . substr($kodeDesaRaw, 6, 4)
        : ($desa['kode_desa'] ?? '72.07.09.2015');
    $dimensiItems = $record ? $record->dimensiValues() : [];
    $targetStatus = $record ? ($record->target_status ?: \App\Models\IndeksDesa::targetBerikutnya($record->status_desa)) : '-';
    $statusSlug = $record ? \App\Models\IndeksDesa::statusSlug($record->status_desa) : 'berkembang';
    $sumberUrl = ($record && ! empty($record->sumber_url)) ? $record->sumber_url : \App\Models\IndeksDesa::DEFAULT_SUMBER_URL;
@endphp

@section('content')
    <nav role="navigation" aria-label="Breadcrumb" class="breadcrumb">
        <ol>
            <li><a href="{{ site_url('/') }}">Beranda</a></li>
            <li aria-current="page">Indeks Desa</li>
        </ol>
    </nav>

    <div class="babang-indeks-wrap">
        <!-- Hero Banner Indeks Desa -->
        <section class="babang-indeks-hero">
            <div class="babang-indeks-hero-body">
                <span class="babang-indeks-eyebrow">
                    <i class="fas fa-chart-line"></i>
                    <span>INDEKS DESA KEMENDESA &bull; 6 DIMENSI</span>
                </span>
                <h1 class="babang-indeks-title">
                    Indeks {{ ucwords(setting('sebutan_desa')) }} {{ $namaDesa }} {{ $tahun }}
                </h1>
                <p class="babang-indeks-subtitle">
                    Pemetaan tingkat kemandirian pembangunan {{ ucwords(setting('sebutan_desa')) }} {{ $namaDesa }} berdasarkan
                    6 dimensi resmi Kementerian Desa PDTT: Layanan Dasar, Sosial, Ekonomi, Lingkungan, Aksesibilitas, dan Tata Kelola Pemerintahan Desa.
                </p>
            </div>

            @if ($riwayat->isNotEmpty())
                <div class="babang-indeks-years" role="navigation" aria-label="Pilih Tahun Indeks Desa">
                    <span class="babang-indeks-years-label">Tahun Penilaian:</span>
                    <div class="babang-indeks-year-pills">
                        @foreach ($riwayat as $item)
                            <a
                                href="{{ site_url('indeks-desa/' . $item->tahun) }}"
                                class="babang-indeks-year-pill {{ (int) $item->tahun === (int) $tahun ? 'is-active' : '' }}"
                            >
                                {{ $item->tahun }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        @if ($record && $record->is_demo)
            <div class="babang-indeks-notice" role="status">
                <div class="babang-indeks-notice-icon">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div class="babang-indeks-notice-text">
                    <strong>Informasi Data Awal:</strong>
                    Skor tahun {{ $record->tahun }} di bawah merupakan data simulasi awal tampilan 6 Dimensi Indeks Desa.
                    Operator Desa dapat memperbarui angka penetapan resmi dari portal
                    <a href="https://id.kemendesa.go.id/" target="_blank" rel="noopener noreferrer">id.kemendesa.go.id</a>
                    melalui <em>Panel Admin &rarr; Info Desa &rarr; Status Desa</em>.
                </div>
            </div>
        @endif

        @if ($record)
            <!-- 4 KPI Ringkasan -->
            <section class="babang-indeks-kpis" aria-label="Ringkasan Skor Indeks Desa">
                <article class="babang-indeks-kpi kpi-teal">
                    <div class="babang-indeks-kpi-icon"><i class="fas fa-tachometer-alt"></i></div>
                    <div class="babang-indeks-kpi-meta">
                        <span class="babang-indeks-kpi-label">Skor Indeks Desa</span>
                        <div class="babang-indeks-kpi-val">
                            {{ number_format((float) $record->skor_total, 2, ',', '.') }}
                            <small>/ 100</small>
                        </div>
                    </div>
                </article>

                <article class="babang-indeks-kpi kpi-gold">
                    <div class="babang-indeks-kpi-icon"><i class="fas fa-award"></i></div>
                    <div class="babang-indeks-kpi-meta">
                        <span class="babang-indeks-kpi-label">Status Kemandirian</span>
                        <div class="babang-indeks-kpi-val">
                            <span class="babang-indeks-status-badge status-{{ $statusSlug }}">{{ $record->status_desa }}</span>
                        </div>
                    </div>
                </article>

                <article class="babang-indeks-kpi kpi-emerald">
                    <div class="babang-indeks-kpi-icon"><i class="fas fa-bullseye"></i></div>
                    <div class="babang-indeks-kpi-meta">
                        <span class="babang-indeks-kpi-label">Target Berikutnya</span>
                        <div class="babang-indeks-kpi-val babang-indeks-kpi-val-sm">{{ $targetStatus }}</div>
                    </div>
                </article>

                <article class="babang-indeks-kpi kpi-navy">
                    <div class="babang-indeks-kpi-icon"><i class="fas fa-calendar-check"></i></div>
                    <div class="babang-indeks-kpi-meta">
                        <span class="babang-indeks-kpi-label">Tahun Penilaian</span>
                        <div class="babang-indeks-kpi-val">{{ $record->tahun }}</div>
                    </div>
                </article>
            </section>

            <!-- Grafik 6 Dimensi + Identitas Wilayah -->
            <section class="babang-indeks-main">
                <div class="babang-indeks-card">
                    <div class="babang-indeks-card-head">
                        <div>
                            <h2 class="babang-indeks-card-title">Grafik Capaian 6 Dimensi Indeks Desa</h2>
                            <p class="babang-indeks-card-sub">Perbandingan nilai per dimensi pada skala 0 hingga 100</p>
                        </div>
                    </div>
                    <figure class="babang-indeks-chart-wrap">
                        <div id="babangIndeksChart" class="babang-indeks-chart"></div>
                    </figure>
                </div>

                <div class="babang-indeks-card">
                    <div class="babang-indeks-card-head">
                        <div>
                            <h2 class="babang-indeks-card-title">Identitas &amp; Rujukan Resmi</h2>
                            <p class="babang-indeks-card-sub">Data administratif &amp; sumber penetapan</p>
                        </div>
                    </div>

                    <dl class="babang-indeks-id-list">
                        <div class="babang-indeks-id-row">
                            <dt>Provinsi</dt>
                            <dd>{{ $namaProv }}</dd>
                        </div>
                        <div class="babang-indeks-id-row">
                            <dt>Kabupaten</dt>
                            <dd>{{ $namaKab }}</dd>
                        </div>
                        <div class="babang-indeks-id-row">
                            <dt>{{ ucwords(setting('sebutan_kecamatan')) }}</dt>
                            <dd>{{ $namaKec }}</dd>
                        </div>
                        <div class="babang-indeks-id-row">
                            <dt>{{ ucwords(setting('sebutan_desa')) }}</dt>
                            <dd>{{ $namaDesa }}</dd>
                        </div>
                        <div class="babang-indeks-id-row">
                            <dt>Kode Wilayah</dt>
                            <dd><code>{{ $kodeDesaFmt }}</code></dd>
                        </div>
                        @if (! empty($record->nomor_sk))
                            <div class="babang-indeks-id-row">
                                <dt>Nomor SK / BA</dt>
                                <dd>{{ $record->nomor_sk }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if (! empty($record->catatan))
                        <div class="babang-indeks-catatan">
                            <div class="babang-indeks-catatan-title"><i class="fas fa-clipboard-list"></i> Catatan Capaian</div>
                            <p>{{ $record->catatan }}</p>
                        </div>
                    @endif

                    <a href="{{ $sumberUrl }}" target="_blank" rel="noopener noreferrer" class="babang-indeks-source-btn">
                        <i class="fas fa-external-link-alt"></i>
                        <span>Portal Resmi Indeks Desa Kemendesa</span>
                    </a>
                </div>
            </section>

            <!-- Rincian 6 Dimensi -->
            <section class="babang-indeks-section">
                <div class="babang-indeks-section-head">
                    <h2 class="babang-indeks-section-title">Rincian 6 Dimensi Indeks Desa</h2>
                    <span class="babang-indeks-section-meta">Tahun {{ $record->tahun }}</span>
                </div>

                <div class="babang-indeks-dim-grid">
                    @foreach ($dimensiItems as $dim)
                        <article class="babang-indeks-dim-card">
                            <div class="babang-indeks-dim-top">
                                <span class="babang-indeks-dim-icon" style="background-color: {{ $dim['color'] }}18; color: {{ $dim['color'] }};">
                                    <i class="fas {{ $dim['icon'] }}"></i>
                                </span>
                                <span class="babang-indeks-dim-score" style="color: {{ $dim['color'] }};">
                                    {{ number_format($dim['score'], 2, ',', '.') }}
                                </span>
                            </div>
                            <h3 class="babang-indeks-dim-name">{{ $dim['label'] }}</h3>
                            <div class="babang-indeks-bar-track" role="progressbar" aria-label="Skor {{ $dim['label'] }}" aria-valuenow="{{ $dim['score'] }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="babang-indeks-bar-fill" style="width: {{ min(100, max(0, $dim['score'])) }}%; background-color: {{ $dim['color'] }};"></div>
                            </div>
                            <p class="babang-indeks-dim-desc">{{ $dim['desc'] }}</p>
                        </article>
                    @endforeach
                </div>
            </section>

            @if ($riwayat->count() > 1)
                <section class="babang-indeks-section">
                    <div class="babang-indeks-section-head">
                        <h2 class="babang-indeks-section-title">Perbandingan Riwayat Tahunan</h2>
                        <span class="babang-indeks-section-meta">{{ $riwayat->count() }} Tahun Tercatat</span>
                    </div>
                    <div class="babang-indeks-table-wrap">
                        <table class="babang-indeks-table">
                            <thead>
                                <tr>
                                    <th>Tahun</th>
                                    <th>Layanan Dasar</th>
                                    <th>Sosial</th>
                                    <th>Ekonomi</th>
                                    <th>Lingkungan</th>
                                    <th>Aksesibilitas</th>
                                    <th>Tata Kelola</th>
                                    <th>Skor Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($riwayat as $row)
                                    <tr class="{{ (int) $row->tahun === (int) $record->tahun ? 'is-current' : '' }}">
                                        <td>
                                            <a href="{{ site_url('indeks-desa/' . $row->tahun) }}"><strong>{{ $row->tahun }}</strong></a>
                                        </td>
                                        <td>{{ number_format((float) $row->skor_layanan_dasar, 2, ',', '.') }}</td>
                                        <td>{{ number_format((float) $row->skor_sosial, 2, ',', '.') }}</td>
                                        <td>{{ number_format((float) $row->skor_ekonomi, 2, ',', '.') }}</td>
                                        <td>{{ number_format((float) $row->skor_lingkungan, 2, ',', '.') }}</td>
                                        <td>{{ number_format((float) $row->skor_aksesibilitas, 2, ',', '.') }}</td>
                                        <td>{{ number_format((float) $row->skor_tata_kelola, 2, ',', '.') }}</td>
                                        <td><strong>{{ number_format((float) $row->skor_total, 2, ',', '.') }}</strong></td>
                                        <td>
                                            <span class="babang-indeks-status-badge status-{{ \App\Models\IndeksDesa::statusSlug($row->status_desa) }}">
                                                {{ $row->status_desa }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
        @else
            <section class="babang-indeks-empty">
                <div class="babang-indeks-empty-icon"><i class="fas fa-chart-bar"></i></div>
                <h2>Data Indeks Desa Tahun {{ $tahun }} Belum Tersedia</h2>
                <p>
                    Data skor 6 Dimensi Indeks Desa untuk tahun {{ $tahun }} belum dipublikasikan oleh Operator Desa.
                    @if ($riwayat->isNotEmpty())
                        Silakan pilih tahun penilaian lain yang tersedia di atas.
                    @else
                        Operator Desa dapat menginput rekap resmi dari portal Kemendesa melalui Panel Admin Desa.
                    @endif
                </p>
                <div class="babang-indeks-empty-actions">
                    <a href="https://id.kemendesa.go.id/" target="_blank" rel="noopener noreferrer" class="babang-indeks-source-btn">
                        <i class="fas fa-external-link-alt"></i>
                        <span>Lihat Portal Resmi id.kemendesa.go.id</span>
                    </a>
                </div>
            </section>
        @endif
    </div>
@endsection

@if ($record)
    @push('scripts')
        <script type="text/javascript">
            $(document).ready(function() {
                if (typeof Highcharts === 'undefined') {
                    return;
                }

                var dimensiData = @json($dimensiItems);

                Highcharts.chart('babangIndeksChart', {
                    chart: {
                        type: 'column',
                        backgroundColor: 'transparent',
                        style: {
                            fontFamily: "'Plus Jakarta Sans', system-ui, -apple-system, sans-serif"
                        }
                    },
                    title: {
                        text: null
                    },
                    xAxis: {
                        categories: dimensiData.map(function(item) { return item.short; }),
                        crosshair: true,
                        labels: {
                            style: {
                                color: '#334155',
                                fontSize: '12px',
                                fontWeight: '600'
                            }
                        }
                    },
                    yAxis: {
                        min: 0,
                        max: 100,
                        gridLineColor: '#e2e8f0',
                        title: {
                            text: 'Skor (0 – 100)',
                            style: {
                                color: '#64748b',
                                fontWeight: '600'
                            }
                        }
                    },
                    legend: {
                        enabled: false
                    },
                    tooltip: {
                        headerFormat: '<span style="font-size:12px;font-weight:700">{point.key}</span><br/>',
                        pointFormat: 'Skor Dimensi: <b>{point.y:.2f}</b> / 100'
                    },
                    plotOptions: {
                        column: {
                            borderRadius: 6,
                            borderWidth: 0,
                            dataLabels: {
                                enabled: true,
                                format: '{point.y:.2f}',
                                style: {
                                    color: '#0f172a',
                                    fontSize: '11px',
                                    fontWeight: '700',
                                    textOutline: 'none'
                                }
                            }
                        }
                    },
                    credits: {
                        enabled: false
                    },
                    series: [{
                        name: 'Skor Dimensi',
                        data: dimensiData.map(function(item) {
                            return {
                                y: Number(item.score),
                                color: item.color
                            };
                        })
                    }]
                });
            });
        </script>
    @endpush
@endif
