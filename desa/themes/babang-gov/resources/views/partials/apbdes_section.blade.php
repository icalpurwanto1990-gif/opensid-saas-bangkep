@php
    $tahunAnggaran = setting('apbdes_tahun') ?: date('Y');
    $lat = $desa['lat'] ?? '-1.5432';
    $lng = $desa['lng'] ?? '122.9445';
    $namaDesa = $desa['nama_desa'] ?? 'Babang';
    $alamatKantor = $desa['alamat_kantor'] ?? $desa['kantor_desa'] ?? 'Jl. Trans Bulagi Selatan, Desa Babang';
@endphp

<section id="transparansi" class="py-16 babang-section-ice border-y border-sky-100/80">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            <!-- Left: Transparansi Keuangan APBDes (7 cols) -->
            <div class="lg:col-span-7 flex flex-col justify-between">
                <div>
                    <div class="babang-section-badge mb-3">
                        <i class="fas fa-chart-pie text-[#f5b82e]"></i>
                        <span>Akuntabilitas Publik</span>
                    </div>
                    <h2 class="text-2xl md:text-3xl font-black text-[#062f3f]">Transparansi APBDes {{ $tahunAnggaran }}</h2>
                    <p class="text-xs md:text-sm text-slate-500 mt-1 mb-6">Laporan keterbukaan anggaran pendapatan, belanja, dan pembiayaan pembangunan Desa {{ ucwords($namaDesa) }}.</p>

                    @if (!empty($transparansi) && is_array($transparansi))
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @if (isset($transparansi['pendapatan']))
                                <div class="p-5 rounded-[20px] bg-white border border-slate-200/80 shadow-sm">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-xs font-bold uppercase tracking-wider text-[#059669]">Pendapatan</span>
                                        <span class="w-7 h-7 rounded-full bg-emerald-50 text-[#059669] flex items-center justify-center text-xs"><i class="fas fa-arrow-down"></i></span>
                                    </div>
                                    <div class="text-lg font-extrabold text-[#062f3f] mb-1">{{ rupiah($transparansi['pendapatan']['anggaran'] ?? 0) }}</div>
                                    <div class="text-[11px] text-slate-500 mb-2">Realisasi: {{ $transparansi['pendapatan']['persen'] ?? 0 }}%</div>
                                    <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                                        <div class="bg-[#059669] h-full rounded-full" style="width: {{ min(100, $transparansi['pendapatan']['persen'] ?? 0) }}%;"></div>
                                    </div>
                                </div>
                            @endif

                            @if (isset($transparansi['belanja']))
                                <div class="p-5 rounded-[20px] bg-white border border-slate-200/80 shadow-sm">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Belanja</span>
                                        <span class="w-7 h-7 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center text-xs"><i class="fas fa-arrow-up"></i></span>
                                    </div>
                                    <div class="text-lg font-extrabold text-[#062f3f] mb-1">{{ rupiah($transparansi['belanja']['anggaran'] ?? 0) }}</div>
                                    <div class="text-[11px] text-slate-500 mb-2">Realisasi: {{ $transparansi['belanja']['persen'] ?? 0 }}%</div>
                                    <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                                        <div class="bg-[#f5b82e] h-full rounded-full" style="width: {{ min(100, $transparansi['belanja']['persen'] ?? 0) }}%;"></div>
                                    </div>
                                </div>
                            @endif

                            @if (isset($transparansi['pembiayaan']))
                                <div class="p-5 rounded-[20px] bg-white border border-slate-200/80 shadow-sm">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-xs font-bold uppercase tracking-wider text-[#0e7490]">Pembiayaan</span>
                                        <span class="w-7 h-7 rounded-full bg-cyan-50 text-[#0e7490] flex items-center justify-center text-xs"><i class="fas fa-balance-scale"></i></span>
                                    </div>
                                    <div class="text-lg font-extrabold text-[#062f3f] mb-1">{{ rupiah($transparansi['pembiayaan']['anggaran'] ?? 0) }}</div>
                                    <div class="text-[11px] text-slate-500 mb-2">Realisasi: {{ $transparansi['pembiayaan']['persen'] ?? 0 }}%</div>
                                    <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                                        <div class="bg-[#0e7490] h-full rounded-full" style="width: {{ min(100, $transparansi['pembiayaan']['persen'] ?? 0) }}%;"></div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="p-6 rounded-[20px] bg-white border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-center gap-5">
                            <div class="w-14 h-14 rounded-2xl bg-[#f0f9ff] text-[#0e7490] flex items-center justify-center text-2xl shrink-0">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            <div>
                                <h4 class="text-base font-extrabold text-[#062f3f]">Keterbukaan Informasi Pengelolaan Dana Desa</h4>
                                <p class="text-xs text-slate-500 mt-1">Data realisasi pelaksanaan anggaran pendapatan dan belanja desa dikelola secara transparan melalui Sistem Keuangan Desa (Siskeudes) dan Portal Informasi Desa Babang.</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="pt-6">
                    <a href="{{ site_url('apbdes') }}" class="btn-babang-primary !text-xs">
                        <i class="fas fa-file-alt"></i> Lihat Detail Laporan APBDes
                    </a>
                </div>
            </div>

            <!-- Right: Peta Wilayah Desa Babang (5 cols) -->
            <div class="lg:col-span-5 flex flex-col justify-between">
                <div>
                    <div class="babang-section-badge mb-3">
                        <i class="fas fa-map-marked-alt text-[#14b8a6]"></i>
                        <span>Geografis &amp; Wilayah</span>
                    </div>
                    <h2 class="text-2xl md:text-3xl font-black text-[#062f3f]">Peta Wilayah Desa</h2>
                    <p class="text-xs md:text-sm text-slate-500 mt-1 mb-4">Lokasi kantor desa, batas wilayah administratif, dan pemetaan potensi ruang Desa {{ ucwords($namaDesa) }}.</p>

                    <div class="relative rounded-[20px] overflow-hidden border border-slate-200 bg-white shadow-md aspect-[16/10]">
                        <iframe width="100%" height="100%" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"
                                src="https://www.openstreetmap.org/export/embed.html?bbox=122.84%2C-1.60%2C123.04%2C-1.48&amp;layer=mapnik&amp;marker={{ $lat }}%2C{{ $lng }}"
                                class="w-full h-full border-0" loading="lazy">
                        </iframe>
                        <div class="absolute bottom-2.5 left-2.5 right-2.5 bg-[#062f3f]/90 backdrop-blur-md text-white p-2.5 sm:p-3 rounded-[14px] border border-sky-300/25 flex flex-wrap items-center justify-between gap-1 shadow-lg">
                            <div class="flex items-center gap-2 min-w-0">
                                <i class="fas fa-map-pin text-[#f5b82e] shrink-0"></i>
                                <span class="text-[11px] sm:text-xs font-bold truncate">Kantor Desa {{ ucwords($namaDesa) }}</span>
                            </div>
                            <span class="text-[10px] text-sky-200 font-mono shrink-0">{{ $lat }}, {{ $lng }}</span>
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <span class="text-xs text-slate-600 font-medium leading-relaxed">
                        <i class="fas fa-building text-[#0e7490] mr-1"></i> {{ $alamatKantor }}
                    </span>
                    <a href="{{ site_url('peta') }}" class="btn-babang-green w-full sm:w-auto !text-xs shrink-0">
                        <i class="fas fa-external-link-alt text-xs"></i> Peta Penuh
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
