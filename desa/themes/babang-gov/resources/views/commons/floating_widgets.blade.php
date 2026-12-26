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
        <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:8px;margin-bottom:8px;border-bottom:1px solid #f1f5f9;">
            <span style="font-size:0.75rem;font-weight:800;color:#062f3f;"><i class="fas fa-chart-line" style="color:#0e7490;margin-right:6px;"></i> Statistik Pengunjung</span>
            <span style="width:8px;height:8px;border-radius:50%;background:#14b8a6;display:inline-block;"></span>
        </div>
        <div style="display:flex;flex-direction:column;gap:7px;font-size:0.75rem;">
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <span style="color:#64748b;">Hari Ini</span>
                <strong style="color:#062f3f;">{{ number_format($vHariIni, 0, ',', '.') }}</strong>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <span style="color:#64748b;">Kemarin</span>
                <strong style="color:#062f3f;">{{ number_format($vKemarin, 0, ',', '.') }}</strong>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;padding-top:6px;border-top:1px solid #f1f5f9;">
                <span style="color:#475569;font-weight:600;">Total Kunjungan</span>
                <strong style="color:#0e7490;">{{ number_format($vTotal, 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>

    <button id="babangVisitorToggle" type="button" class="babang-visitor-pill" aria-label="Statistik Pengunjung">
        <span class="babang-visitor-icon">
            <i class="fas fa-chart-bar"></i>
        </span>
        <div style="text-align:left;line-height:1.15;">
            <div style="font-size:10px;font-weight:600;color:#bae6fd;">Pengunjung Hari Ini</div>
            <div style="font-size:0.84rem;font-weight:900;color:#ffffff;">{{ number_format($vHariIni, 0, ',', '.') }}</div>
        </div>
        <i id="babangVisitorChevron" class="fas fa-chevron-up" style="font-size:10px;color:#bae6fd;margin-left:2px;transition:transform 0.2s;"></i>
    </button>
</div>

<!-- FLOATING ACCESSIBILITY WIDGET (BOTTOM-RIGHT) -->
<div class="babang-floating-a11y notranslate" translate="no">
    <div id="babangA11yPanel" class="babang-a11y-panel">
        <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:10px;margin-bottom:12px;border-bottom:1px solid #f1f5f9;">
            <span style="font-size:0.75rem;font-weight:800;color:#062f3f;">
                <i class="fas fa-universal-access" style="color:#0e7490;margin-right:6px;"></i> Menu Aksesibilitas
            </span>
            <button id="a11yReset" type="button" style="font-size:11px;font-weight:700;color:#e11d48;background:none;border:none;cursor:pointer;">Reset</button>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;padding:8px 10px;border-radius:12px;background:#f8fafc;border:1px solid #e2e8f0;">
            <span style="font-size:0.75rem;font-weight:700;color:#062f3f;">Ukuran Teks</span>
            <div style="display:flex;align-items:center;gap:6px;">
                <button id="a11yFontDec" type="button" style="width:28px;height:28px;border-radius:8px;background:#fff;border:1px solid #cbd5e1;font-size:0.75rem;font-weight:800;color:#062f3f;cursor:pointer;">A-</button>
                <span id="a11yFontVal" style="font-size:11px;font-weight:700;color:#0e7490;min-width:36px;text-align:center;">100%</span>
                <button id="a11yFontInc" type="button" style="width:28px;height:28px;border-radius:8px;background:#fff;border:1px solid #cbd5e1;font-size:0.75rem;font-weight:800;color:#062f3f;cursor:pointer;">A+</button>
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:8px;">
            <button type="button" class="babang-a11y-opt" data-a11y-toggle="contrast">
                <span><i class="fas fa-adjust" style="margin-right:6px;"></i> Kontras Tinggi</span>
                <i class="fas fa-toggle-on"></i>
            </button>
            <button type="button" class="babang-a11y-opt" data-a11y-toggle="grayscale">
                <span><i class="fas fa-eye" style="margin-right:6px;"></i> Mode Abu-abu</span>
                <i class="fas fa-toggle-on"></i>
            </button>
            <button type="button" class="babang-a11y-opt" data-a11y-toggle="underline">
                <span><i class="fas fa-underline" style="margin-right:6px;"></i> Garis Bawah Tautan</span>
                <i class="fas fa-toggle-on"></i>
            </button>
        </div>
    </div>

    <div class="babang-floating-right-stack">
        <button id="babangBackToTop" type="button" class="babang-back-top" title="Kembali ke Atas" aria-label="Kembali ke Atas">
            <i class="fas fa-arrow-up"></i>
        </button>

        <button id="babangA11yToggle" type="button" class="babang-a11y-btn" title="Menu Aksesibilitas" aria-label="Menu Aksesibilitas">
            <i class="fas fa-universal-access"></i>
        </button>
    </div>
</div>
