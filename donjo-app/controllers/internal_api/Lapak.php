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

use App\Http\Transformers\LapakKategoriTransformer;
use App\Http\Transformers\LapakPelapakTransformer;
use App\Http\Transformers\LapakProdukTransformer;
use App\Models\UmkmEksternal;
use App\Repositories\LapakKategoriRepository;
use App\Repositories\LapakPelapakRepository;
use App\Repositories\LapakProdukRepository;

defined('BASEPATH') || exit('No direct script access allowed');

class Lapak extends Api_Controller
{
    public function produk()
    {
        $lapakProduk = new LapakProdukRepository();

        return json($this->fractal($lapakProduk->list(), new LapakProdukTransformer(), 'lapak-produk'));
    }

    public function kategori()
    {
        $lapakKategori = new LapakKategoriRepository();

        return json($this->fractal($lapakKategori->list(), new LapakKategoriTransformer(), 'lapak-kategori'));
    }

    public function pelapak()
    {
        $lapakPelapak = new LapakPelapakRepository();

        return json($this->fractal($lapakPelapak->list(), new LapakPelapakTransformer(), 'lapak-pelapak'));
    }

    public function umkmku()
    {
        UmkmEksternal::ensureTableExists();

        $search   = trim((string) request('search', ''));
        $kategori = trim((string) request('kategori', ''));

        $items = UmkmEksternal::active()
            ->when($search !== '', static function ($q) use ($search): void {
                $q->where(static function ($sub) use ($search): void {
                    $sub->where('nama_produk', 'like', '%' . $search . '%')
                        ->orWhere('nama_toko', 'like', '%' . $search . '%')
                        ->orWhere('kategori', 'like', '%' . $search . '%');
                });
            })
            ->when($kategori !== '', static fn ($q) => $q->where('kategori', $kategori))
            ->orderByDesc('synced_at')
            ->limit(100)
            ->get()
            ->map(static function (UmkmEksternal $row): array {
                return [
                    'id'                  => $row->id,
                    'external_product_id' => $row->external_product_id,
                    'external_store_id'   => $row->external_store_id,
                    'source_system'       => $row->source_system,
                    'nama_produk'         => $row->nama_produk,
                    'kategori'            => $row->kategori,
                    'harga'               => (int) $row->harga,
                    'harga_diskon'        => $row->harga_diskon !== null ? (int) $row->harga_diskon : (int) $row->harga,
                    'satuan'              => $row->satuan,
                    'deskripsi'           => $row->deskripsi,
                    'foto_url'            => $row->foto_url,
                    'product_url'         => $row->product_url,
                    'store_url'           => $row->store_url ?: 'https://umkmku.online/',
                    'nama_toko'           => $row->nama_toko,
                    'nama_pemilik'        => $row->nama_pemilik,
                    'alamat_toko'         => $row->alamat_toko,
                    'lat'                 => $row->lat,
                    'lng'                 => $row->lng,
                    'pesan_wa'            => $row->pesan_wa_url,
                    'synced_at'           => $row->synced_at ? $row->synced_at->format('Y-m-d H:i:s') : null,
                ];
            })
            ->values()
            ->all();

        return json([
            'status' => 'success',
            'source' => UmkmEksternal::SOURCE_UMKMKU,
            'total'  => count($items),
            'data'   => $items,
        ]);
    }
}
