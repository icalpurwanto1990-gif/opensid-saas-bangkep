@extends('theme::layouts.full-content')
@include('theme::commons.asset_peta')

@php
    $namaDesa = ucwords((string) ($desa['nama_desa'] ?? 'Babang'));
@endphp

@section('content')
    <nav role="navigation" aria-label="Breadcrumb" class="breadcrumb">
        <ol>
            <li><a href="{{ site_url('/') }}">Beranda</a></li>
            <li aria-current="page">Lapak UMKM</li>
        </ol>
    </nav>

    <div class="babang-lapak-wrap">
        <!-- Hero Banner Lapak UMKM -->
        <section class="babang-lapak-hero">
            <div class="babang-lapak-hero-body">
                <span class="babang-lapak-eyebrow">
                    <i class="fas fa-store"></i>
                    <span>ETALASE UMKM PESISIR &bull; DESA {{ strtoupper($namaDesa) }}</span>
                </span>
                <h1 class="babang-lapak-title">Lapak UMKM {{ ucwords(setting('sebutan_desa')) }} {{ $namaDesa }}</h1>
                <p class="babang-lapak-subtitle">
                    Temukan produk unggulan warga {{ ucwords(setting('sebutan_desa')) }} {{ $namaDesa }} — mulai dari hasil laut segar,
                    kuliner khas, hasil pertanian, hingga kerajinan lokal. Pesan langsung ke pelapak melalui WhatsApp.
                </p>
            </div>
            <div class="babang-lapak-counter" id="babangLapakCounter" aria-live="polite">
                <i class="fas fa-box-open"></i>
                <span>Memuat etalase...</span>
            </div>
        </section>

        <!-- Toolbar Filter Kategori & Pencarian -->
        <form id="form-cari" class="babang-lapak-toolbar" role="search" aria-label="Filter Produk Lapak">
            <div class="babang-lapak-field">
                <label for="id_kategori" class="babang-lapak-label">Kategori</label>
                <select class="babang-lapak-select" id="id_kategori" name="id_kategori">
                    <option selected value="">Semua Kategori</option>
                </select>
            </div>

            <div class="babang-lapak-field is-grow">
                <label for="search" class="babang-lapak-label">Cari Produk</label>
                <div class="babang-lapak-search-box">
                    <i class="fas fa-search" aria-hidden="true"></i>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        maxlength="50"
                        class="babang-lapak-input"
                        placeholder="Ketik nama produk UMKM..."
                    >
                </div>
            </div>

            <div class="babang-lapak-actions">
                <button type="button" id="btn-cari" class="babang-lapak-btn is-primary">
                    <i class="fas fa-search"></i>
                    <span>Cari</span>
                </button>
                <button type="button" id="btn-semua" class="babang-lapak-btn is-reset" style="display: none;">
                    <i class="fas fa-undo"></i>
                    <span>Reset</span>
                </button>
            </div>
        </form>

        <!-- Grid Produk (Loading / Empty / Error / Cards) -->
        <div class="babang-lapak-grid" id="produk-list" aria-live="polite">
            <div class="babang-lapak-state">
                <i class="fas fa-spinner fa-spin"></i>
                <p>Sedang memuat daftar produk UMKM...</p>
            </div>
        </div>

        @include('theme::commons.pagination')
    </div>

    <!-- Modal Lokasi Penjual -->
    <div class="modal fade fixed top-0 left-0 hidden w-full h-full outline-none overflow-x-hidden overflow-y-auto" id="modalLokasi" tabindex="-1" aria-modal="true" role="dialog" aria-labelledby="modalLokasiTitle">
        <div class="modal-dialog relative w-auto pointer-events-none">
            <div class="modal-content border-none shadow-lg relative flex flex-col w-full pointer-events-auto bg-white bg-clip-padding rounded-md outline-none text-current">
                <div class="modal-header flex flex-shrink-0 items-center justify-between p-4 border-b border-gray-200 rounded-t-md">
                    <h5 id="modalLokasiTitle" class="modal-title text-h6" style="margin: 0; font-weight: 800; color: #0b2c3d;">Lokasi Penjual</h5>
                    <button type="button" class="btn-close text-black text-sm leading-none focus:outline-none" data-bs-dismiss="modal" aria-label="Tutup">
                        &times;
                    </button>
                </div>
                <div class="modal-body p-4"></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            var apiKategori = '{{ route('api.lapak.kategori') }}';
            var apiProduk = '{{ route('api.lapak.produk') }}';

            function escHtml(str) {
                return String(str == null ? '' : str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function safeUrl(url) {
                var u = String(url == null ? '' : url).trim();
                return /^https?:\/\//i.test(u) ? u : '';
            }

            $.get(apiKategori, function(data) {
                var kategori = (data && Array.isArray(data.data)) ? data.data : [];
                var select = $('#id_kategori');
                kategori.forEach(function(item) {
                    var label = item && item.attributes ? item.attributes.kategori : '';
                    if (label) {
                        select.append('<option value="' + escHtml(item.id) + '">' + escHtml(label) + '</option>');
                    }
                });
            });

            function loadProduk(params) {
                params = params || {};
                var produkList = $('#produk-list');
                var counter = $('#babangLapakCounter');

                $('#pagination-container').hide();
                produkList.html('<div class="babang-lapak-state"><i class="fas fa-spinner fa-spin"></i><p>Memuat daftar produk...</p></div>');

                $.get(apiProduk, params, function(data) {
                    var produk = (data && Array.isArray(data.data)) ? data.data : [];
                    var total = (data && data.meta && data.meta.pagination) ? data.meta.pagination.total : produk.length;

                    counter.html('<i class="fas fa-box-open"></i><span>' + escHtml(total) + ' Produk Tersedia</span>');
                    produkList.empty();

                    if (!produk.length) {
                        produkList.html(
                            '<div class="babang-lapak-state is-empty">' +
                                '<div class="babang-lapak-state-icon"><i class="fas fa-store-slash"></i></div>' +
                                '<h3>Belum Ada Produk yang Ditampilkan</h3>' +
                                '<p>Produk UMKM yang Anda cari belum tersedia saat ini. Operator atau pelaku UMKM desa dapat menambahkan produk melalui Panel Admin &rarr; Lapak.</p>' +
                            '</div>'
                        );
                        return;
                    }

                    produk.forEach(function(item) {
                        var attr = item.attributes || {};
                        var fotoList = Array.isArray(attr.foto) && attr.foto.length ? attr.foto : [];
                        var kategoriNama = (attr.kategori && attr.kategori.kategori) ? attr.kategori.kategori : 'UMKM Desa';
                        var pelapakObj = attr.pelapak || {};
                        var pendudukObj = pelapakObj.penduduk || {};
                        var namaPelapak = pendudukObj.nama || 'UMKM Desa {{ $namaDesa }}';

                        var hargaNum = Number(attr.harga || 0);
                        var diskonNum = Number(attr.harga_diskon != null ? attr.harga_diskon : hargaNum);
                        var hargaAwal = formatRupiah(hargaNum, 'Rp ');
                        var hargaDiskon = formatRupiah(diskonNum, 'Rp ');
                        var hasDiskon = hargaNum > 0 && diskonNum < hargaNum;
                        var persenDiskon = hasDiskon ? Math.round(((hargaNum - diskonNum) / hargaNum) * 100) : 0;

                        var mediaHtml = '';
                        if (fotoList.length > 1) {
                            mediaHtml = '<div class="owl-carousel babang-lapak-carousel">';
                            fotoList.forEach(function(fotoItem) {
                                mediaHtml += '<div class="item"><img loading="lazy" src="' + escHtml(fotoItem) + '" alt="' + escHtml(attr.nama) + '" class="babang-lapak-img"></div>';
                            });
                            mediaHtml += '</div>';
                        } else if (fotoList.length === 1) {
                            mediaHtml = '<img loading="lazy" src="' + escHtml(fotoList[0]) + '" alt="' + escHtml(attr.nama) + '" class="babang-lapak-img">';
                        } else {
                            mediaHtml = '<div class="babang-lapak-noimg"><i class="fas fa-image"></i></div>';
                        }

                        var waUrl = safeUrl(attr.pesan_wa);
                        var waBtnHtml = waUrl
                            ? '<a href="' + escHtml(waUrl) + '" rel="noopener noreferrer" target="_blank" class="babang-lapak-cta is-wa"><i class="fab fa-whatsapp"></i><span>Beli Sekarang</span></a>'
                            : '<span class="babang-lapak-cta is-disabled" title="Nomor WhatsApp pelapak belum tersedia"><i class="fas fa-phone-slash"></i><span>WA Belum Diatur</span></span>';

                        var latVal = pelapakObj.lat != null ? pelapakObj.lat : '';
                        var lngVal = pelapakObj.lng != null ? pelapakObj.lng : '';
                        var zoomVal = pelapakObj.zoom || 14;

                        var produkHTML = '' +
                            '<article class="babang-lapak-card this-product">' +
                                '<div class="babang-lapak-media">' +
                                    mediaHtml +
                                    '<span class="babang-lapak-cat-badge">' + escHtml(kategoriNama) + '</span>' +
                                    (hasDiskon && persenDiskon > 0 ? '<span class="babang-lapak-disc-badge">-' + escHtml(persenDiskon) + '%</span>' : '') +
                                '</div>' +
                                '<div class="babang-lapak-body detail">' +
                                    '<h2 class="babang-lapak-name">' + escHtml(attr.nama) + '</h2>' +
                                    '<div class="babang-lapak-price-row">' +
                                        (hasDiskon ? '<s class="babang-lapak-old-price">' + escHtml(hargaAwal) + '</s>' : '') +
                                        '<div class="babang-lapak-price">' + escHtml(hargaDiskon) + ' <small>/ ' + escHtml(attr.satuan || 'pcs') + '</small></div>' +
                                    '</div>' +
                                    '<p class="babang-lapak-desc">' + escHtml(attr.deskripsi || '') + '</p>' +
                                    '<div class="babang-lapak-seller">' +
                                        '<i class="fas fa-user-check" aria-hidden="true"></i>' +
                                        '<span>' + escHtml(namaPelapak) + '</span>' +
                                    '</div>' +
                                '</div>' +
                                '<div class="babang-lapak-foot">' +
                                    waBtnHtml +
                                    '<button type="button" class="babang-lapak-cta is-loc" data-bs-toggle="modal" data-bs-target="#modalLokasi" data-bs-remote="false" title="Lihat Lokasi Penjual" data-lat="' + escHtml(latVal) + '" data-lng="' + escHtml(lngVal) + '" data-zoom="' + escHtml(zoomVal) + '" data-title="Lokasi ' + escHtml(namaPelapak) + '">' +
                                        '<i class="fas fa-map-marker-alt"></i><span>Lokasi</span>' +
                                    '</button>' +
                                '</div>' +
                            '</article>';

                        produkList.append(produkHTML);
                    });

                    if (typeof initPagination === 'function') {
                        initPagination(data);
                    }

                    var $carousels = $('.babang-lapak-carousel');
                    if ($carousels.length && typeof $.fn.owlCarousel === 'function') {
                        $carousels.owlCarousel({
                            items: 1,
                            loop: true,
                            margin: 0,
                            nav: false,
                            dots: true,
                            autoplay: true,
                            autoplayTimeout: 3500
                        });
                    }
                }).fail(function() {
                    counter.html('<i class="fas fa-exclamation-triangle"></i><span>Gagal memuat data</span>');
                    produkList.html(
                        '<div class="babang-lapak-state is-error">' +
                            '<div class="babang-lapak-state-icon"><i class="fas fa-exclamation-circle"></i></div>' +
                            '<h3>Gagal Memuat Produk</h3>' +
                            '<p>Terjadi kendala saat mengambil daftar produk Lapak. Silakan muat ulang halaman.</p>' +
                        '</div>'
                    );
                });
            }

            function triggerSearch(page) {
                var params = {};
                var kategori = $('#id_kategori').val();
                var search = $.trim($('#search').val() || '');

                if (kategori) {
                    params['filter[id_produk_kategori]'] = kategori;
                }
                if (search) {
                    params['filter[search]'] = search;
                }
                if (page) {
                    params['page[number]'] = page;
                }

                loadProduk(params);
                if (kategori || search) {
                    $('#btn-semua').show();
                } else {
                    $('#btn-semua').hide();
                }
            }

            $('#btn-cari').on('click', function() {
                triggerSearch();
            });

            $('#id_kategori').on('change', function() {
                triggerSearch();
            });

            $('.pagination').on('click', '.btn-page', function() {
                triggerSearch($(this).data('page'));
            });

            $('#btn-semua').on('click', function() {
                $('#search').val('');
                $('#id_kategori').val('');
                $('#btn-semua').hide();
                loadProduk();
            });

            $('#search').on('keypress', function(e) {
                if (e.which === 13) {
                    e.preventDefault();
                    triggerSearch();
                }
            });

            loadProduk();

            $('#modalLokasi').on('shown.bs.modal', function(event) {
                const link = $(event.relatedTarget);
                const modal = $(this);

                modal.find('.modal-title').text(link.data('title') || 'Lokasi Penjual');
                modal.find('.modal-body').html("<div id='map' class='babang-map-frame' style='width: 100%; height: 350px; border-radius: 10px; overflow: hidden;'></div>");

                const lat = parseFloat(link.data('lat'));
                const lng = parseFloat(link.data('lng'));
                const posisi = (!isNaN(lat) && !isNaN(lng)) ? [lat, lng] : [-1.5432, 122.9445];
                const zoom = parseInt(link.data('zoom'), 10) || 14;
                const popupContent = link.closest('.this-product').find('.detail').html() || '';

                const mapOptions = {
                    maxZoom: (typeof setting !== 'undefined' && setting.max_zoom_peta) ? setting.max_zoom_peta : 19,
                    minZoom: (typeof setting !== 'undefined' && setting.min_zoom_peta) ? setting.min_zoom_peta : 5
                };

                if (window.pelapak) {
                    window.pelapak.remove();
                }

                window.pelapak = L.map('map', mapOptions).setView(posisi, zoom);
                if (typeof getBaseLayers === 'function' && typeof setting !== 'undefined') {
                    getBaseLayers(window.pelapak, setting.mapbox_key, setting.jenis_peta);
                } else {
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap'
                    }).addTo(window.pelapak);
                }

                var markerOpts = {};
                if (typeof setting !== 'undefined' && setting.icon_lapak_peta) {
                    markerOpts.icon = L.icon({ iconUrl: setting.icon_lapak_peta });
                }

                L.marker(posisi, markerOpts).addTo(window.pelapak).bindPopup(
                    '<div style="max-width: 220px; font-size: 12px;">' + popupContent + '</div>'
                );

                L.control.scale().addTo(window.pelapak);
                setTimeout(function() {
                    if (window.pelapak) {
                        window.pelapak.invalidateSize();
                    }
                }, 150);
            });
        });
    </script>
@endpush
