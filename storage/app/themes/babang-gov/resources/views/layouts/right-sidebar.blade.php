@extends('theme::template')

@section('layout')
    @yield('top_showcase')

    <div class="babang-subpage-shell">
        <div class="babang-editorial-layout">
            {{-- Main Editorial Column --}}
            <main class="babang-editorial-main">
                @yield('content')
            </main>

            {{-- Compact Editorial Sidebar --}}
            <div class="babang-editorial-aside">
                @include('theme::partials.sidebar')
            </div>
        </div>
    </div>

    @yield('bottom_showcase')
@endsection
