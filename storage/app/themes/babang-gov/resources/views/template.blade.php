@php
    $themeVersion = 'v3.4.0';
    $seg1 = request()->segment(1);
    $seg2 = request()->segment(2);
    $isHomePage = empty($cari) && (empty($seg1) || in_array($seg1, ['index.php', 'first', 'home'])) && empty($seg2);
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('theme::commons.meta', ['isHomePage' => $isHomePage])
    @include('theme::commons.source_css', ['isHomePage' => $isHomePage])
    @include('theme::commons.source_js', ['isHomePage' => $isHomePage])
    <title>@yield('title')</title>
    @stack('styles')
</head>

<body class="bg-white text-[#1e293b] antialiased flex flex-col min-h-screen overflow-x-clip selection:bg-[#0e7490] selection:text-white font-['Plus_Jakarta_Sans',sans-serif]">
    <div id="google_translate_element" class="hidden" aria-hidden="true"></div>
    @include('theme::commons.loading_screen')
    @include('theme::commons.header', ['isHomePage' => $isHomePage])

    <div class="flex-grow {{ $isHomePage ? '' : 'babang-subpage-offset' }}">
        @yield('layout')
    </div>

    @include('theme::commons.footer')
    @include('theme::commons.floating_widgets')

    @if (empty($isHomePage))
        <script src="{{ theme_asset('js/script.min.js', ['themeVersion' => $themeVersion]) }}"></script>
    @endif
    <script defer src="{{ theme_asset('js/babang-gov.js', ['themeVersion' => $themeVersion]) }}"></script>
    @if (cek_koneksi_internet())
        <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async defer></script>
    @endif
    <script type="text/javascript">
        function formatRupiah(angka, prefix = 'Rp ') {
            var number_string = angka.toString().replace(/[^,\d]/g, ''),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp ' + rupiah : '') + ',00';
        }
    </script>
    @stack('scripts')
</body>

</html>
