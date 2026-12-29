<div class="box box-info">
    <div class="box-header with-border text-center">
        <b>{{ $value['judul'] }}</b>
    </div>
    <div class="box-body box-profile text-center">
        @php
            $defaultFile = trim((string) ($value['default'] ?? ''));
            $urlDefault  = trim((string) ($value['url_default'] ?? ''));
            $previewSrc  = '';
            $hasCustom   = false;
            if ($defaultFile !== '' && is_file(FCPATH . ltrim($defaultFile, '/'))) {
                $previewSrc = base_url($defaultFile);
                $hasCustom  = true;
            } elseif ($urlDefault !== '' && filter_var($urlDefault, FILTER_VALIDATE_URL)) {
                $previewSrc = $urlDefault;
                $hasCustom  = true;
            }
        @endphp

        <div style="width: 100%; height: 150px; border-radius: 10px; overflow: hidden; margin-bottom: 10px; background: linear-gradient(135deg, #062f3f 0%, #0e7490 60%, #14b8a6 100%); display: flex; align-items: center; justify-content: center;">
            @if ($previewSrc !== '')
                <img id="preview-{{ $value['key'] }}" src="{{ $previewSrc }}" alt="{{ $value['judul'] }}" style="width: 100%; height: 100%; object-fit: cover; display: block;" />
            @else
                <img id="preview-{{ $value['key'] }}" src="" alt="{{ $value['judul'] }}" style="width: 100%; height: 100%; object-fit: cover; display: none;" />
                <div id="placeholder-{{ $value['key'] }}" style="color: #e0f2fe; font-size: 12px; padding: 12px;">
                    <i class="fa fa-image" style="font-size: 26px; display: block; margin-bottom: 6px; color: #f5b82e;"></i>
                    Gradien Pesisir Bawaan Aktif
                </div>
            @endif
        </div>

        @if (!empty($value['keterangan']))
            <p class="text-muted text-center" style="font-size: 11.5px; margin-bottom: 8px;">{{ $value['keterangan'] }}</p>
        @endif

        <div class="input-group">
            <input type="text" class="form-control input-sm" id="file_path-{{ $value['key'] }}" placeholder="Pilih foto (.jpg/.png/.webp)" readonly />
            <input type="file" class="hidden" id="file-{{ $value['key'] }}" name="{{ $value['key'] }}" accept=".jpg,.jpeg,.png,.webp" />
            <span class="input-group-btn">
                <button type="button" class="btn btn-info btn-flat btn-sm" id="file_browser-{{ $value['key'] }}"><i class="fa fa-upload"></i> Pilih</button>
            </span>
        </div>

        <div class="form-group" style="margin-top: 8px; margin-bottom: 6px;">
            <input type="url" class="form-control input-sm" id="url-{{ $value['key'] }}" name="opsi[url_{{ $value['key'] }}]" value="{{ $urlDefault }}" placeholder="Atau tempel URL gambar (https://...)" />
        </div>

        @if ($hasCustom)
            <div class="checkbox text-left" style="margin: 6px 0 0 0;">
                <label style="font-size: 12px; color: #b91c1c; font-weight: 600;">
                    <input type="checkbox" name="opsi[hapus_{{ $value['key'] }}]" value="1">
                    Hapus foto (kembali ke gradien bawaan)
                </label>
            </div>
        @endif
    </div>
</div>
@push('scripts')
    <script>
        $(document).ready(function() {
            $('#file_browser-{{ $value['key'] }}').on('click', function() {
                $('#file-{{ $value['key'] }}').click();
            });

            $('#file-{{ $value['key'] }}').on('change', function() {
                var file = this.files && this.files[0];
                if (!file) return;
                $('#file_path-{{ $value['key'] }}').val(file.name);
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#placeholder-{{ $value['key'] }}').hide();
                    $('#preview-{{ $value['key'] }}').attr('src', e.target.result).show();
                };
                reader.readAsDataURL(file);
            });

            $('#url-{{ $value['key'] }}').on('blur change', function() {
                var val = $.trim($(this).val());
                if (/^https?:\/\//i.test(val)) {
                    $('#placeholder-{{ $value['key'] }}').hide();
                    $('#preview-{{ $value['key'] }}').attr('src', val).show();
                }
            });
        });
    </script>
@endpush
