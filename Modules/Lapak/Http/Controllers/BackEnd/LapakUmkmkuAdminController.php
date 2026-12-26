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

use App\Models\UmkmEksternal;
use GuzzleHttp\Client;
use Modules\Lapak\Models\Produk;

defined('BASEPATH') || exit('No direct script access allowed');

class LapakUmkmkuAdminController extends AdminModulController
{
    public $moduleName          = 'Lapak';
    public $modul_ini           = 'lapak';
    public $kategori_pengaturan = 'Lapak';

    public function __construct()
    {
        parent::__construct();
        isCan('b');
    }

    public function index()
    {
        UmkmEksternal::ensureTableExists();

        $data = [
            'navigasi'       => Produk::navigasi(),
            'enabled'        => UmkmEksternal::getConfig(UmkmEksternal::SETTING_ENABLED, '1') === '1',
            'apiKey'         => (string) UmkmEksternal::getConfig(UmkmEksternal::SETTING_API_KEY, ''),
            'webhookSecret'  => (string) UmkmEksternal::getConfig(UmkmEksternal::SETTING_WEBHOOK_SECRET, ''),
            'autoApprove'    => UmkmEksternal::getConfig(UmkmEksternal::SETTING_AUTO_APPROVE, '1') === '1',
            'pullUrl'        => (string) UmkmEksternal::getConfig(UmkmEksternal::SETTING_PULL_URL, ''),
            'items'          => UmkmEksternal::orderByDesc('synced_at')->orderByDesc('id')->get(),
            'kodeDesa'       => identitas('kode_desa') ?: '7207092015',
            'endpointHealth' => site_url('api/v1/umkmku/health'),
            'endpointSync'   => site_url('api/v1/umkmku/sync'),
            'endpointDisc'   => site_url('api/v1/umkmku/disconnect'),
        ];

        return view('lapak::backend.umkmku.index', $data);
    }

    public function simpan(): void
    {
        isCan('u');
        UmkmEksternal::ensureTableExists();

        $enabled     = $this->input->post('umkmku_enabled') === '1' ? '1' : '0';
        $autoApprove = $this->input->post('umkmku_auto_approve') === '1' ? '1' : '0';
        $secret      = mb_substr(trim((string) $this->input->post('umkmku_webhook_secret')), 0, 128);
        $pullUrl     = trim((string) $this->input->post('umkmku_pull_url'));

        if ($pullUrl !== '' && ! UmkmEksternal::isAllowedUmkmkuUrl($pullUrl)) {
            redirect_with('error', 'URL Pull Endpoint tidak diizinkan. Demi keamanan (anti-SSRF), hanya domain https://umkmku.online/... yang diperbolehkan.', 'lapak_admin/integrasi_umkmku');
        }

        UmkmEksternal::setConfig(UmkmEksternal::SETTING_ENABLED, $enabled, 'Status aktif integrasi UMKM umkmku.online');
        UmkmEksternal::setConfig(UmkmEksternal::SETTING_AUTO_APPROVE, $autoApprove, 'Otomatis tayangkan produk dari umkmku.online');
        UmkmEksternal::setConfig(UmkmEksternal::SETTING_WEBHOOK_SECRET, $secret, 'Opsional HMAC secret untuk webhook umkmku.online');
        UmkmEksternal::setConfig(UmkmEksternal::SETTING_PULL_URL, $pullUrl, 'Opsional URL endpoint JSON katalog umkmku.online');

        redirect_with('success', 'Pengaturan integrasi umkmku.online berhasil disimpan.', 'lapak_admin/integrasi_umkmku');
    }

    public function generateKey(): void
    {
        isCan('u');
        UmkmEksternal::ensureTableExists();

        $newKey = 'babang_umkm_' . bin2hex(random_bytes(20));
        UmkmEksternal::setConfig(UmkmEksternal::SETTING_API_KEY, $newKey, 'API Key penerima data webhook dari umkmku.online');
        if (UmkmEksternal::getConfig(UmkmEksternal::SETTING_ENABLED) === null) {
            UmkmEksternal::setConfig(UmkmEksternal::SETTING_ENABLED, '1', 'Status aktif integrasi UMKM umkmku.online');
        }

        redirect_with('success', 'API Key integrasi umkmku.online baru berhasil dibuat. Salin token ini ke konfigurasi webhook di proyek umkmku.online.', 'lapak_admin/integrasi_umkmku');
    }

    public function pull(): void
    {
        isCan('u');
        UmkmEksternal::ensureTableExists();

        $pullUrl = trim((string) UmkmEksternal::getConfig(UmkmEksternal::SETTING_PULL_URL, ''));
        if (! UmkmEksternal::isAllowedUmkmkuUrl($pullUrl)) {
            redirect_with('error', 'URL Pull Endpoint belum diisi atau bukan domain https://umkmku.online/.', 'lapak_admin/integrasi_umkmku');
        }

        $apiKey = trim((string) UmkmEksternal::getConfig(UmkmEksternal::SETTING_API_KEY, ''));

        try {
            $headers = [
                'Accept'     => 'application/json',
                'User-Agent' => 'PortalDesaBabang-UMKM-Sync/1.0',
            ];
            if ($apiKey !== '') {
                $headers['Authorization'] = 'Bearer ' . $apiKey;
                $headers['X-UMKMKU-Key']  = $apiKey;
            }

            $client   = new Client(['timeout' => 10, 'connect_timeout' => 5]);
            $response = $client->get($pullUrl, [
                'headers' => $headers,
                'verify'  => true,
            ]);

            $body = (string) $response->getBody();
            if (strlen($body) > 2 * 1024 * 1024) {
                redirect_with('error', 'Respon endpoint umkmku.online melebihi batas 2 MB.', 'lapak_admin/integrasi_umkmku');
            }

            $payload = json_decode($body, true);
            if (! is_array($payload)) {
                redirect_with('error', 'Endpoint umkmku.online tidak mengembalikan format JSON yang valid.', 'lapak_admin/integrasi_umkmku');
            }

            $autoApprove = UmkmEksternal::getConfig(UmkmEksternal::SETTING_AUTO_APPROVE, '1') === '1';
            $result      = UmkmEksternal::upsertFromPayload($payload, $autoApprove);

            redirect_with('success', "Pull sync umkmku.online berhasil: {$result['synced']} produk tersimpan, {$result['skipped']} dilewati.", 'lapak_admin/integrasi_umkmku');
        } catch (\Throwable $e) {
            log_message('error', 'Pull sync umkmku.online gagal: ' . $e->getMessage());
            redirect_with('error', 'Gagal menarik data dari umkmku.online: ' . $e->getMessage(), 'lapak_admin/integrasi_umkmku');
        }
    }

    public function status(int $id): void
    {
        isCan('u');
        UmkmEksternal::ensureTableExists();

        $item = UmkmEksternal::find($id);
        if (! $item) {
            redirect_with('error', 'Data produk mitra tidak ditemukan.', 'lapak_admin/integrasi_umkmku');
        }

        $item->status = $item->status == 1 ? 0 : 1;
        $item->save();

        redirect_with('success', 'Status tayang produk mitra berhasil diperbarui.', 'lapak_admin/integrasi_umkmku');
    }

    public function hapus(int $id): void
    {
        isCan('h');
        UmkmEksternal::ensureTableExists();

        UmkmEksternal::where('id', $id)->delete();
        redirect_with('success', 'Data produk mitra berhasil dihapus.', 'lapak_admin/integrasi_umkmku');
    }
}
