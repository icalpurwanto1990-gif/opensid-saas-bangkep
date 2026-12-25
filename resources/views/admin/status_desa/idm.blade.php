@extends('admin.layouts.index')

@push('css')
    <style>
        .radius {
            border-radius: 6px;
        }

        .small-box {
            border-radius: 6px;
            padding-bottom: 18px;
        }

        .small-box .icon {
            top: -4px;
        }

        .small-box:hover {
            transform: scale(1.01);
            transition: 0.25s;
        }

        .indeks-dim-progress {
            margin-bottom: 10px;
        }

        .indeks-dim-progress .progress {
            height: 10px;
            margin-bottom: 0;
            border-radius: 999px;
            background-color: #eef2f7;
        }

        .indeks-dim-progress .progress-bar {
            border-radius: 999px;
        }

        .indeks-dim-label {
            display: flex;
            justify-content: space-between;
            font-size: 12.5px;
            margin-bottom: 4px;
        }

        .indeks-callout {
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .indeks-action-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            justify-content: space-between;
        }

        .indeks-form-section-title {
            font-size: 14px;
            font-weight: 700;
            color: #1f2937;
            margin: 10px 0 12px;
            padding-bottom: 6px;
            border-bottom: 1px solid #e5e7eb;
        }
    </style>
@endpush

@section('title')
    <h1>
        Status Indeks Desa (6 Dimensi)
    </h1>
@endsection

@section('breadcrumb')
    <li class="active">Status Indeks Desa</li>
@endsection

@section('content')

    @include('admin.layouts.components.notifikasi')

    @include('admin.status_desa.navigasi')

    <div class="callout callout-info indeks-callout">
        <h4 style="margin-top: 0;"><i class="fa fa-info-circle"></i> Pembaruan Standar Kemendesa PDTT: IDM &rarr; Indeks Desa (6 Dimensi)</h4>
        <p style="margin-bottom: 8px;">
            API lama <code>idm.kemendesa.go.id</code> (3 dimensi) telah dihentikan oleh Kementerian Desa PDTT dan digantikan oleh portal resmi
            <strong>Indeks Desa (6 Dimensi)</strong> pada <strong>id.kemendesa.go.id</strong>.
            Operator Desa dapat memperbarui skor 6 dimensi pada formulir di bawah berdasarkan rekap resmi dari portal Kemendesa agar langsung tampil di website publik desa.
        </p>
        <div>
            <a href="https://id.kemendesa.go.id/" target="_blank" rel="noopener noreferrer" class="btn btn-default btn-xs" style="color: #0b2c3d; font-weight: 600;">
                <i class="fa fa-external-link"></i> Buka Portal id.kemendesa.go.id
            </a>
            <a href="{{ site_url('indeks-desa/' . $tahun) }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-xs" style="margin-left: 6px;">
                <i class="fa fa-globe"></i> Lihat Halaman Publik (/indeks-desa/{{ $tahun }})
            </a>
        </div>
    </div>

    <div class="box box-info">
        <div class="box-header with-border">
            <div class="indeks-action-bar">
                {!! form_open(ci_route('status_desa'), 'class="form-inline" id="mainform" name="mainform"') !!}
                    <label for="pilih_tahun" style="margin-right: 6px;">Tahun Penilaian:</label>
                    <select id="pilih_tahun" class="form-control input-sm" name="tahun" onchange="$('#mainform').submit()">
                        @foreach ($tahunOptions as $thn)
                            <option value="{{ $thn }}" @selected((int) $tahun === (int) $thn)>{{ $thn }}</option>
                        @endforeach
                    </select>
                </form>

                <div>
                    @if ($record)
                        <span class="label {{ $record->is_demo ? 'label-warning' : 'label-success' }}" style="font-size: 12px; padding: 5px 10px;">
                            <i class="fa {{ $record->is_demo ? 'fa-flask' : 'fa-check-circle' }}"></i>
                            {{ $record->is_demo ? 'Data Simulasi Awal (Belum Diperbarui Operator)' : 'Data Resmi Tersimpan' }}
                        </span>
                    @else
                        <span class="label label-default" style="font-size: 12px; padding: 5px 10px;">
                            <i class="fa fa-clock-o"></i> Belum Ada Data Tahun {{ $tahun }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="box-body">
            @if ($record && $record->is_demo)
                <div class="alert alert-warning">
                    <i class="fa fa-exclamation-triangle"></i>
                    <strong>Perhatian Operator Desa:</strong> Data tahun <strong>{{ $tahun }}</strong> saat ini masih memakai <em>data simulasi awal</em> untuk keperluan pratinjau tampilan publik.
                    Silakan masukkan angka resmi dari <strong>id.kemendesa.go.id</strong> pada formulir di bawah lalu klik <strong>Simpan Data Indeks Desa</strong>.
                </div>
            @endif

            @if ($record)
                @php
                    $dimensiItems = $record->dimensiValues();
                    $targetLabel = $record->target_status ?: \App\Models\IndeksDesa::targetBerikutnya($record->status_desa);
                @endphp

                <div class="row">
                    <div class="col-lg-3 col-sm-6 col-xs-12">
                        <div class="small-box bg-aqua radius">
                            <div class="inner">
                                <h3>{{ number_format((float) $record->skor_total, 2, ',', '.') }}</h3>
                                <p>SKOR INDEKS DESA (0–100)</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-stats-bars"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6 col-xs-12">
                        <div class="small-box bg-yellow radius">
                            <div class="inner">
                                <h3 style="font-size: 24px;">{{ $record->status_desa }}</h3>
                                <p>STATUS KEMANDIRIAN</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-ios-pulse-strong"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6 col-xs-12">
                        <div class="small-box bg-green radius">
                            <div class="inner">
                                <h3 style="font-size: 24px;">{{ $targetLabel }}</h3>
                                <p>TARGET STATUS BERIKUTNYA</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-arrow-graph-up-right"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6 col-xs-12">
                        <div class="small-box bg-purple radius">
                            <div class="inner">
                                <h3>{{ $record->tahun }}</h3>
                                <p>TAHUN PENILAIAN</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-calendar"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6 col-xs-12">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover">
                                <tbody>
                                    <tr>
                                        <td width="35%"><strong>PROVINSI</strong></td>
                                        <td width="1">:</td>
                                        <td>{{ $identitasDesa->nama_propinsi ?? ($desa['nama_propinsi'] ?? 'Sulawesi Tengah') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>KABUPATEN</strong></td>
                                        <td>:</td>
                                        <td>{{ $identitasDesa->nama_kabupaten ?? ($desa['nama_kabupaten'] ?? 'Banggai Kepulauan') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ strtoupper(setting('sebutan_kecamatan')) }}</strong></td>
                                        <td>:</td>
                                        <td>{{ $identitasDesa->nama_kecamatan ?? ($desa['nama_kecamatan'] ?? 'Bulagi Selatan') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ strtoupper(setting('sebutan_desa')) }}</strong></td>
                                        <td>:</td>
                                        <td>{{ $identitasDesa->nama_desa ?? ($desa['nama_desa'] ?? 'Babang') }} (Kode: {{ $identitasDesa->kode_desa ?? ($desa['kode_desa'] ?? '7207092015') }})</td>
                                    </tr>
                                    <tr>
                                        <td><strong>NOMOR SK / BERITA ACARA</strong></td>
                                        <td>:</td>
                                        <td>{{ $record->nomor_sk ?: '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        @foreach ($dimensiItems as $dim)
                            <div class="indeks-dim-progress">
                                <div class="indeks-dim-label">
                                    <span><i class="fa {{ $dim['icon'] }}" style="color: {{ $dim['color'] }}; width: 16px;"></i> <strong>{{ $dim['label'] }}</strong></span>
                                    <span><strong>{{ number_format($dim['score'], 2, ',', '.') }}</strong> / 100</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" aria-valuenow="{{ $dim['score'] }}" aria-valuemin="0" aria-valuemax="100" style="width: {{ min(100, max(0, $dim['score'])) }}%; background-color: {{ $dim['color'] }};"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="col-lg-6 col-xs-12">
                        <figure class="highcharts-figure">
                            <div id="container-indeks-desa" style="min-height: 360px;"></div>
                        </figure>
                    </div>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i>
                    Belum ada data Indeks Desa tersimpan untuk tahun <strong>{{ $tahun }}</strong>.
                    @if (can('u'))
                        Silakan lengkapi formulir 6 Dimensi Indeks Desa di bawah untuk menyimpan dan mempublikasikan data tahun {{ $tahun }}.
                    @endif
                </div>
            @endif
        </div>
    </div>

    @if (can('u'))
        <div class="box box-success">
            <div class="box-header with-border">
                <h3 class="box-title">
                    <i class="fa fa-edit"></i>
                    {{ $record ? 'Perbarui Data Indeks Desa Tahun ' . $tahun : 'Input Data Indeks Desa Tahun ' . $tahun }}
                </h3>
            </div>
            {!! form_open(ci_route('status_desa.simpan_indeks'), 'id="form-indeks-desa"') !!}
            <div class="box-body">
                <input type="hidden" name="tahun" value="{{ $tahun }}">

                <div class="indeks-form-section-title">1. Skor 6 Dimensi Indeks Desa (Skala 0 – 100)</div>
                <div class="row">
                    @foreach ($dimensiMeta as $meta)
                        @php
                            $colName = $meta['column'];
                            $val = $record ? number_format((float) $record->{$colName}, 2, '.', '') : '';
                        @endphp
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="input_{{ $colName }}">
                                    <i class="fa {{ $meta['icon'] }}" style="color: {{ $meta['color'] }};"></i>
                                    {{ $meta['label'] }} <span class="text-red">*</span>
                                </label>
                                <input
                                    type="number"
                                    id="input_{{ $colName }}"
                                    name="{{ $colName }}"
                                    class="form-control input-dimensi-indeks"
                                    min="0"
                                    max="100"
                                    step="0.01"
                                    required
                                    placeholder="0.00 - 100.00"
                                    value="{{ $val }}"
                                >
                                <small class="help-block" style="margin-bottom: 0;">{{ $meta['desc'] }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="indeks-form-section-title">2. Rekap Skor Total, Status Kemandirian &amp; Rujukan Penetapan</div>
                <div class="row">
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="input_skor_total">Skor Total Indeks Desa (0 – 100)</label>
                            <div class="input-group">
                                <input
                                    type="number"
                                    id="input_skor_total"
                                    name="skor_total"
                                    class="form-control"
                                    min="0"
                                    max="100"
                                    step="0.01"
                                    placeholder="Otomatis rata-rata 6 dimensi"
                                    value="{{ $record ? number_format((float) $record->skor_total, 2, '.', '') : '' }}"
                                >
                                <span class="input-group-btn">
                                    <button type="button" id="btn-hitung-otomatis" class="btn btn-info" title="Hitung otomatis rata-rata 6 dimensi dan tentukan status">
                                        <i class="fa fa-calculator"></i> Hitung Otomatis
                                    </button>
                                </span>
                            </div>
                            <small class="help-block">Kosongkan atau klik <em>Hitung Otomatis</em> untuk memakai rata-rata 6 dimensi; boleh diisi angka penetapan resmi jika memakai bobot Kemendesa.</small>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="input_status_desa">Status Kemandirian Desa <span class="text-red">*</span></label>
                            <select id="input_status_desa" name="status_desa" class="form-control" required>
                                @foreach ($statusList as $st)
                                    <option value="{{ $st }}" @selected(($record->status_desa ?? 'Desa Berkembang') === $st)>{{ $st }}</option>
                                @endforeach
                            </select>
                            <small class="help-block">Mandiri &ge; 80 | Maju &ge; 70 | Berkembang &ge; 60 | Tertinggal &ge; 50 | Sangat Tertinggal &lt; 50.</small>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-12 col-xs-12">
                        <div class="form-group">
                            <label for="input_target_status">Target Status Berikutnya</label>
                            <input
                                type="text"
                                id="input_target_status"
                                name="target_status"
                                class="form-control"
                                maxlength="60"
                                placeholder="Otomatis mengikuti status desa"
                                value="{{ $record->target_status ?? '' }}"
                            >
                            <small class="help-block">Contoh: Desa Mandiri atau Pertahankan Mandiri.</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-xs-12">
                        <div class="form-group">
                            <label for="input_nomor_sk">Nomor SK / Berita Acara Penetapan (Opsional)</label>
                            <input
                                type="text"
                                id="input_nomor_sk"
                                name="nomor_sk"
                                class="form-control"
                                maxlength="150"
                                placeholder="Contoh: BA-ID/7207092015/2026"
                                value="{{ $record->nomor_sk ?? '' }}"
                            >
                        </div>
                    </div>

                    <div class="col-md-6 col-xs-12">
                        <div class="form-group">
                            <label for="input_sumber_url">Tautan Rujukan Resmi</label>
                            <input
                                type="url"
                                id="input_sumber_url"
                                name="sumber_url"
                                class="form-control"
                                maxlength="255"
                                placeholder="https://id.kemendesa.go.id/"
                                value="{{ $record->sumber_url ?? \App\Models\IndeksDesa::DEFAULT_SUMBER_URL }}"
                            >
                        </div>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="input_catatan">Catatan / Ringkasan Rekomendasi Capaian (Opsional)</label>
                    <textarea
                        id="input_catatan"
                        name="catatan"
                        class="form-control"
                        rows="3"
                        maxlength="2000"
                        placeholder="Ringkasan capaian indikator atau prioritas peningkatan skor tahun berikutnya..."
                    >{{ $record->catatan ?? '' }}</textarea>
                </div>
            </div>

            <div class="box-footer">
                <button type="submit" class="btn btn-social btn-success btn-sm">
                    <i class="fa fa-save"></i> Simpan Data Indeks Desa {{ $tahun }}
                </button>
                <a href="{{ site_url('indeks-desa/' . $tahun) }}" target="_blank" rel="noopener noreferrer" class="btn btn-social btn-default btn-sm pull-right">
                    <i class="fa fa-external-link"></i> Pratinjau Halaman Publik
                </a>
            </div>
            </form>
        </div>
    @endif

    <div class="box box-default">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-history"></i> Riwayat Indeks Desa Tersimpan</h3>
        </div>
        <div class="box-body">
            @if ($riwayat->isEmpty())
                <p class="text-muted" style="margin-bottom: 0;">Belum ada riwayat Indeks Desa yang tersimpan di database.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="bg-gray color-palette">
                            <tr>
                                <th class="text-center">Tahun</th>
                                <th class="text-right">Layanan Dasar</th>
                                <th class="text-right">Sosial</th>
                                <th class="text-right">Ekonomi</th>
                                <th class="text-right">Lingkungan</th>
                                <th class="text-right">Aksesibilitas</th>
                                <th class="text-right">Tata Kelola</th>
                                <th class="text-right">Skor Total</th>
                                <th>Status Desa</th>
                                <th class="text-center">Tipe</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($riwayat as $row)
                                <tr class="{{ (int) $row->tahun === (int) $tahun ? 'info' : '' }}">
                                    <td class="text-center"><strong>{{ $row->tahun }}</strong></td>
                                    <td class="text-right">{{ number_format((float) $row->skor_layanan_dasar, 2, ',', '.') }}</td>
                                    <td class="text-right">{{ number_format((float) $row->skor_sosial, 2, ',', '.') }}</td>
                                    <td class="text-right">{{ number_format((float) $row->skor_ekonomi, 2, ',', '.') }}</td>
                                    <td class="text-right">{{ number_format((float) $row->skor_lingkungan, 2, ',', '.') }}</td>
                                    <td class="text-right">{{ number_format((float) $row->skor_aksesibilitas, 2, ',', '.') }}</td>
                                    <td class="text-right">{{ number_format((float) $row->skor_tata_kelola, 2, ',', '.') }}</td>
                                    <td class="text-right"><strong>{{ number_format((float) $row->skor_total, 2, ',', '.') }}</strong></td>
                                    <td>{{ $row->status_desa }}</td>
                                    <td class="text-center">
                                        @if ($row->is_demo)
                                            <span class="label label-warning">Simulasi</span>
                                        @else
                                            <span class="label label-success">Resmi</span>
                                        @endif
                                    </td>
                                    <td class="text-center" style="white-space: nowrap;">
                                        <a href="{{ ci_route('status_desa') . '?tahun=' . $row->tahun }}" class="btn btn-warning btn-xs" title="Kelola / Edit Tahun {{ $row->tahun }}">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <a href="{{ site_url('indeks-desa/' . $row->tahun) }}" target="_blank" rel="noopener noreferrer" class="btn btn-info btn-xs" title="Lihat Publik">
                                            <i class="fa fa-globe"></i>
                                        </a>
                                        @if (can('h'))
                                            {!! form_open(ci_route('status_desa.hapus_indeks', $row->tahun), 'style="display:inline;" onsubmit="return confirm(\'Hapus data Indeks Desa tahun ' . (int) $row->tahun . '?\')"') !!}
                                                <button type="submit" class="btn btn-danger btn-xs" title="Hapus Tahun {{ $row->tahun }}">
                                                    <i class="fa fa-trash-o"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

@endsection

@if ($record)
    @include('admin.layouts.components.asset_highcharts')
@endif

@push('scripts')
    <script>
        $(document).ready(function() {
            function klasifikasiStatus(skor) {
                if (skor >= 80) return { status: 'Desa Mandiri', target: 'Pertahankan Mandiri' };
                if (skor >= 70) return { status: 'Desa Maju', target: 'Desa Mandiri' };
                if (skor >= 60) return { status: 'Desa Berkembang', target: 'Desa Maju' };
                if (skor >= 50) return { status: 'Desa Tertinggal', target: 'Desa Berkembang' };
                return { status: 'Desa Sangat Tertinggal', target: 'Desa Tertinggal' };
            }

            $('#btn-hitung-otomatis').on('click', function() {
                var sum = 0;
                var count = 0;
                $('.input-dimensi-indeks').each(function() {
                    var v = parseFloat(($(this).val() || '').toString().replace(',', '.'));
                    if (!isNaN(v)) {
                        sum += Math.max(0, Math.min(100, v));
                        count++;
                    }
                });

                if (count === 0) {
                    return;
                }

                var avg = Math.round((sum / count) * 100) / 100;
                var klas = klasifikasiStatus(avg);

                $('#input_skor_total').val(avg.toFixed(2));
                $('#input_status_desa').val(klas.status);
                $('#input_target_status').val(klas.target);
            });

            @if ($record)
                var dimensiData = @json($record->dimensiValues());
                Highcharts.chart('container-indeks-desa', {
                    chart: {
                        type: 'column',
                        backgroundColor: 'transparent'
                    },
                    title: {
                        text: 'Skor 6 Dimensi Indeks Desa {{ (int) $record->tahun }}'
                    },
                    subtitle: {
                        text: 'Skala 0 – 100 | Skor Total: {{ number_format((float) $record->skor_total, 2, ",", ".") }} ({{ $record->status_desa }})'
                    },
                    xAxis: {
                        categories: dimensiData.map(function(d) { return d.short; }),
                        crosshair: true
                    },
                    yAxis: {
                        min: 0,
                        max: 100,
                        title: {
                            text: 'Skor Dimensi'
                        }
                    },
                    legend: {
                        enabled: false
                    },
                    tooltip: {
                        pointFormat: 'Skor: <b>{point.y:.2f}</b> / 100'
                    },
                    plotOptions: {
                        column: {
                            borderRadius: 5,
                            dataLabels: {
                                enabled: true,
                                format: '{point.y:.2f}'
                            }
                        }
                    },
                    credits: {
                        enabled: false
                    },
                    series: [{
                        name: 'Skor Dimensi',
                        data: dimensiData.map(function(d) {
                            return { y: Number(d.score), color: d.color };
                        })
                    }]
                });
            @endif
        });
    </script>
@endpush
