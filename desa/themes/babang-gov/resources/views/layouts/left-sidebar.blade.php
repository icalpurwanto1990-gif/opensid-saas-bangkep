@extends('theme::template')

@section('layout')
    <div class="babang-subpage-shell">
        <div class="babang-editorial-layout is-left">
            {{-- Compact Editorial Sidebar --}}
            <div class="babang-editorial-aside">
                @include('theme::partials.sidebar')
            </div>

            {{-- Main Editorial Column --}}
            <main class="babang-editorial-main">
                @yield('content')
            </main>
        </div>
    </div>
@endsection
