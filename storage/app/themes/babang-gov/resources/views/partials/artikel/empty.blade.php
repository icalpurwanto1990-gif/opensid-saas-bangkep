@php
    $activeQuery = trim((string) ($cariQuery ?? $cari ?? request('cari', '')));
@endphp

<div class="babang-empty-state">
    <div class="babang-empty-icon">
        <i class="fas {{ $activeQuery !== '' ? 'fa-search' : 'fa-newspaper' }}"></i>
    </div>

    @if ($activeQuery !== '')
        <h3 class="babang-empty-title">Tidak ditemukan berita untuk "{{ $activeQuery }}"</h3>
        <p class="babang-empty-desc">
            Coba gunakan kata kunci yang lebih singkat atau umum (misalnya: <strong>Babang</strong>, <strong>Layanan</strong>, <strong>Digital</strong>, atau <strong>APBDes</strong>).
        </p>
        <div class="babang-empty-actions">
            <a href="{{ site_url('/') }}#berita" class="btn-babang-primary">
                <i class="fas fa-newspaper"></i> Lihat Semua Berita
            </a>
            <a href="{{ site_url('/') }}" class="btn-babang-outline">
                <i class="fas fa-home"></i> Kembali ke Beranda
            </a>
        </div>
    @else
        <h3 class="babang-empty-title">Belum ada artikel pada {{ $title ?? 'kategori ini' }}</h3>
        <p class="babang-empty-desc">
            Berita dan informasi terbaru Pemerintah Desa Babang akan segera dipublikasikan di halaman ini.
        </p>
        <div class="babang-empty-actions">
            <a href="{{ site_url('arsip') }}" class="btn-babang-primary">
                <i class="fas fa-archive"></i> Lihat Arsip Berita
            </a>
            <a href="{{ site_url('/') }}" class="btn-babang-outline">
                <i class="fas fa-home"></i> Kembali ke Beranda
            </a>
        </div>
    @endif
</div>
