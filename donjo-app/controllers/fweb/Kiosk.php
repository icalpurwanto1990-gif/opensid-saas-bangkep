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
use App\Models\IndeksDesa;
use App\Models\UmkmEksternal;
use Modules\Lapak\Models\Produk;

defined('BASEPATH') || exit('No direct script access allowed');

class Kiosk extends Web_Controller
{
    public function index()
    {
        $indeksDesa = null;
        try {
            IndeksDesa::ensureTableExists();
            $indeksDesa = IndeksDesa::orderByDesc('tahun')->first();
        } catch (\Throwable $e) {
            log_message('error', 'Kiosk IndeksDesa: ' . $e->getMessage());
        }

        $beritaTerbaru = collect();
        try {
            $beritaTerbaru = Artikel::where('enabled', 1)
                ->orderByDesc('tgl_upload')
                ->limit(4)
                ->get(['id', 'judul', 'slug', 'tgl_upload', 'hit']);
        } catch (\Throwable $e) {
            log_message('error', 'Kiosk Artikel: ' . $e->getMessage());
        }

        $produkLokal = collect();
        try {
            $produkLokal = Produk::with(['kategori', 'pelapak.penduduk'])
                ->active()
                ->orderByDesc('updated_at')
                ->limit(4)
                ->get();
        } catch (\Throwable $e) {
            log_message('error', 'Kiosk Produk Lokal: ' . $e->getMessage());
        }

        $produkMitra = collect();
        try {
            UmkmEksternal::ensureTableExists();
            $produkMitra = UmkmEksternal::active()
                ->orderByDesc('synced_at')
                ->limit(4)
                ->get();
        } catch (\Throwable $e) {
            log_message('error', 'Kiosk Produk Mitra: ' . $e->getMessage());
        }

        return view('theme::partials.kiosk.index', [
            'indeksDesa'    => $indeksDesa,
            'beritaTerbaru' => $beritaTerbaru,
            'produkLokal'   => $produkLokal,
            'produkMitra'   => $produkMitra,
        ]);
    }
}
