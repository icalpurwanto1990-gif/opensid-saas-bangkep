@extends('admin.layouts.index')

@section('title')
    <h1>
        Integrasi UMKM umkmku.online
        <small>Konektor API Desa Babang</small>
    </h1>
@endsection

@section('breadcrumb')
    <li><a href="{{ ci_route('lapak_admin/produk') }}">Lapak</a></li>
    <li class="active">Integrasi umkmku.online</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')
    @include('lapak::backend.navigasi', $navigasi)

    <div class="callout callout-info">
        <h4 style="margin-top: 0;"><i class="fa fa-exchange"></i> Koneksi Ekosistem UMKM Desa Babang &harr; umkmku.online</h4>
        <p style="margin-bottom: 0;">
            Portal Desa Babang siap menerima katalog toko &amp; produk warga wilayah <strong>Desa Babang (Kode: {{ $kodeDesa }})</strong>
            yang sudah terdaftar di <strong><a href="https://umkmku.online/" target="_blank" rel="noopener noreferrer" style="color: #fff; text-decoration: underline;">umkmku.online</a></strong>
            melalui <strong>Webhook Push API</strong> maupun <strong>Pull Sync</strong>. Produk yang masuk akan tampil otomatis pada halaman
            <a href="{{ site_url('lapak') }}" target="_blank" rel="noopener noreferrer" style="color: #fde68a; text-decoration: underline;">/lapak</a> dan
            <a href="{{ site_url('kiosk-desa') }}" target="_blank" rel="noopener noreferrer" style="color: #fde68a; text-decoration: underline;">/kiosk-desa</a>.
        </p>
    </div>

    <div class="row">
        <!-- Pengaturan & Kredensial API -->
        <div class="col-md-6">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-key"></i> Pengaturan Konektor &amp; API Key</h3>
                </div>
                {!! form_open(ci_route('lapak_admin.umkmku.simpan')) !!}
                <div class="box-body">
                    <div class="form-group">
                        <label for="umkmku_enabled">Status Integrasi</label>
                        <select id="umkmku_enabled" name="umkmku_enabled" class="form-control input-sm">
                            <option value="1" @selected($enabled)>Aktif (Terima Data dari umkmku.online)</option>
                            <option value="0" @selected(! $enabled)>Nonaktif</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="umkmku_auto_approve">Mode Publikasi Produk Mitra</label>
                        <select id="umkmku_auto_approve" name="umkmku_auto_approve" class="form-control input-sm">
                            <option value="1" @selected($autoApprove)>Otomatis Tayang di /lapak</option>
                            <option value="0" @selected(! $autoApprove)>Moderasi Manual oleh Admin Desa</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>API Key Penerima (Header <code>Authorization: Bearer ...</code> / <code>X-UMKMKU-Key</code>)</label>
                        <div class="input-group input-group-sm">
                            <input type="text" id="umkmku_api_key_display" class="form-control" readonly value="{{ $apiKey ?: '(Belum dibuat — klik Generate API Key)' }}">
                            <span class="input-group-btn">
                                <button type="button" class="btn btn-default" onclick="var el=document.getElementById('umkmku_api_key_display'); el.select(); document.execCommand('copy');" title="Salin API Key">
                                    <i class="fa fa-copy"></i> Salin
                                </button>
                            </span>
                        </div>
                        <small class="help-block">Token disimpan aman di database lokal (tidak tertulis di repositori). Gunakan tombol <em>Generate API Key</em> di bawah untuk membuat atau merotasi token.</small>
                    </div>

                    <div class="form-group">
                        <label for="umkmku_webhook_secret">Webhook Secret HMAC-SHA256 (Opsional)</label>
                        <input type="text" id="umkmku_webhook_secret" name="umkmku_webhook_secret" class="form-control input-sm" maxlength="128" value="{{ $webhookSecret }}" placeholder="Kosongkan jika hanya memakai Bearer API Key">
                        <small class="help-block">Jika diisi, pengirim wajib menyertakan header <code>X-UMKMKU-Signature: sha256=&lt;hmac&gt;</code>.</small>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="umkmku_pull_url">URL Pull Endpoint JSON umkmku.online (Opsional)</label>
                        <input type="url" id="umkmku_pull_url" name="umkmku_pull_url" class="form-control input-sm" maxlength="255" value="{{ $pullUrl }}" placeholder="https://umkmku.online/api/desa/babang/products">
                        <small class="help-block">Hanya mengizinkan <code>https://umkmku.online/...</code> (whitelist anti-SSRF) bila ingin menarik katalog manual dari sini.</small>
                    </div>
                </div>
                <div class="box-footer">
                    @if (can('u'))
                        <button type="submit" class="btn btn-social btn-success btn-sm">
                            <i class="fa fa-save"></i> Simpan Pengaturan
                        </button>
                    @endif
                </div>
                </form>

                @if (can('u'))
                    <div class="box-footer" style="background: #f9fafb; display: flex; flex-wrap: wrap; gap: 8px;">
                        {!! form_open(ci_route('lapak_admin.umkmku.generate_key'), 'style="display:inline;" onsubmit="return confirm(\'Generate API Key baru? Token lama tidak akan berlaku lagi.\')"') !!}
                            <button type="submit" class="btn btn-social btn-warning btn-sm">
                                <i class="fa fa-refresh"></i> {{ $apiKey ? 'Rotasi / Buat Ulang API Key' : 'Generate API Key Baru' }}
                            </button>
                        </form>

                        @if ($pullUrl !== '')
                            {!! form_open(ci_route('lapak_admin.umkmku.pull'), 'style="display:inline;"') !!}
                                <button type="submit" class="btn btn-social btn-primary btn-sm">
                                    <i class="fa fa-cloud-download"></i> Tarik Data (Pull Sync) Sekarang
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Panduan & Kontrak Endpoint Siap Tempel ke umkmku.online -->
        <div class="col-md-6">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-code"></i> Kontrak Endpoint untuk Proyek umkmku.online</h3>
                </div>
                <div class="box-body">
                    <table class="table table-bordered table-condensed" style="font-size: 12.5px;">
                        <tbody>
                            <tr>
                                <td width="30%"><strong>Health Check</strong></td>
                                <td><code>GET {{ $endpointHealth }}</code></td>
                            </tr>
                            <tr>
                                <td><strong>Push / Sync Produk</strong></td>
                                <td><code>POST {{ $endpointSync }}</code></td>
                            </tr>
                            <tr>
                                <td><strong>Putus Integrasi</strong></td>
                                <td><code>POST {{ $endpointDisc }}</code></td>
                            </tr>
                            <tr>
                                <td><strong>Header Wajib</strong></td>
                                <td><code>Authorization: Bearer &lt;API_KEY&gt;</code> &amp; <code>Content-Type: application/json</code></td>
                            </tr>
                        </tbody>
                    </table>

                    <label style="font-size: 12.5px;">Contoh Payload JSON Kiriman dari umkmku.online:</label>
                    <pre style="font-size: 11.5px; max-height: 245px; overflow: auto; background: #0f172a; color: #e2e8f0; border-radius: 6px; padding: 10px;">{
  "desa": "babang",
  "kode_desa": "{{ $kodeDesa }}",
  "store": {
    "id": "toko-101",
    "nama": "Kios Pesisir Babang",
    "pemilik": "Ibu Siti",
    "telepon_wa": "082212345678",
    "alamat": "Dusun I Babang Pantai",
    "store_url": "https://umkmku.online/toko/kios-pesisir-babang"
  },
  "products": [
    {
      "id": "prod-501",
      "nama": "Ikan Asin Cakalang Babang",
      "kategori": "Hasil Laut",
      "harga": 35000,
      "harga_diskon": 30000,
      "satuan": "pack",
      "deskripsi": "Olahan segar nelayan Desa Babang",
      "foto_url": "https://umkmku.online/uploads/ikan-asin.webp",
      "product_url": "https://umkmku.online/produk/ikan-asin-cakalang",
      "status": 1
    }
  ]
}</pre>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Moderasi Produk Mitra umkmku.online -->
    <div class="box box-default">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-list"></i> Daftar Produk Mitra Terintegrasi dari umkmku.online ({{ $items->count() }})</h3>
        </div>
        <div class="box-body">
            @if ($items->isEmpty())
                <div class="alert alert-info" style="margin-bottom: 0;">
                    <i class="fa fa-info-circle"></i>
                    Belum ada produk yang masuk dari <strong>umkmku.online</strong>. Buat API Key di atas lalu kirimkan katalog toko wilayah Desa Babang ke endpoint <code>POST {{ $endpointSync }}</code>.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="bg-gray color-palette">
                            <tr>
                                <th>Produk</th>
                                <th>Toko / Pemilik</th>
                                <th>Kategori</th>
                                <th class="text-right">Harga</th>
                                <th class="text-center">Status</th>
                                <th>Sinkron Terakhir</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->nama_produk }}</strong><br>
                                        <small class="text-muted">ID: <code>{{ $item->external_product_id }}</code></small>
                                    </td>
                                    <td>
                                        {{ $item->nama_toko }}
                                        @if ($item->nama_pemilik)
                                            <br><small class="text-muted">{{ $item->nama_pemilik }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $item->kategori }}</td>
                                    <td class="text-right">
                                        @if ($item->harga_diskon && $item->harga_diskon < $item->harga)
                                            <s class="text-danger" style="font-size: 11px;">{{ rupiah($item->harga) }}</s><br>
                                            <strong>{{ rupiah($item->harga_diskon) }}</strong> / {{ $item->satuan }}
                                        @else
                                            <strong>{{ rupiah($item->harga) }}</strong> / {{ $item->satuan }}
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="label {{ $item->status == 1 ? 'label-success' : 'label-default' }}">
                                            {{ $item->status == 1 ? 'Tayang' : 'Disembunyikan' }}
                                        </span>
                                    </td>
                                    <td>{{ $item->synced_at ? $item->synced_at->format('d-m-Y H:i') : '-' }}</td>
                                    <td class="text-center" style="white-space: nowrap;">
                                        @if (can('u'))
                                            {!! form_open(ci_route('lapak_admin.umkmku.status', $item->id), 'style="display:inline;"') !!}
                                                <button type="submit" class="btn btn-xs {{ $item->status == 1 ? 'btn-warning' : 'btn-success' }}" title="{{ $item->status == 1 ? 'Sembunyikan' : 'Tayangkan' }}">
                                                    <i class="fa {{ $item->status == 1 ? 'fa-eye-slash' : 'fa-check' }}"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if (can('h'))
                                            {!! form_open(ci_route('lapak_admin.umkmku.hapus', $item->id), 'style="display:inline;" onsubmit="return confirm(\'Hapus produk mitra ini?\')"') !!}
                                                <button type="submit" class="btn btn-xs btn-danger" title="Hapus">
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
