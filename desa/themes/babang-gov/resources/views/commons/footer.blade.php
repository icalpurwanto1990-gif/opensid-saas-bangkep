@php
    $namaDesa = $desa['nama_desa'] ?? 'Babang';
    $namaKec = $desa['nama_kecamatan'] ?? 'Bulagi Selatan';
    $namaKab = $desa['nama_kabupaten'] ?? 'Banggai Kepulauan';
    $alamatKantor = $desa['alamat_kantor'] ?? $desa['kantor_desa'] ?? 'Jl. Trans Bulagi Selatan, Desa Babang, Kec. Bulagi Selatan';
    $telepon = $desa['telepon'] ?? '';
    $emailDesa = $desa['email_desa'] ?? '';
    $kodepos = $desa['kode_pos'] ?? '94882';
@endphp

<!-- OCEAN WAVE SVG DIVIDER -->
<div class="babang-footer-wave">
    <svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,32 C240,78 480,0 720,38 C960,76 1200,12 1440,42 L1440,80 L0,80 Z" fill="#062f3f"></path>
    </svg>
</div>

<footer class="babang-footer">
    <div class="babang-container">
        <div class="babang-grid-footer">
            <!-- 1. Identitas Desa -->
            <div style="display:flex;flex-direction:column;gap:14px;">
                <div style="display:flex;align-items:center;gap:12px;">
                    <img src="{{ gambar_desa($desa['logo']) }}" alt="Logo Desa {{ ucwords($namaDesa) }}" class="babang-footer-logo">
                    <div>
                        <span class="babang-brand-badge">PEMERINTAH DESA</span>
                        <div style="font-size:1.2rem;font-weight:900;color:#ffffff;margin-top:2px;">DESA {{ strtoupper($namaDesa) }}</div>
                    </div>
                </div>
                <p style="font-size:0.78rem;color:rgba(224,242,254,0.78);line-height:1.65;margin:0;">
                    Portal Informasi &amp; Pelayanan Digital Resmi Desa {{ ucwords($namaDesa) }}, Kecamatan {{ ucwords($namaKec) }}, Kabupaten {{ ucwords($namaKab) }}. Mewujudkan tata kelola desa pesisir yang transparan, inovatif, dan melayani.
                </p>
                <div>
                    <span style="display:inline-flex;align-items:center;gap:8px;padding:6px 14px;border-radius:9999px;background:rgba(255,255,255,0.1);color:#f5b82e;font-size:0.75rem;font-weight:700;border:1px solid rgba(125,211,252,0.22);">
                        <i class="fas fa-check-circle" style="color:#14b8a6;"></i> Portal Pelayanan Terpadu
                    </span>
                </div>
            </div>

            <!-- 2. Kantor & Jam Pelayanan -->
            <div>
                <h4>Kantor &amp; Jam Pelayanan</h4>
                <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:12px;font-size:0.78rem;color:rgba(224,242,254,0.85);">
                    <li style="display:flex;align-items:flex-start;gap:10px;">
                        <i class="fas fa-map-marker-alt babang-accent-gold" style="margin-top:4px;flex-shrink:0;"></i>
                        <span>{{ $alamatKantor }}, Kode Pos {{ $kodepos }}</span>
                    </li>
                    @if ($telepon)
                        <li style="display:flex;align-items:center;gap:10px;">
                            <i class="fas fa-phone-alt" style="color:#14b8a6;flex-shrink:0;"></i>
                            <a href="tel:{{ $telepon }}">{{ $telepon }}</a>
                        </li>
                    @endif
                    @if ($emailDesa)
                        <li style="display:flex;align-items:center;gap:10px;">
                            <i class="far fa-envelope" style="color:#7dd3fc;flex-shrink:0;"></i>
                            <a href="mailto:{{ $emailDesa }}">{{ $emailDesa }}</a>
                        </li>
                    @endif
                    <li style="display:flex;align-items:flex-start;gap:10px;">
                        <i class="far fa-clock babang-accent-gold" style="margin-top:4px;flex-shrink:0;"></i>
                        <div>
                            <div style="font-weight:700;color:#ffffff;">Jam Kerja Kantor Desa:</div>
                            <div style="color:rgba(186,230,253,0.78);">Senin – Kamis : 08:00 – 15:30 WITA</div>
                            <div style="color:rgba(186,230,253,0.78);">Jumat : 08:00 – 11:30 WITA</div>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- 3. Tautan Penting -->
            <div>
                <h4>Tautan Penting</h4>
                <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:10px;font-size:0.78rem;">
                    <li><a href="https://bangkepkab.go.id" target="_blank" rel="noopener" style="display:flex;align-items:center;gap:8px;"><i class="fas fa-angle-right babang-accent-gold"></i> Pemkab Banggai Kepulauan</a></li>
                    <li><a href="{{ site_url('diskominfo') }}" style="display:flex;align-items:center;gap:8px;"><i class="fas fa-angle-right babang-accent-gold"></i> Diskominfo Bangkep</a></li>
                    <li><a href="https://kemendesa.go.id" target="_blank" rel="noopener" style="display:flex;align-items:center;gap:8px;"><i class="fas fa-angle-right babang-accent-gold"></i> Kementerian Desa PDTT</a></li>
                    <li><a href="{{ site_url('layanan-mandiri') }}" style="display:flex;align-items:center;gap:8px;"><i class="fas fa-id-card" style="color:#14b8a6;"></i> Masuk Layanan Mandiri</a></li>
                    <li><a href="{{ site_url('pengaduan') }}" style="display:flex;align-items:center;gap:8px;"><i class="fas fa-comment-dots" style="color:#14b8a6;"></i> Pengaduan Warga</a></li>
                    <li><a href="{{ site_url('lapak') }}" style="display:flex;align-items:center;gap:8px;"><i class="fas fa-store babang-accent-gold"></i> Lapak UMKM Desa</a></li>
                </ul>
            </div>

            <!-- 4. Saluran Informasi -->
            <div>
                <h4>Saluran Informasi</h4>
                <p style="font-size:0.78rem;color:rgba(224,242,254,0.8);margin:0 0 12px 0;line-height:1.6;">
                    Ikuti perkembangan kegiatan pembangunan dan pengumuman resmi Desa {{ ucwords($namaDesa) }} melalui kanal media sosial resmi:
                </p>
                <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
                    @if (!empty($sosmed))
                        @foreach ($sosmed as $social)
                            @if ($social['link'])
                                <a href="{{ $social['link'] }}" target="_blank" rel="noopener"
                                   style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.1);border:1px solid rgba(125,211,252,0.22);display:inline-flex;align-items:center;justify-content:center;color:#e0f2fe;"
                                   title="{{ $social['nama'] }}">
                                    <i class="fab fa-{{ strtolower($social['nama']) == 'facebook' ? 'facebook-f' : strtolower($social['nama']) }}"></i>
                                </a>
                            @endif
                        @endforeach
                    @endif
                </div>

                <div style="padding:14px;border-radius:14px;background:rgba(255,255,255,0.06);border:1px solid rgba(125,211,252,0.2);font-size:0.72rem;color:rgba(224,242,254,0.82);line-height:1.55;">
                    <div style="font-weight:700;color:#f5b82e;margin-bottom:4px;"><i class="fas fa-shield-alt" style="margin-right:4px;"></i> Transparansi Publik</div>
                    Masyarakat berhak mendapatkan informasi publik desa secara transparan dan akuntabel sesuai amanat UU No. 6 Tahun 2014 tentang Desa.
                </div>
            </div>
        </div>

        <!-- Footer Bottom Bar -->
        <div class="babang-footer-bottom">
            <div>
                &copy; {{ date('Y') }} Pemerintah Desa {{ ucwords($namaDesa) }}. Hak cipta dilindungi undang-undang.
            </div>
            <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:8px;font-size:0.75rem;">
                <span>Portal Resmi: <strong style="color:#ffffff;">Desa {{ ucwords($namaDesa) }}</strong></span>
                <span style="opacity:0.35;">|</span>
                <span>Didukung oleh <strong style="color:#f5b82e;">Pemerintah Desa {{ ucwords($namaDesa) }} &amp; Diskominfo Bangkep</strong></span>
            </div>
        </div>
    </div>
</footer>
