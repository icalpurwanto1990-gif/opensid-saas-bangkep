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

defined('BASEPATH') || exit('No direct script access allowed');

class Idm extends Api_Controller
{
    public function index($tahun = null)
    {
        IndeksDesa::ensureTableExists();

        $record = ($tahun !== null && is_numeric($tahun))
            ? IndeksDesa::where('tahun', (int) $tahun)->first()
            : IndeksDesa::orderByDesc('tahun')->first();

        if (! $record) {
            return json([
                'status'  => 'error',
                'message' => 'Data Indeks Desa untuk tahun tersebut belum tersedia.',
            ], 404);
        }

        return json([
            'status' => 'success',
            'data'   => [
                'id'            => $record->id,
                'tahun'         => $record->tahun,
                'skor_total'    => $record->skor_total,
                'status_desa'   => $record->status_desa,
                'target_status' => $record->target_status,
                'nomor_sk'      => $record->nomor_sk,
                'catatan'       => $record->catatan,
                'sumber_url'    => $record->sumber_url,
                'is_demo'       => (bool) $record->is_demo,
                'dimensi'       => $record->dimensiValues(),
            ],
        ]);
    }
}
