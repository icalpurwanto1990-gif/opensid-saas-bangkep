@extends('theme::template')

@section('layout')
    {{-- LANDING PAGE (tanpa sidebar): Hero -> Statistik -> Potensi -> Layanan -> Berita -> APBDes+Peta -> Aparatur --}}
    @yield('top_showcase')

    <section id="berita" class="babang-section babang-section-white">
        <div class="babang-container">
            @yield('content')
        </div>
    </section>

    @yield('bottom_showcase')
@endsection
