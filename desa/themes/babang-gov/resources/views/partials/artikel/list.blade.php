@php
    $url = $post->url_slug;
    $abstract = potong_teks(strip_tags($post['isi']), 200);
    $image = $post['gambar'] ? AmbilFotoArtikel($post['gambar'], 'sedang') : gambar_desa($desa['logo']);
    $kategori = $post['kategori'] ? ($post['category']['kategori'] ?? 'Kabar Desa') : 'Kabar Desa';
@endphp

<article class="bg-white border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden mb-5 flex flex-col md:flex-row group" style="border-radius: 20px;">
    <!-- Thumbnail -->
    <a href="{{ $url }}" class="md:w-5/12 overflow-hidden relative block shrink-0" style="background-color: #f0f9ff;">
        <img src="{{ $image }}" alt="{{ $post['judul'] }}"
             class="w-full h-48 md:h-full object-cover" style="transition: transform 0.5s ease;">
        <div style="position: absolute; top: 12px; left: 12px;">
            <span style="display: inline-block; padding: 4px 12px; border-radius: 9999px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; background: #0e7490; color: #ffffff; box-shadow: 0 2px 8px rgba(6,47,63,0.28);">
                {{ $kategori }}
            </span>
        </div>
    </a>

    <!-- Content Body -->
    <div class="p-5 md:p-6 md:w-7/12 flex flex-col justify-between space-y-3">
        <div class="space-y-2">
            <!-- Meta tags -->
            <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                <span class="flex items-center gap-1.5 font-medium">
                    <i class="far fa-calendar-alt" style="color: #0e7490;"></i> {{ tgl_indo($post['tgl_upload']) }}
                </span>
                <span class="flex items-center gap-1.5 font-medium">
                    <i class="far fa-user text-slate-400"></i> {{ $post['owner'] }}
                </span>
                @if (!empty($post['hit']))
                    <span class="flex items-center gap-1.5 font-medium">
                        <i class="far fa-eye text-slate-400"></i> {{ hit($post['hit']) }} x
                    </span>
                @endif
            </div>

            <!-- Title -->
            <h3 class="text-base md:text-lg font-extrabold leading-snug" style="color: #062f3f;">
                <a href="{{ $url }}" style="color: #062f3f;">{{ $post['judul'] }}</a>
            </h3>

            <!-- Excerpt -->
            <p class="text-xs md:text-sm text-slate-600 leading-relaxed">
                {!! $abstract !!}
            </p>
        </div>

        <!-- Read More Action -->
        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
            <a href="{{ $url }}" class="text-xs font-bold flex items-center gap-1.5" style="color: #0e7490;">
                <span>Baca Selengkapnya</span>
                <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
            </a>
            @if ($post['dokumen'])
                <span class="text-xs font-semibold flex items-center gap-1" style="color: #059669;" title="Tersedia Dokumen Lampiran">
                    <i class="fas fa-paperclip"></i> Lampiran
                </span>
            @endif
        </div>
    </div>
</article>
