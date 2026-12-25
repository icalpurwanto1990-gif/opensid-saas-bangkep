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

use App\Models\IndeksDesa;
use App\Models\Menu;

defined('BASEPATH') || exit('No direct script access allowed');

class Idm extends Web_Controller
{
    public function index($tahun = null)
    {
        $menuAktif = Menu::active()
            ->where(static function ($query) use ($tahun): void {
                $query->where('link', 'indeks-desa')
                    ->orWhere('link', 'like', 'indeks-desa/%')
                    ->orWhere('link', 'status-idm')
                    ->orWhere('link', 'like', 'status-idm/%');

                if ($tahun !== null && $tahun !== '') {
                    $query->orWhere('link', 'status-idm/' . $tahun);
                }
            })
            ->exists();

        if (! $menuAktif) {
            view('theme::menu_not_active');

            exit;
        }

        IndeksDesa::ensureTableExists();

        $riwayat = IndeksDesa::orderByDesc('tahun')->get();
        $record  = null;

        if ($tahun !== null && is_numeric($tahun)) {
            $record = $riwayat->firstWhere('tahun', (int) $tahun);
        } elseif ($riwayat->isNotEmpty()) {
            $record = $riwayat->first();
        }

        $selectedTahun = $record
            ? (int) $record->tahun
            : (is_numeric($tahun) ? (int) $tahun : (int) date('Y'));

        return view('theme::partials.idm.index', [
            'tahun'       => $selectedTahun,
            'record'      => $record,
            'riwayat'     => $riwayat,
            'dimensiMeta' => IndeksDesa::dimensiMeta(),
        ]);
    }
}
