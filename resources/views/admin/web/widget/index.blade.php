@include('admin.pengaturan_surat.asset_tinymce')
@include('admin.layouts.components.asset_datatables')
@include('admin.layouts.components.jquery_ui')

@extends('admin.layouts.index')

@section('title')
    <h1>
        Widget
    </h1>
@endsection

@section('breadcrumb')
    <li class="active">Widget</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    <div class="callout callout-info">
        <h4 style="margin-top: 0;"><i class="fa fa-info-circle"></i> Informasi Tata Letak Tema Portal Desa Babang (v2.7)</h4>
        <p style="margin-bottom: 0;">
            Portal publik <strong>Desa Babang</strong> menggunakan <strong>Adaptive Layout</strong>: halaman Beranda tampil sebagai <em>Landing Page</em>,
            halaman tabel/dokumen (<em>Produk Hukum, Informasi Publik, Arsip, Inventaris, Indeks Desa</em>) tampil <em>Full-Width</em> tanpa sidebar,
            dan halaman bacaan berita menggunakan <strong>Compact Editorial Sidebar</strong> otomatis (Cari Berita, Kategori, Berita Terbaru/Populer, dan Layanan Cepat).
            Pengaturan widget di bawah tetap tersimpan untuk kompatibilitas jika suatu saat tema klasik diaktifkan.
        </p>
    </div>

    <form id="mainform" name="mainform" method="post">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <x-tambah-button :url="'web_widget/form'" />
                        <x-hapus-button :url="'web_widget/delete_all'" :confirmDelete="true" :selectData="true" />
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="dataTables_wrapper form-inline dt-bootstrap no-footer">
                                    <div class="row mepet">
                                        <div class="col-sm-2">
                                            <select name="status" id="status" class="form-control input-sm select2">
                                                <option value="">Semua</option>
                                                @foreach (\App\Enums\AktifEnum::all() as $key => $value)
                                                    <option value="{{ $key }}">{{ $value }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <hr class="batas">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-hover" id="tabeldata">
                                                    <thead class="bg-gray disabled color-palette">
                                                        <tr>
                                                            <th>#</th>
                                                            <th><input type="checkbox" id="checkall" /></th>
                                                            <th>No</th>
                                                            <th>Aksi</th>
                                                            <th width="20%">Judul</th>
                                                            <th nowrap>Jenis Widget</th>
                                                            <th>Isi</th>
                                                            <th>Aktif</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="dragable">
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @include('admin.layouts.components.konfirmasi_hapus')
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#status').val('1').trigger('change');

            var TableData = $('#tabeldata').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ ci_route('web_widget.datatables') }}",
                    data: function(req) {
                        req.status = $('#status').val();
                    }
                },
                columns: [{
                        data: 'drag-handle',
                        class: 'padat',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'ceklist',
                        class: 'padat',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'DT_RowIndex',
                        class: 'padat',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'aksi',
                        class: 'aksi',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'judul',
                        name: 'judul',
                        searchable: true,
                        orderable: false,
                    },
                    {
                        data: 'jenis_widget',
                        name: 'jenis_widget',
                        searchable: true,
                        orderable: false
                    },
                    {
                        data: 'isi',
                        name: 'isi',
                        searchable: true,
                        orderable: false,
                        render: function(data, type, row) {
                            return '<div style="max-width:300px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' + data + '</div>';
                        }
                    },
                    {
                        data: 'enabled',
                        name: 'enabled',
                        searchable: true,
                        orderable: false,
                        class: 'padat',
                    }
                ],
                aaSorting: [],
                createdRow: function(row, data, dataIndex) {
                    $(row).attr('data-id', data.id)
                    $(row).addClass('dragable-handle');
                }
            });

            $('#status').change(function() {
                TableData.draw();
            })

            if (hapus == 0) {
                TableData.column(1).visible(false);
            }

            if (ubah == 0) {
                TableData.column(0).visible(false);
                TableData.column(3).visible(false);
            }

            // harus diletakkan didalam blok ini, jika tidak maka object TableData tidak dikenal
            @include('admin.layouts.components.draggable', ['urlDraggable' => ci_route('web_widget.tukar')])
        });
    </script>
@endpush
