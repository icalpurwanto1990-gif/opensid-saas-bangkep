@php
    $jmlUmkmkuAktif = 0;
    $jmlUmkmkuTotal = 0;
    try {
        \App\Models\UmkmEksternal::ensureTableExists();
        $jmlUmkmkuTotal = \App\Models\UmkmEksternal::count();
        $jmlUmkmkuAktif = \App\Models\UmkmEksternal::active()->count();
    } catch (\Throwable $e) {
        // Abaikan bila tabel belum siap
    }
@endphp
<div class="row">
    <a href="{{ ci_route('lapak_admin/produk') }}">
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box bg-aqua">
                <span class="info-box-icon"><i class="fa fa-cubes fa-nav"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">PRODUK</span>
                    <span class="info-box-number">{{ $jml_produk['aktif'] }}</span>

                    <div class="progress">
                        <div class="progress-bar" style="width: {{ persen3($jml_produk['aktif'], $jml_produk['total']) }}"></div>
                    </div>
                    <span class="progress-description">Total : <b>{{ $jml_produk['total'] }}</b></span>
                </div>
            </div>
        </div>
    </a>
    <a href="{{ ci_route('lapak_admin/pelapak') }}">
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box bg-green">
                <span class="info-box-icon"><i class="fa fa-users fa-nav"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">PELAPAK</span>
                    <span class="info-box-number">{{ $jml_pelapak['aktif'] }}</span>

                    <div class="progress">
                        <div class="progress-bar" style="width: {{ persen3($jml_pelapak['aktif'], $jml_pelapak['total']) }}"></div>
                    </div>
                    <span class="progress-description">Total : <b>{{ $jml_pelapak['total'] }}</b></span>
                </div>
            </div>
        </div>
    </a>
    <a href="{{ ci_route('lapak_admin/kategori') }}">
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box bg-yellow">
                <span class="info-box-icon"><i class="fa fa-tags fa-nav"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">KATEGORI</span>
                    <span class="info-box-number">{{ $jml_kategori['aktif'] }}</span>

                    <div class="progress">
                        <div class="progress-bar" style="width: {{ persen3($jml_kategori['aktif'], $jml_kategori['total']) }}"></div>
                    </div>
                    <span class="progress-description">Total : <b>{{ $jml_kategori['total'] }}</b></span>
                </div>
            </div>
        </div>
    </a>
    <a href="{{ ci_route('lapak_admin/integrasi_umkmku') }}">
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box bg-navy">
                <span class="info-box-icon"><i class="fa fa-exchange fa-nav"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">UMKMKU.ONLINE</span>
                    <span class="info-box-number">{{ $jmlUmkmkuAktif }}</span>

                    <div class="progress">
                        <div class="progress-bar" style="width: {{ persen3($jmlUmkmkuAktif, $jmlUmkmkuTotal) }}"></div>
                    </div>
                    <span class="progress-description">Mitra : <b>{{ $jmlUmkmkuTotal }}</b></span>
                </div>
            </div>
        </div>
    </a>
</div>
