@extends('admin.layouts.index')

@section('title')
    <h1>Pengaturan Slider Besar</h1>
@endsection

@section('breadcrumb')
    <li class="active">Pengaturan Slider Besar</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    <div class="callout callout-info">
        <h4 style="margin-top: 0;"><i class="fa fa-picture-o"></i> Pengaturan Hero Banner Slider Beranda Desa Babang</h4>
        <p style="margin-bottom: 8px;">
            Tema aktif <strong>Desa Babang (babang-gov v3.1)</strong> kini terhubung langsung dengan pengaturan Slider di halaman ini sebagai <strong>Hero Banner Slider Full-Bleed</strong> pada halaman Beranda:
        </p>
        <ul style="margin-bottom: 10px; padding-left: 18px;">
            <li><strong>Album Galeri (Disarankan untuk Banner Khusus):</strong> Buat album foto di <em>Admin Web &rarr; Galeri</em>, unggah beberapa foto banner desa (<code>.jpg/.png/.webp</code> atau URL, resolusi rekomendasi 1600&times;900 px), aktifkan ikon <em>Tampilkan di Slider</em> pada album tersebut, lalu pilih <strong>Album Galeri</strong> di bawah ini &amp; klik <strong>Simpan</strong>.</li>
            <li><strong>Artikel Terbaru / Pilihan:</strong> Foto sampul berita otomatis menjadi slide Hero lengkap dengan tautan cepat ke artikel terkait.</li>
            <li><strong>Fallback Otomatis:</strong> Jika slider belum memiliki foto, Beranda otomatis memakai <em>Latar Website</em> (<em>Pengaturan &rarr; Aplikasi</em>) atau foto pesisir Desa Babang bawaan.</li>
        </ul>
        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
            <a href="{{ ci_route('gallery') }}" class="btn btn-sm btn-primary" style="text-decoration: none;">
                <i class="fa fa-photo"></i> Kelola Album Galeri Slider
            </a>
            <a href="{{ ci_route('setting') }}" class="btn btn-sm btn-default" style="color: #0b2c3d; text-decoration: none;">
                <i class="fa fa-image"></i> Ganti Latar Website Tunggal
            </a>
            @php $activeThemeId = function_exists('theme_active') ? (theme_active()?->id ?? null) : null; @endphp
            <a href="{{ $activeThemeId ? site_url('theme/pengaturan/' . $activeThemeId) : ci_route('theme') }}" class="btn btn-sm btn-success" style="text-decoration: none;">
                <i class="fa fa-sliders"></i> Kustomisasi 3 Keunggulan Beranda
            </a>
        </div>
    </div>

    <form id="mainform" action="{{ ci_route('slider.update') }}" method="POST" class="form-horizontal">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-info">
                    <div class="box-header with-border">
                        Pilih sumber gambar untuk ditampilkan di slider besar:
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div data-toggle="buttons">
                                <div class="col-sm-12">
                                    <div class="radio">
                                        <label data-toggle="tooltip" title="{{ setting('jumlah_gambar_slider') ?? 10 }} gambar utama artikel terbaru" data-placement="bottom" class="btn btn-info btn-sm col-xs-12 col-md-4 col-lg-3 @active(setting('sumber_gambar_slider') == '1')">
                                            <input
                                                id="sumber1"
                                                type="radio"
                                                name="pilihan_sumber"
                                                class="hidden"
                                                type="radio"
                                                value="1"
                                                @checked(setting('sumber_gambar_slider') == '1')
                                                autocomplete="off"
                                            > Artikel Terbaru
                                        </label>
                                        <label class="control-label row"> {{ setting('jumlah_gambar_slider') ?? 10 }} gambar utama artikel terbaru</label>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="radio">
                                        <label data-toggle="tooltip" title="{{ setting('jumlah_gambar_slider') ?? 10 }} gambar utama artikel terbaru yang masuk ke slider atas" data-placement="bottom" class="btn btn-info btn-sm col-xs-12 col-md-4 col-lg-3 @active(setting('sumber_gambar_slider') == '2')">
                                            <input
                                                id="sumber2"
                                                type="radio"
                                                name="pilihan_sumber"
                                                class="hidden"
                                                type="radio"
                                                value="2"
                                                @checked(setting('sumber_gambar_slider') == '2')
                                                autocomplete="off"
                                            > Artikel Terbaru Pilihan
                                        </label>
                                        <label class="control-label row"> {{ setting('jumlah_gambar_slider') ?? 10 }} gambar utama artikel terbaru yang masuk ke slider atas</label>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="radio">
                                        <label data-toggle="tooltip" title="Gambar dalam album galeri yang dimasukkan ke slider" data-placement="bottom" class="btn btn-info btn-sm col-xs-12 col-md-4 col-lg-3 @active(setting('sumber_gambar_slider') == '3')">
                                            <input
                                                id="sumber3"
                                                type="radio"
                                                name="pilihan_sumber"
                                                class="hidden"
                                                type="radio"
                                                value="3"
                                                @checked(setting('sumber_gambar_slider') == '3')
                                                autocomplete="off"
                                            > Album Galeri
                                        </label>
                                        <label class="control-label row"> Gambar dalam album galeri yang dimasukkan ke slider</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-md-4 col-lg-3">
                                <input
                                    style="margin-left: 5px; margin-top: 5px;"
                                    type="number"
                                    class="form-control input-sm text-right"
                                    name="jumlah_gambar_slider"
                                    id="jumlah_gambar_slider"
                                    value="{{ setting('jumlah_gambar_slider') ?? 10 }}"
                                    min="1"
                                    max="20"
                                >
                            </div>
                            <label class="control-label col-md-6">Jumlah gambar slider yang ditampilkan</label>
                        </div>
                        <div class='box-footer'>
                            <div class='col-xs-12'>
                                @if (can('u'))
                                    <button type='submit' class='btn btn-social btn-info btn-sm pull-right confirm'><i class='fa fa-check'></i> Simpan</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </form>
@endsection
