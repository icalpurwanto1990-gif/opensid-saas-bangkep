@php
    $isSdgsActive = session('navigasi') === 'sdgs';
@endphp
<div class="row">
    <a href="{{ ci_route('status_desa.navigasi', 'idm') }}">
        <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="info-box bg-blue radius" style="{{ ! $isSdgsActive ? 'box-shadow: 0 0 0 3px rgba(60, 141, 188, 0.35);' : 'opacity: 0.85;' }}">
                <span class="info-box-icon"><i class="fa fa-bar-chart-o fa-nav"></i></span>
                <div class="info-box-content" style="padding-top: 16px;">
                    <span class="info-box-number" style="font-size: 18px;">INDEKS DESA</span>
                    <span class="info-box-text" style="text-transform: none; opacity: 0.92;">6 Dimensi Kemendesa (Pengganti IDM)</span>
                </div>
            </div>
        </div>
    </a>
    <a href="{{ ci_route('status_desa.navigasi', 'sdgs') }}">
        <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="info-box bg-green radius" style="{{ $isSdgsActive ? 'box-shadow: 0 0 0 3px rgba(0, 166, 90, 0.35);' : 'opacity: 0.85;' }}">
                <span class="info-box-icon"><i class="fa fa-recycle fa-nav"></i></span>
                <div class="info-box-content" style="padding-top: 16px;">
                    <span class="info-box-number" style="font-size: 18px;">SDGs DESA</span>
                    <span class="info-box-text" style="text-transform: none; opacity: 0.92;">18 Tujuan Pembangunan Berkelanjutan</span>
                </div>
            </div>
        </div>
    </a>
</div>
