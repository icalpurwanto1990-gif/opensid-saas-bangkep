@php
    $vHariIni = 1;
    $vKemarin = 0;
    $vTotal = 1;
    try {
        if (!empty($statistik_pengunjung) && is_array($statistik_pengunjung)) {
            $vHariIni = (int) ($statistik_pengunjung['hari_ini'] ?? 1);
            $vKemarin = (int) ($statistik_pengunjung['kemarin'] ?? 0);
            $vTotal   = (int) ($statistik_pengunjung['total'] ?? max(1, $vHariIni));
        } elseif (class_exists(\Illuminate\Support\Facades\DB::class) && \Illuminate\Support\Facades\Schema::hasTable('sys_traffic')) {
            $today = date('Y-m-d');
            $yesterday = date('Y-m-d', strtotime('-1 day'));
            $vHariIni = (int) (\Illuminate\Support\Facades\DB::table('sys_traffic')->where('Tanggal', $today)->sum('Jumlah') ?: 1);
            $vKemarin = (int) \Illuminate\Support\Facades\DB::table('sys_traffic')->where('Tanggal', $yesterday)->sum('Jumlah');
            $vTotal   = (int) (\Illuminate\Support\Facades\DB::table('sys_traffic')->sum('Jumlah') ?: $vHariIni);
        }
    } catch (\Throwable $e) {
        $vHariIni = 1;
        $vTotal = 1;
    }
@endphp

<!-- FLOATING VISITOR COUNTER (BOTTOM-LEFT) -->
<div class="babang-floating-visitor notranslate" translate="no">
    <div id="babangVisitorPopover" class="babang-visitor-popover">
        <div class="flex items-center justify-between pb-2 mb-2 border-b border-slate-100">
            <span class="text-xs font-extrabold text-[#062f3f]"><i class="fas fa-chart-line text-[#0e7490] mr-1.5"></i> Statistik Pengunjung</span>
            <span class="w-2 h-2 rounded-full bg-[#14b8a6]"></span>
        </div>
        <div class="space-y-2 text-xs">
            <div class="flex items-center justify-between">
                <span class="text-slate-500">Hari Ini</span>
                <strong class="text-[#062f3f]">{{ number_format($vHariIni, 0, ',', '.') }}</strong>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-slate-500">Kemarin</span>
                <strong class="text-[#062f3f]">{{ number_format($vKemarin, 0, ',', '.') }}</strong>
            </div>
            <div class="flex items-center justify-between pt-1.5 border-t border-slate-100">
                <span class="text-slate-600 font-semibold">Total Kunjungan</span>
                <strong class="text-[#0e7490]">{{ number_format($vTotal, 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>

    <button id="babangVisitorToggle" type="button" class="babang-visitor-pill" aria-label="Statistik Pengunjung">
        <span class="w-8 h-8 rounded-full bg-white/15 flex items-center justify-center text-[#7dd3fc] text-sm">
            <i class="fas fa-chart-bar"></i>
        </span>
        <div class="text-left leading-tight">
            <div class="text-[10px] font-semibold text-sky-200">Pengunjung Hari Ini</div>
            <div class="text-sm font-black text-white">{{ number_format($vHariIni, 0, ',', '.') }}</div>
        </div>
        <i id="babangVisitorChevron" class="fas fa-chevron-up text-[10px] text-sky-200 ml-1 transition-transform duration-200"></i>
    </button>
</div>

<!-- FLOATING ACCESSIBILITY WIDGET (BOTTOM-RIGHT) -->
<div class="babang-floating-a11y notranslate" translate="no">
    <div id="babangA11yPanel" class="babang-a11y-panel">
        <div class="flex items-center justify-between pb-2.5 mb-3 border-b border-slate-100">
            <span class="text-xs font-extrabold text-[#062f3f]">
                <i class="fas fa-universal-access text-[#0e7490] mr-1.5"></i> Menu Aksesibilitas
            </span>
            <button id="a11yReset" type="button" class="text-[10px] font-bold text-rose-600 hover:underline">Reset</button>
        </div>

        <!-- Font Scale -->
        <div class="flex items-center justify-between mb-2.5 p-2 rounded-xl bg-slate-50 border border-slate-200">
            <span class="text-xs font-bold text-[#062f3f]">Ukuran Teks</span>
            <div class="flex items-center gap-1.5">
                <button id="a11yFontDec" type="button" class="w-7 h-7 rounded-lg bg-white border border-slate-200 text-xs font-extrabold text-[#062f3f] hover:border-[#0e7490]">A-</button>
                <span id="a11yFontVal" class="text-[11px] font-bold text-[#0e7490] w-9 text-center">100%</span>
                <button id="a11yFontInc" type="button" class="w-7 h-7 rounded-lg bg-white border border-slate-200 text-xs font-extrabold text-[#062f3f] hover:border-[#0e7490]">A+</button>
            </div>
        </div>

        <div class="space-y-2">
            <button type="button" class="babang-a11y-opt" data-a11y-toggle="contrast">
                <span><i class="fas fa-adjust mr-1.5"></i> Kontras Tinggi</span>
                <i class="fas fa-toggle-on text-sm"></i>
            </button>
            <button type="button" class="babang-a11y-opt" data-a11y-toggle="grayscale">
                <span><i class="fas fa-eye mr-1.5"></i> Mode Abu-abu</span>
                <i class="fas fa-toggle-on text-sm"></i>
            </button>
            <button type="button" class="babang-a11y-opt" data-a11y-toggle="underline">
                <span><i class="fas fa-underline mr-1.5"></i> Garis Bawah Tautan</span>
                <i class="fas fa-toggle-on text-sm"></i>
            </button>
        </div>
    </div>

    <button id="babangA11yToggle" type="button" class="babang-a11y-btn" title="Menu Aksesibilitas" aria-label="Menu Aksesibilitas">
        <i class="fas fa-universal-access"></i>
    </button>
</div>
