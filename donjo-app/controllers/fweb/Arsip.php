<?php

/*
 *
 * File ini bagian dari:
 *
 * OpenSID
 *
 * Sistem informasi desa sumber terbuka untuk memajukan desa
 *
 * Aplikasi dan source code ini dirilis berdasarkan lisensi GPL V3
 *
 * Hak Cipta 2009 - 2015 Combine Resource Institution (http://lumbungkomunitas.net/)
 * Hak Cipta 2016 - 2025 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
 *
 * Dengan ini diberikan izin, secara gratis, kepada siapa pun yang mendapatkan salinan
 * dari perangkat lunak ini dan file dokumentasi terkait ("Aplikasi Ini"), untuk diperlakukan
 * tanpa batasan, termasuk hak untuk menggunakan, menyalin, mengubah dan/atau mendistribusikan,
 * asal tunduk pada syarat berikut:
 *
 * Pemberitahuan hak cipta di atas dan pemberitahuan izin ini harus disertakan dalam
 * setiap salinan atau bagian penting Aplikasi Ini. Barang siapa yang menghapus atau menghilangkan
 * pemberitahuan ini melanggar ketentuan lisensi Aplikasi Ini.
 *
 * PERANGKAT LUNAK INI DISEDIAKAN "SEBAGAIMANA ADANYA", TANPA JAMINAN APA PUN, BAIK TERSURAT MAUPUN
 * TERSIRAT. PENULIS ATAU PEMEGANG HAK CIPTA SAMA SEKALI TIDAK BERTANGGUNG JAWAB ATAS KLAIM, KERUSAKAN ATAU
 * KEWAJIBAN APAPUN ATAS PENGGUNAAN ATAU LAINNYA TERKAIT APLIKASI INI.
 *
 * @package   OpenSID
 * @author    Tim Pengembang OpenDesa
 * @copyright Hak Cipta 2009 - 2015 Combine Resource Institution (http://lumbungkomunitas.net/)
 * @copyright Hak Cipta 2016 - 2025 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
 * @license   http://www.gnu.org/licenses/gpl.html GPL V3
 * @link      https://github.com/OpenSID/OpenSID
 *
 */

use App\Models\Artikel;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;

defined('BASEPATH') || exit('No direct script access allowed');

class Arsip extends Web_Controller
{
    public function index(): void
    {
        $cari         = trim((string) request()->get('cari', ''));
        $kategoriSlug = trim((string) request()->get('kategori', ''));
        $tahun        = (int) request()->get('tahun', 0);
        $urut         = (string) request()->get('urut', 'terbaru');
        $currentPage  = max(1, (int) request()->get('page', 1));

        if (! in_array($urut, ['terbaru', 'terpopuler', 'terlama'], true)) {
            $urut = 'terbaru';
        }

        // Base scope seluruh artikel aktif yang sudah terbit
        $baseScope = static fn () => Artikel::query()
            ->enable()
            ->diunggahSekarang()
            ->artikelStatis();

        // Metrik ringkas untuk Hero Header Portal Berita
        $totalSemuaArtikel = (int) $baseScope()->count();
        $totalPembaca      = (int) $baseScope()->sum('hit');

        // Daftar tahun arsip yang tersedia (descending)
        $tahunList = $baseScope()
            ->selectRaw('DISTINCT YEAR(tgl_upload) as thn')
            ->orderByDesc('thn')
            ->pluck('thn')
            ->filter()
            ->map(static fn ($y) => (int) $y)
            ->values()
            ->all();

        // Daftar kategori aktif beserta jumlah artikel terbit per kategori
        $countsByKategori = $baseScope()
            ->select('id_kategori', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('id_kategori')
            ->pluck('jumlah', 'id_kategori');

        $kategoriList = Kategori::query()
            ->where('enabled', 1)
            ->orderBy('urut')
            ->get(['id', 'kategori', 'slug'])
            ->map(static function ($kat) use ($countsByKategori) {
                $kat->jumlah_artikel = (int) ($countsByKategori[$kat->id] ?? 0);

                return $kat;
            })
            ->filter(static fn ($kat) => $kat->jumlah_artikel > 0)
            ->values();

        $activeKategoriObj = null;
        if ($kategoriSlug !== '') {
            $activeKategoriObj = Kategori::query()
                ->where('enabled', 1)
                ->where(static function ($q) use ($kategoriSlug): void {
                    $q->where('slug', $kategoriSlug);
                    if (ctype_digit($kategoriSlug)) {
                        $q->orWhere('id', (int) $kategoriSlug);
                    }
                })
                ->first();
        }

        // Tentukan Berita Sorotan (Featured) pada umpan default (tanpa filter)
        // ID featured selalu dikecualikan dari grid pada semua halaman umpan default agar tidak duplikat antar halaman
        $isDefaultFeed   = ($cari === '' && $kategoriSlug === '' && $tahun === 0 && $urut === 'terbaru');
        $headlineArtikel = null;

        if ($isDefaultFeed && $totalSemuaArtikel > 0) {
            $headlineArtikel = $baseScope()
                ->withOnly(['author', 'category'])
                ->sitemap()
                ->orderByRaw('CASE WHEN headline = 1 THEN 0 ELSE 1 END')
                ->orderByDesc('tgl_upload')
                ->first();
        }

        $featuredArtikel = ($currentPage === 1) ? $headlineArtikel : null;

        // Query utama daftar artikel (terfilter & terpaginasi)
        $query = $baseScope()
            ->withOnly(['author', 'category'])
            ->sitemap();

        if ($cari !== '') {
            $query->where(static function ($q) use ($cari): void {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('isi', 'like', "%{$cari}%");
            });
        }

        if ($activeKategoriObj) {
            $query->where('id_kategori', $activeKategoriObj->id);
        } elseif ($kategoriSlug !== '') {
            // Slug tidak ditemukan -> pastikan 0 hasil (bukan tampil semua)
            $query->whereRaw('1 = 0');
        }

        if ($tahun > 0) {
            $query->whereYear('tgl_upload', $tahun);
        }

        // Kecualikan artikel sorotan di seluruh halaman umpan default agar tidak muncul ganda
        if ($headlineArtikel) {
            $query->where('artikel.id', '!=', $headlineArtikel->id);
        }

        match ($urut) {
            'terpopuler' => $query->orderByDesc('hit')->orderByDesc('tgl_upload'),
            'terlama'    => $query->orderBy('tgl_upload', 'asc'),
            default      => $query->orderByDesc('tgl_upload'),
        };

        $baseRoute = str_starts_with(trim(request()->path(), '/'), 'berita') ? 'berita' : 'arsip';

        $artikelPaginator = $query
            ->paginate(9)
            ->withPath(site_url($baseRoute))
            ->appends(request()->except('page'));

        view('theme::partials.arsip.index', [
            'title'             => 'Portal Berita ' . ucwords(setting('sebutan_desa')) . ' ' . ucwords($this->header['desa']['nama_desa'] ?? 'Babang'),
            'artikelList'       => $artikelPaginator,
            'featuredArtikel'   => $featuredArtikel,
            'kategoriList'      => $kategoriList,
            'activeKategoriObj' => $activeKategoriObj,
            'tahunList'         => $tahunList,
            'totalSemuaArtikel' => $totalSemuaArtikel,
            'totalPembaca'      => $totalPembaca,
            'cari'              => $cari,
            'kategoriSlug'      => $kategoriSlug,
            'tahun'             => $tahun,
            'urut'              => $urut,
            'baseRoute'         => $baseRoute,
        ]);
    }
}
