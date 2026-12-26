@extends('admin.layouts.index')

@push('css')
    <style>
        .catatan-scroll {
            height: 400px;
            overflow-y: scroll;
        }

        @media (max-width: 576px) {
            .komunikasi-opendk {
                display: none !important;
            }
        }
    </style>
@endpush

@section('title')
    <h1>
        Dashboard Admin {{ ucwords(setting('sebutan_desa') . ' ' . ($desa['nama_desa'] ?? 'Babang')) }}
    </h1>
@endsection

@section('breadcrumb')
    <li class="active">Dashboard</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    @php
        $namaDesa = ucwords((string) ($desa['nama_desa'] ?? 'Babang'));
        $namaKec = ucwords((string) ($desa['nama_kecamatan'] ?? 'Bulagi Selatan'));
        $namaKab = ucwords((string) ($desa['nama_kabupaten'] ?? 'Banggai Kepulauan'));
    @endphp

    <!-- Coastal Welcome & Quick Actions Banner -->
    <div class="babang-dash-hero">
        <div>
            <span class="babang-dash-eyebrow">
                <i class="fa fa-shield"></i>
                PANEL ADMINISTRASI PEMERINTAH DESA
            </span>
            <h2 class="babang-dash-title">Selamat Datang di Dashboard {{ ucwords(setting('sebutan_desa')) }} {{ $namaDesa }}</h2>
            <p class="babang-dash-sub">
                Kec. {{ $namaKec }}, Kab. {{ $namaKab }} &bull; Portal Publik:
                <a href="{{ site_url('/') }}" target="_blank" rel="noopener noreferrer" style="color: #fde68a; text-decoration: underline;">{{ site_url('/') }}</a>
            </p>
        </div>

        <div class="babang-dash-actions">
            <a href="{{ site_url('/') }}" target="_blank" rel="noopener noreferrer" class="babang-dash-btn is-gold">
                <i class="fa fa-globe"></i> Lihat Website
            </a>
            @if (can('b', 'artikel'))
                <a href="{{ ci_route('web') }}" class="babang-dash-btn is-glass">
                    <i class="fa fa-newspaper-o"></i> Kelola Berita
                </a>
            @endif
            @if (can('b', 'status-desa'))
                <a href="{{ ci_route('status_desa') }}" class="babang-dash-btn is-glass">
                    <i class="fa fa-bar-chart"></i> Indeks Desa
                </a>
            @endif
            @if (can('b', 'menu'))
                <a href="{{ ci_route('menu') }}" class="babang-dash-btn is-glass">
                    <i class="fa fa-bars"></i> Menu Web
                </a>
            @endif
            @if (can('b', 'identitas-desa'))
                <a href="{{ ci_route('identitas_desa') }}" class="babang-dash-btn is-glass">
                    <i class="fa fa-id-card-o"></i> Identitas Desa
                </a>
            @endif
        </div>
    </div>

    <!-- Ringkasan Status Indeks Desa (6 Dimensi) -->
    @if (can('b', 'status-desa'))
        <div class="babang-dash-indeks-box">
            <div class="babang-dash-indeks-head">
                <div>
                    <h3 class="babang-dash-indeks-title">
                        <i class="fa fa-line-chart" style="color: #0e7490; margin-right: 6px;"></i>
                        Status Indeks Desa (6 Dimensi Kemendesa)
                        @if (! empty($indeksDesa))
                            <span class="label {{ $indeksDesa->is_demo ? 'label-warning' : 'label-success' }}" style="margin-left: 6px; font-size: 11px;">
                                {{ $indeksDesa->is_demo ? 'Simulasi Awal' : 'Data Resmi' }}
                            </span>
                        @endif
                    </h3>
                    @if (! empty($indeksDesa))
                        <small class="text-muted">
                            Tahun <strong>{{ $indeksDesa->tahun }}</strong> &bull;
                            Skor Total: <strong>{{ number_format((float) $indeksDesa->skor_total, 2, ',', '.') }} / 100</strong> &bull;
                            Status: <strong>{{ $indeksDesa->status_desa }}</strong>
                        </small>
                    @else
                        <small class="text-muted">Belum ada data 6 Dimensi Indeks Desa yang tersimpan.</small>
                    @endif
                </div>
                <div>
                    <a href="{{ ci_route('status_desa') }}" class="btn btn-sm btn-info">
                        <i class="fa fa-edit"></i> {{ ! empty($indeksDesa) && $indeksDesa->is_demo ? 'Perbarui Skor Resmi' : 'Kelola Indeks Desa' }}
                    </a>
                    <a href="{{ site_url('indeks-desa') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-default">
                        <i class="fa fa-external-link"></i> Halaman Publik
                    </a>
                </div>
            </div>

            @if (! empty($indeksDesa))
                <div class="babang-dash-indeks-pills">
                    @foreach ($indeksDesa->dimensiValues() as $dim)
                        <div class="babang-dash-dim-pill">
                            <i class="fa {{ $dim['icon'] }}" style="color: {{ $dim['color'] }}; margin-right: 4px;"></i>
                            {{ $dim['short'] }}: <strong>{{ number_format($dim['score'], 2, ',', '.') }}</strong>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <!-- Shortcut Statistik Kependudukan & Administrasi -->
    <div class="row">
        @foreach ($shortcut as $sc)
            @can("{$sc['akses']}:baca")
                <div class="col-lg-3 col-sm-6 col-xs-12">
                    <div class="small-box" style="background-color: {!! $sc['warna'] !!}; border-radius: 8px;">
                        <div class="inner">
                            <h3 class="text-white">{{ $sc['count'] ?? '0' }}</h3>
                            <p class="text-white">{{ SebutanDesa($sc['judul']) }}</p>
                        </div>
                        <div class="icon">
                            <i class="faa {!! $sc['icon'] !!}"></i>
                        </div>
                        <a href="{{ ci_route($sc['link'] ?? '#') }}" class="small-box-footer text-white" style="border-radius: 0 0 8px 8px;">
                            Lihat Detail <i class="fa fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            @endcan
        @endforeach
    </div>
@endsection
