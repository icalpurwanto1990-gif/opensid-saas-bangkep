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

defined('BASEPATH') || exit('No direct script access allowed');

class Umkmku extends Api_Controller
{
    /**
     * GET /api/v1/umkmku/health
     * Cek kesiapan endpoint integrasi UMKM Desa Babang <-> umkmku.online (tanpa bocor kredensial).
     */
    public function health()
    {
        UmkmEksternal::ensureTableExists();
        $enabled = UmkmEksternal::getConfig(UmkmEksternal::SETTING_ENABLED, '1') === '1';
        $hasKey  = trim((string) UmkmEksternal::getConfig(UmkmEksternal::SETTING_API_KEY, '')) !== '';

        return json([
            'status'              => 'ok',
            'source_partner'      => UmkmEksternal::SOURCE_UMKMKU,
            'desa'                => identitas('nama_desa') ?: 'Babang',
            'kode_desa'           => identitas('kode_desa') ?: '7207092015',
            'integration_enabled' => $enabled,
            'api_key_configured'  => $hasKey,
            'contract_version'    => '1.0',
            'endpoints'           => [
                'sync'       => site_url('api/v1/umkmku/sync'),
                'disconnect' => site_url('api/v1/umkmku/disconnect'),
                'catalog'    => site_url('internal_api/lapak/umkmku'),
            ],
        ]);
    }

    /**
     * POST /api/v1/umkmku/sync
     * Menerima push/webhook katalog toko & produk dari umkmku.online secara idempoten.
     */
    public function sync()
    {
        $rawBody = (string) file_get_contents('php://input');
        $authErr = $this->verifyAuth($rawBody);
        if ($authErr !== null) {
            return $authErr;
        }

        if (strlen($rawBody) > 2 * 1024 * 1024) {
            return json(['status' => 'error', 'message' => 'Ukuran payload melebihi batas 2 MB.'], 413);
        }

        $payload = json_decode($rawBody, true);
        if (! is_array($payload)) {
            return json(['status' => 'error', 'message' => 'Payload JSON tidak valid.'], 422);
        }

        $autoApprove = UmkmEksternal::getConfig(UmkmEksternal::SETTING_AUTO_APPROVE, '1') === '1';
        $result      = UmkmEksternal::upsertFromPayload($payload, $autoApprove);

        $this->log_request();

        return json([
            'status'  => 'success',
            'message' => "Sinkronisasi selesai: {$result['synced']} produk tersimpan, {$result['skipped']} dilewati.",
            'data'    => $result,
        ]);
    }

    /**
     * POST /api/v1/umkmku/disconnect
     * Menonaktifkan produk atau seluruh toko bila pelapak memutus integrasi dari umkmku.online.
     */
    public function disconnect()
    {
        $rawBody = (string) file_get_contents('php://input');
        $authErr = $this->verifyAuth($rawBody);
        if ($authErr !== null) {
            return $authErr;
        }

        $payload = json_decode($rawBody, true);
        if (! is_array($payload)) {
            return json(['status' => 'error', 'message' => 'Payload JSON tidak valid.'], 422);
        }

        UmkmEksternal::ensureTableExists();

        $prodId  = trim((string) ($payload['external_product_id'] ?? $payload['product_id'] ?? ''));
        $storeId = trim((string) ($payload['external_store_id'] ?? $payload['store_id'] ?? ''));

        if ($prodId === '' && $storeId === '') {
            return json(['status' => 'error', 'message' => 'Harap sertakan external_product_id atau external_store_id.'], 422);
        }

        $query = UmkmEksternal::where('source_system', UmkmEksternal::SOURCE_UMKMKU);
        if ($prodId !== '') {
            $query->where('external_product_id', $prodId);
        } else {
            $query->where('external_store_id', $storeId);
        }

        $affected = $query->update(['status' => 0]);

        return json([
            'status'      => 'success',
            'message'     => "{$affected} produk mitra dinonaktifkan.",
            'deactivated' => $affected,
        ]);
    }

    /**
     * Verifikasi aktifnya integrasi, Bearer / X-UMKMKU-Key (constant-time), dan opsional HMAC-SHA256.
     */
    private function verifyAuth(string $rawBody)
    {
        UmkmEksternal::ensureTableExists();

        if (UmkmEksternal::getConfig(UmkmEksternal::SETTING_ENABLED, '1') !== '1') {
            return json(['status' => 'error', 'message' => 'Integrasi umkmku.online sedang dinonaktifkan oleh Admin Desa.'], 403);
        }

        $expectedKey = trim((string) UmkmEksternal::getConfig(UmkmEksternal::SETTING_API_KEY, ''));
        if ($expectedKey === '') {
            return json(['status' => 'error', 'message' => 'API Key belum dibuat oleh Admin Desa. Silakan generate di Admin > Lapak > Integrasi umkmku.online.'], 503);
        }

        $providedKey = $this->extractApiKey();
        if ($providedKey === '' || ! hash_equals($expectedKey, $providedKey)) {
            return json(['status' => 'error', 'message' => 'Unauthorized: API Key tidak valid atau tidak disertakan.'], 401);
        }

        $webhookSecret = trim((string) UmkmEksternal::getConfig(UmkmEksternal::SETTING_WEBHOOK_SECRET, ''));
        if ($webhookSecret !== '') {
            $sigHeader = trim((string) ($this->input->get_request_header('X-UMKMKU-Signature', true) ?: ($_SERVER['HTTP_X_UMKMKU_SIGNATURE'] ?? '')));
            $expected  = 'sha256=' . hash_hmac('sha256', $rawBody, $webhookSecret);
            if ($sigHeader === '' || ! hash_equals($expected, $sigHeader)) {
                return json(['status' => 'error', 'message' => 'Unauthorized: X-UMKMKU-Signature tidak valid.'], 401);
            }
        }

        return null;
    }

    private function extractApiKey(): string
    {
        $headerKey = trim((string) ($this->input->get_request_header('X-UMKMKU-Key', true) ?: ($_SERVER['HTTP_X_UMKMKU_KEY'] ?? '')));
        if ($headerKey !== '') {
            return $headerKey;
        }

        $auth = trim((string) ($this->input->get_request_header('Authorization', true) ?: ($_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '')));
        if (stripos($auth, 'Bearer ') === 0) {
            return trim(substr($auth, 7));
        }

        return '';
    }
}
