@php
    try {
        $dusunCount = class_exists(\App\Models\Wilayah::class) ? \App\Models\Wilayah::dusun()->count() : 0;
        $pendudukCount = class_exists(\App\Models\PendudukSaja::class) ? \App\Models\PendudukSaja::status()->count() : 0;
        $keluargaCount = class_exists(\App\Models\Keluarga::class) ? \App\Models\Keluarga::statusAktif()->count() : 0;
        $suratCount = class_exists(\App\Models\LogSurat::class) ? \App\Models\LogSurat::whereNull('deleted_at')->count() : 0;
        $kelompokCount = class_exists(\App\Models\Kelompok::class) ? \App\Models\Kelompok::status()->tipe()->count() : 0;
        $rtmCount = class_exists(\App\Models\Rtm::class) ? \App\Models\Rtm::status()->count() : 0;
        $bantuanCount = class_exists(\App\Models\Bantuan::class) ? \App\Models\Bantuan::count() : 0;
        $mandiriCount = class_exists(\App\Models\PendudukMandiri::class) ? \App\Models\PendudukMandiri::count() : 0;

        if ($pendudukCount == 0 && !empty($stat_widget) && is_array($stat_widget)) {
            foreach ($stat_widget as $st) {
                if (($st['nama'] ?? '') == 'Total Penduduk' || ($st['nama'] ?? '') == 'Jumlah Penduduk') {
                    $pendudukCount = $st['jumlah'] ?? 0;
                }
                if (($st['nama'] ?? '') == 'Kepala Keluarga' || ($st['nama'] ?? '') == 'Jumlah Keluarga') {
                    $keluargaCount = $st['jumlah'] ?? 0;
                }
            }
        }

        $statsData = [
            ['label' => 'Wilayah Desa', 'value' => $dusunCount, 'unit' => 'Dusun', 'icon' => 'fa-map-marked-alt', 'color' => '#0e7490', 'bg' => '#ecfeff'],
            ['label' => 'Jumlah Penduduk', 'value' => $pendudukCount, 'unit' => 'Jiwa', 'icon' => 'fa-users', 'color' => '#059669', 'bg' => '#ecfdf5'],
            ['label' => 'Kepala Keluarga', 'value' => $keluargaCount, 'unit' => 'KK', 'icon' => 'fa-user-friends', 'color' => '#d97706', 'bg' => '#fffbeb'],
            ['label' => 'Surat Tercetak', 'value' => $suratCount, 'unit' => 'Berkas', 'icon' => 'fa-file-signature', 'color' => '#0284c7', 'bg' => '#f0f9ff'],
            ['label' => 'Kelompok Warga', 'value' => $kelompokCount, 'unit' => 'Kelompok', 'icon' => 'fa-people-carry', 'color' => '#0d9488', 'bg' => '#f0fdfa'],
            ['label' => 'Rumah Tangga (RTM)', 'value' => $rtmCount, 'unit' => 'RTM', 'icon' => 'fa-home', 'color' => '#0891b2', 'bg' => '#ecfeff'],
            ['label' => 'Program Bantuan', 'value' => $bantuanCount, 'unit' => 'Program', 'icon' => 'fa-hand-holding-heart', 'color' => '#059669', 'bg' => '#ecfdf5'],
            ['label' => 'Layanan Mandiri', 'value' => $mandiriCount, 'unit' => 'Warga', 'icon' => 'fa-id-badge', 'color' => '#062f3f', 'bg' => '#f1f5f9'],
        ];
    } catch (\Throwable $e) {
        $statsData = [];
    }
@endphp

@if (!empty($statsData))
    <section class="babang-stat-section">
        <div class="babang-container">
            <div class="babang-stat-grid">
                @foreach ($statsData as $stat)
                    <div class="babang-stat-card">
                        <div class="babang-stat-icon" style="background-color: {{ $stat['bg'] }}; color: {{ $stat['color'] }};">
                            <i class="fas {{ $stat['icon'] }}"></i>
                        </div>
                        <div style="min-width: 0;">
                            <div class="babang-stat-number gov-counter" data-target="{{ $stat['value'] }}">
                                {{ number_format($stat['value'], 0, ',', '.') }}
                                <span class="stat-unit" style="font-size: 11px; font-weight: 700; color: #94a3b8; margin-left: 2px;">{{ $stat['unit'] }}</span>
                            </div>
                            <div class="babang-stat-label">{{ $stat['label'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
