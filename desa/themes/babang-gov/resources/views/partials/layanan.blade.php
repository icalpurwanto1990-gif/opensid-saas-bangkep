<section id="layanan" class="py-16 babang-section-ice border-y border-sky-100/80">
    <div class="container mx-auto px-4 lg:px-8">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <div>
                <div class="babang-section-badge mb-3">
                    <i class="fas fa-concierge-bell text-[#f5b82e]"></i>
                    <span>Administrasi &amp; Pelayanan Warga</span>
                </div>
                <h2 class="text-2xl md:text-4xl font-black text-[#062f3f]">
                    Layanan Terintegrasi <span class="text-[#0e7490]">Desa {{ ucwords($desa['nama_desa'] ?? 'Babang') }}</span>
                </h2>
                <p class="text-xs md:text-sm text-slate-500 mt-1.5">
                    Kemudahan akses mandiri permohonan surat, pengaduan warga, lapak UMKM, transparansi bansos, dan informasi geografis desa.
                </p>
            </div>
            <a href="{{ site_url('layanan-mandiri') }}" class="btn-babang-primary !text-xs shrink-0">
                <span>Masuk Layanan Mandiri</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <!-- 6 Interactive Coastal Service Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="babang-service-card">
                <div>
                    <div class="babang-service-icon" style="background-color: #ecfeff; color: #0e7490;">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <h3 class="babang-service-title">Layanan Surat Mandiri</h3>
                    <p class="babang-service-desc">Permohonan Surat Keterangan Usaha, Domisili, Pengantar SKCK, Kelahiran &amp; Kematian secara online menggunakan PIN Warga.</p>
                </div>
                <a href="{{ site_url('layanan-mandiri') }}" class="btn-babang-primary w-full !text-xs !py-2.5">
                    <i class="fas fa-id-card text-xs"></i> Masuk Layanan Mandiri
                </a>
            </div>

            <div class="babang-service-card">
                <div>
                    <div class="babang-service-icon" style="background-color: #ecfdf5; color: #059669;">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3 class="babang-service-title">Pengaduan Masyarakat</h3>
                    <p class="babang-service-desc">Kanal resmi penyampaian aspirasi, masukan pembangunan, pengaduan pelayanan, dan laporan fasilitas publik langsung ke pemerintah desa.</p>
                </div>
                <a href="{{ site_url('pengaduan') }}" class="btn-babang-green w-full !text-xs !py-2.5">
                    <i class="fas fa-paper-plane text-xs"></i> Kirim Laporan Aspirasi
                </a>
            </div>

            <div class="babang-service-card">
                <div>
                    <div class="babang-service-icon" style="background-color: #fffbeb; color: #d97706;">
                        <i class="fas fa-store"></i>
                    </div>
                    <h3 class="babang-service-title">Lapak Produk UMKM</h3>
                    <p class="babang-service-desc">Etalase digital pemasaran produk lokal olahan hasil laut, perikanan, pertanian, dan kerajinan tangan khas warga Desa {{ ucwords($desa['nama_desa'] ?? 'Babang') }}.</p>
                </div>
                <a href="{{ site_url('lapak') }}" class="btn-babang-outline w-full !text-xs !py-2.5">
                    <i class="fas fa-shopping-basket text-xs"></i> Jelajahi Produk Warga
                </a>
            </div>

            <div class="babang-service-card">
                <div>
                    <div class="babang-service-icon" style="background-color: #f0f9ff; color: #0284c7;">
                        <i class="fas fa-search-location"></i>
                    </div>
                    <h3 class="babang-service-title">Lacak Dokumen Surat</h3>
                    <p class="babang-service-desc">Pantau status verifikasi dan penandatanganan dokumen administrasi Anda secara real-time, mudah, dan transparan.</p>
                </div>
                <a href="{{ site_url('layanan-mandiri') }}" class="btn-babang-outline w-full !text-xs !py-2.5">
                    <i class="fas fa-check-circle text-xs"></i> Cek Status Berkas
                </a>
            </div>

            <div class="babang-service-card">
                <div>
                    <div class="babang-service-icon" style="background-color: #f0fdfa; color: #0d9488;">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h3 class="babang-service-title">Cek Program Bantuan</h3>
                    <p class="babang-service-desc">Keterbukaan informasi penerima manfaat program bantuan sosial (BLT Dana Desa, PKH, BPNT) di Desa {{ ucwords($desa['nama_desa'] ?? 'Babang') }}.</p>
                </div>
                <a href="{{ site_url('bantuan') }}" class="btn-babang-outline w-full !text-xs !py-2.5">
                    <i class="fas fa-users text-xs"></i> Informasi Bantuan Sosial
                </a>
            </div>

            <div class="babang-service-card">
                <div>
                    <div class="babang-service-icon" style="background-color: #ecfeff; color: #0891b2;">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h3 class="babang-service-title">Peta Wilayah &amp; Geografis</h3>
                    <p class="babang-service-desc">Eksplorasi batas wilayah administratif dusun, sarana umum, fasilitas kesehatan, pesisir, dan letak kantor desa secara interaktif.</p>
                </div>
                <a href="{{ site_url('peta') }}" class="btn-babang-outline w-full !text-xs !py-2.5">
                    <i class="fas fa-globe text-xs"></i> Buka Peta Interaktif
                </a>
            </div>
        </div>
    </div>
</section>
