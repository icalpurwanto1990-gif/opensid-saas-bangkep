@extends('theme::layouts.right-sidebar')

@php
    $isHome = empty($cari) && request()->segment(2) != 'kategori' && (request()->segment(2) !== 'index' && request()->segment(1) !== 'index');
    $title = !empty($judul_kategori) ? $judul_kategori : 'Berita & Kabar Desa Babang';
    if (is_array($title)) {
        $title = $title['kategori'] ?? 'Berita & Kabar Desa';
    }
@endphp

@if ($isHome)
    @section('top_showcase')
        @include('theme::partials.hero')
        @include('theme::partials.stats')
        @include('theme::partials.potensi')
        @include('theme::partials.layanan')
    @endsection
@endif

@section('content')
    <div id="berita" class="mb-6 pb-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <div class="babang-section-badge mb-2">
                <i class="fas fa-newspaper text-[#f5b82e]"></i>
                <span>Warta &amp; Kabar Desa</span>
            </div>
            <h2 class="text-2xl md:text-3xl font-black text-[#062f3f]">{{ $title }}</h2>
        </div>
        <a href="{{ site_url('arsip') }}" class="text-xs font-bold text-[#0e7490] hover:text-[#062f3f] flex items-center gap-1.5 shrink-0">
            Arsip Lengkap <i class="fas fa-chevron-right text-[10px]"></i>
        </a>
    </div>

    @if ($artikel->count() > 0)
        <div class="space-y-4">
            @foreach ($artikel as $post)
                @include('theme::partials.artikel.list', ['post' => $post])
            @endforeach
        </div>

        <div class="pt-6">
            @include('theme::commons.paging', ['paging_page' => $paging_page])
        </div>
    @else
        @include('theme::partials.artikel.empty', ['title' => $title])
    @endif
@endsection

@if ($isHome)
    @section('bottom_showcase')
        @include('theme::partials.apbdes_section')
        @include('theme::partials.pamong_section')
    @endsection
@endif
