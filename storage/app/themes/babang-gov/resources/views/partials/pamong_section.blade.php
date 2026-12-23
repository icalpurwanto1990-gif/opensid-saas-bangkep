@if (!empty($aparatur_desa['daftar_perangkat']) && is_array($aparatur_desa['daftar_perangkat']))
    <section id="aparatur" class="py-16 bg-white">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                <div>
                    <div class="babang-section-badge mb-3">
                        <i class="fas fa-users-cog text-[#f5b82e]"></i>
                        <span>Jajaran Pamong</span>
                    </div>
                    <h2 class="text-2xl md:text-4xl font-black text-[#062f3f]">
                        Aparatur Pemerintah <span class="text-[#0e7490]">Desa {{ ucwords($desa['nama_desa'] ?? 'Babang') }}</span>
                    </h2>
                    <p class="text-xs md:text-sm text-slate-500 mt-1">Struktur organisasi dan jajaran pamong desa yang berdedikasi melayani segenap warga Desa {{ ucwords($desa['nama_desa'] ?? 'Babang') }}.</p>
                </div>
                <a href="{{ site_url('pemerintah') }}" class="btn-babang-outline !text-xs shrink-0">
                    Struktur Lengkap <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-5">
                @foreach (array_slice($aparatur_desa['daftar_perangkat'], 0, 6) as $pamong)
                    <div class="p-3.5 sm:p-5 rounded-[18px] sm:rounded-[20px] bg-white border border-slate-200/80 shadow-sm text-center transition-all duration-300 hover:-translate-y-1.5 hover:shadow-lg hover:border-[#7dd3fc]">
                        <img src="{{ $pamong['foto'] }}" alt="{{ $pamong['nama'] }}"
                             class="w-16 h-16 sm:w-20 sm:h-20 rounded-full mx-auto mb-2.5 sm:mb-3 object-cover border-2 border-[#0e7490]/25 shadow-sm"
                             onerror="this.src='{{ base_url('assets/images/kuser.png') }}'">
                        <h4 class="text-xs font-extrabold text-[#062f3f] line-clamp-1 mb-1.5" title="{{ $pamong['nama'] }}">{{ $pamong['nama'] }}</h4>
                        <div class="inline-block max-w-full px-2.5 py-0.5 rounded-full text-[10px] font-bold text-[#0e7490] bg-[#f0f9ff] truncate border border-sky-200" title="{{ $pamong['jabatan'] }}">
                            {{ $pamong['jabatan'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
