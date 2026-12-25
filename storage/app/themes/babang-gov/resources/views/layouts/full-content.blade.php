@extends('theme::template')

@section('layout')
    <div class="babang-subpage-shell">
        <main class="babang-full-main">
            {{-- Content --}}
            @yield('content')
        </main>
    </div>
@endsection
