@extends('admin.layouts.index')
@include('admin.layouts.components.asset_validasi')
@include('admin.layouts.components.asset_colorpicker')

@section('title')
    <h1>
        Pengaturan Tema
        <small>{{ $tema->nama }}</small>
    </h1>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ site_url('theme') }}">Tema</a></li>
    <li class="active">Pengaturan Tema</li>
@endsection

@section('content')
    @include('admin.layouts.components.notifikasi')

    <div class="box box-info">
        <div class="box-header with-border">
            @include('admin.layouts.components.tombol_kembali', ['url' => site_url('theme'), 'label' => 'Tema'])
            <a href="{{ site_url('/') }}" target="_blank" class="btn btn-social btn-success btn-sm pull-right">
                <i class="fa fa-external-link"></i> Lihat Beranda
            </a>
        </div>
    </div>

    <div class="row">
        @php
            $daftarPengaturan = collect($tema->config);
            $pengaturanUnggah = $daftarPengaturan
                ->filter(static fn ($item) => ($item['type'] ?? '') === 'unggah')
                ->all();
            $viewUnggah = count($pengaturanUnggah) > 0;
            $pengaturanInput = $daftarPengaturan
                ->filter(static fn ($item) => ($item['type'] ?? '') !== 'unggah')
                ->all();
            $temaOpsi = is_array($tema->opsi) ? $tema->opsi : [];
        @endphp

        @if (count($pengaturanInput) > 0 || $viewUnggah)
            {!! form_open_multipart($form_action, 'id="validasi"') !!}
            @php $col = $viewUnggah ? 8 : 12; @endphp

            @if ($viewUnggah)
                <div class="col-md-4">
                    @foreach ($pengaturanUnggah as $value)
                        @include('admin.theme.components.form.unggah', [
                            'value' => [
                                'judul'       => $value['judul'] ?? '',
                                'key'         => $value['key'] ?? '',
                                'default'     => $temaOpsi[$value['key']] ?? ($value['value'] ?? ''),
                                'url_default' => $temaOpsi['url_' . $value['key']] ?? '',
                                'keterangan'  => $value['keterangan'] ?? '',
                                'readonly'    => ! empty($value['readonly']),
                            ],
                        ])
                    @endforeach
                </div>
            @endif

            <div class="col-md-{{ $col }}">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-sliders"></i> Konten &amp; Pengaturan Tampilan</h3>
                    </div>
                    <div class="box-body">
                        @php $lastGroup = null; @endphp
                        @foreach ($pengaturanInput as $value)
                            @if (view()->exists("admin.theme.components.form.{$value['type']}"))
                                @php
                                    $groupName = $value['group'] ?? 'Umum';
                                    $rawAttrs = is_array($value['attributes'] ?? null) ? $value['attributes'] : [];
                                    $value['default']     = $temaOpsi[$value['key']] ?? ($value['value'] ?? '');
                                    $value['readonly']    = ! empty($value['readonly']) ? 'readonly' : '';
                                    $value['placeholder'] = $value['placeholder'] ?? '';
                                    $value['class']       = $rawAttrs['class'] ?? '';
                                    unset($rawAttrs['class'], $rawAttrs['readonly']);
                                    $value['attributes'] = ! empty($rawAttrs)
                                        ? implode(' ', array_map(static fn ($k, $v) => e($k) . '="' . e($v) . '"', array_keys($rawAttrs), $rawAttrs))
                                        : '';
                                @endphp

                                @if ($groupName !== $lastGroup)
                                    @php $lastGroup = $groupName; @endphp
                                    <div style="margin: 18px 0 12px 0; padding: 8px 12px; background: #f0f9ff; border-left: 4px solid #0e7490; border-radius: 6px; font-weight: 700; color: #0b2c3d;">
                                        <i class="fa fa-bookmark-o" style="color: #0e7490; margin-right: 6px;"></i> {{ $groupName }}
                                    </div>
                                @endif

                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <label for="input{{ $value['key'] }}" class="col-sm-3 control-label">{{ SebutanDesa($value['judul'] ?? '') }}</label>
                                            <div class="col-sm-5">
                                                @include("admin.theme.components.form.{$value['type']}", [
                                                    'value' => $value,
                                                ])
                                            </div>
                                            <label class="col-sm-4 control-label" style="text-align: left; font-weight: normal; color: #64748b; font-size: 12px;">
                                                {!! SebutanDesa($value['keterangan'] ?? '') !!}
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                    <div class="box-footer">
                        <button type="reset" class="btn btn-social btn-danger btn-sm"><i class="fa fa-times"></i> Batal</button>
                        <button type="submit" class="btn btn-social btn-info btn-sm pull-right"><i class="fa fa-check"></i> Simpan Perubahan</button>
                    </div>
                </div>
            </div>
            </form>
        @else
            <div class="col-md-12">
                <div class="box-body">
                    <div class="alert alert-danger alert-dismissible">
                        <h4><i class="icon fa fa-info"></i> Info</h4>
                        Pengaturan untuk tema ini belum tersedia.
                        @if (!$tema->sistem)
                            <a href="{{ ci_route('theme/salin_config', $tema->id) }}" class="btn btn-social bg-navy btn-sm" style="text-decoration: none">
                                <i class="fa fa-download none"></i> Salin Config
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
