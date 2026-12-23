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
    <div id="berita" class="babang-head-row" style="margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
        <div>
            <div class="babang-section-badge">
                <i class="fas fa-newspaper babang-accent-gold"></i>
                <span>Warta &amp; Kabar Desa</span>
            </div>
            <h2 class="babang-section-title" style="margin-bottom: 0;">{{ $title }}</h2>
        </div>
        <a href="{{ site_url('arsip') }}" style="font-size: 0.78rem; font-weight: 800; color: #0e7490; display: inline-flex; align-items: center; gap: 6px; flex-shrink: 0;">
            Arsip Lengkap <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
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
