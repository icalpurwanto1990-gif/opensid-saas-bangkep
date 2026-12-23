@if (!empty($aparatur_desa['daftar_perangkat']) && is_array($aparatur_desa['daftar_perangkat']))
    <section id="aparatur" class="babang-section babang-section-white">
        <div class="babang-container">
            <div class="babang-head-row">
                <div>
                    <div class="babang-section-badge">
                        <i class="fas fa-users-cog babang-accent-gold"></i>
                        <span>Jajaran Pamong</span>
                    </div>
                    <h2 class="babang-section-title">
                        Aparatur Pemerintah <span class="babang-accent-teal">Desa {{ ucwords($desa['nama_desa'] ?? 'Babang') }}</span>
                    </h2>
                    <p class="babang-section-sub">Struktur organisasi dan jajaran pamong desa yang berdedikasi melayani segenap warga Desa {{ ucwords($desa['nama_desa'] ?? 'Babang') }}.</p>
                </div>
                <a href="{{ site_url('pemerintah') }}" class="btn-babang-outline" style="flex-shrink: 0;">
                    Struktur Lengkap <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
                </a>
            </div>

            <div class="babang-grid-pamong">
                @foreach (array_slice($aparatur_desa['daftar_perangkat'], 0, 6) as $pamong)
                    <div class="babang-pamong-card">
                        <img src="{{ $pamong['foto'] }}" alt="{{ $pamong['nama'] }}"
                             class="babang-pamong-photo"
                             onerror="this.src='{{ base_url('assets/images/kuser.png') }}'">
                        <h4 class="babang-pamong-name" title="{{ $pamong['nama'] }}">{{ $pamong['nama'] }}</h4>
                        <div class="babang-pamong-role" title="{{ $pamong['jabatan'] }}">
                            {{ $pamong['jabatan'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
