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
use App\Models\SettingAplikasi;

defined('BASEPATH') || exit('No direct script access allowed');

class Status_desa extends Admin_Controller
{
    public $modul_ini     = 'info-desa';
    public $sub_modul_ini = 'status-desa';

    public function __construct()
    {
        parent::__construct();
        isCan('b');
    }

    public function index()
    {
        if (session('navigasi') == 'sdgs') {
            return $this->sdgs();
        }

        return $this->idm();
    }

    public function simpan_indeks(): void
    {
        isCan('u');
        IndeksDesa::ensureTableExists();

        $maxTahun = (int) date('Y') + 2;
        $tahun    = (int) $this->input->post('tahun');
        if ($tahun < 2020 || $tahun > $maxTahun) {
            redirect_with('error', "Tahun penilaian Indeks Desa harus antara 2020 hingga {$maxTahun}.");
        }

        $parseScore = static function ($raw): ?float {
            if ($raw === null || trim((string) $raw) === '') {
                return null;
            }
            $normalized = str_replace(',', '.', trim((string) $raw));
            if (! is_numeric($normalized)) {
                return null;
            }
            $val = (float) $normalized;
            if ($val < 0.0 || $val > 100.0) {
                return null;
            }

            return round($val, 2);
        };

        $dimensiScores = [];
        foreach (IndeksDesa::dimensiMeta() as $meta) {
            $col   = $meta['column'];
            $score = $parseScore($this->input->post($col));
            if ($score === null) {
                redirect_with('error', "Skor dimensi {$meta['label']} wajib diisi dengan angka antara 0 sampai 100.");
            }
            $dimensiScores[$col] = $score;
        }

        $rawTotal  = $this->input->post('skor_total');
        $skorTotal = ($rawTotal !== null && trim((string) $rawTotal) !== '')
            ? $parseScore($rawTotal)
            : IndeksDesa::hitungSkorTotal($dimensiScores);

        if ($skorTotal === null) {
            redirect_with('error', 'Skor Total Indeks Desa harus berupa angka antara 0 sampai 100.');
        }

        $rawStatus  = trim((string) $this->input->post('status_desa'));
        $statusDesa = in_array($rawStatus, IndeksDesa::STATUS_LIST, true)
            ? $rawStatus
            : IndeksDesa::klasifikasiStatus($skorTotal);

        $rawTarget    = mb_substr(trim(strip_tags((string) $this->input->post('target_status'))), 0, 60);
        $targetStatus = $rawTarget !== '' ? $rawTarget : IndeksDesa::targetBerikutnya($statusDesa);

        $rawNomorSk = mb_substr(trim(strip_tags((string) $this->input->post('nomor_sk'))), 0, 150);
        $nomorSk    = $rawNomorSk !== '' ? $rawNomorSk : null;

        $rawCatatan = mb_substr(trim(strip_tags((string) $this->input->post('catatan'))), 0, 2000);
        $catatan    = $rawCatatan !== '' ? $rawCatatan : null;

        $rawUrl    = trim((string) $this->input->post('sumber_url'));
        $sumberUrl = (
            $rawUrl !== ''
            && filter_var($rawUrl, FILTER_VALIDATE_URL) !== false
            && preg_match('#^https?://#i', $rawUrl) === 1
        ) ? mb_substr($rawUrl, 0, 255) : IndeksDesa::DEFAULT_SUMBER_URL;

        IndeksDesa::updateOrCreate(
            ['tahun' => $tahun],
            array_merge($dimensiScores, [
                'skor_total'    => $skorTotal,
                'status_desa'   => $statusDesa,
                'target_status' => $targetStatus,
                'nomor_sk'      => $nomorSk,
                'catatan'       => $catatan,
                'sumber_url'    => $sumberUrl,
                'is_demo'       => false,
            ])
        );

        SettingAplikasi::where('key', 'tahun_idm')->update(['value' => (string) $tahun]);
        (new SettingAplikasi())->flushQueryCache();
        set_session('tahun', $tahun);
        set_session('navigasi', 'idm');

        redirect_with('success', "Data Indeks Desa (6 Dimensi) tahun {$tahun} berhasil disimpan dan dipublikasikan.");
    }

    public function hapus_indeks(int $tahun): void
    {
        isCan('h');
        IndeksDesa::ensureTableExists();

        $deleted = IndeksDesa::where('tahun', $tahun)->delete();
        if ($deleted > 0) {
            if ((int) session('tahun') === $tahun) {
                $this->session->unset_userdata('tahun');
            }
            set_session('navigasi', 'idm');

            redirect_with('success', "Data Indeks Desa tahun {$tahun} berhasil dihapus.");
        }

        redirect_with('error', "Data Indeks Desa tahun {$tahun} tidak ditemukan.");
    }

    public function perbarui_idm(int $tahun): void
    {
        set_session('tahun', $tahun);
        set_session('navigasi', 'idm');

        redirect_with('error', 'API IDM lama (idm.kemendesa.go.id) sudah tidak tersedia karena Kemendesa beralih ke Indeks Desa (6 Dimensi) pada id.kemendesa.go.id. Silakan perbarui skor langsung melalui formulir Indeks Desa di bawah.');
    }

    public function simpan(int $tahun): void
    {
        isCan('u');
        SettingAplikasi::where('key', 'tahun_idm')->update(['value' => $tahun]);
        set_session('tahun', $tahun);
        (new SettingAplikasi())->flushQueryCache();
        redirect_with('success', 'Berhasil Simpan Tahun Aktif Indeks Desa');
    }

    public function perbarui_bps()
    {
        if ($this->input->is_ajax_request()) {
            return json([
                'status' => true,
            ]);
        }

        return json([
            'status'  => false,
            'message' => 'Akses tidak di ijinkan',
        ]);
    }

    public function perbarui_sdgs(): void
    {
        set_session('navigasi', 'sdgs');

        if (cek_koneksi_internet()) {
            $kode_desa = identitas()->kode_desa_bps;
            $cache     = 'sdgs_' . $kode_desa . '.json';

            // Cek server Kemendes sebelum hapus cache
            try {
                $client = new GuzzleHttp\Client();
                $client->get(config_item('api_sdgs') . $kode_desa, [
                    'headers' => [
                        'X-Requested-With' => 'XMLHttpRequest',
                    ],
                    'verify' => false,
                ]);

                $this->cache->file->delete($cache);

                redirect_with('success', 'Berhasil Perbarui Data');
            } catch (\Throwable $e) {
                log_message('error', $e->getMessage());
            }
        }

        redirect_with('error', 'Tidak dapat mengambil data SDGs, silakan coba lagi.');
    }

    public function navigasi($navigasi = 'idm'): void
    {
        redirect_with('navigasi', $navigasi);
    }

    private function idm()
    {
        IndeksDesa::ensureTableExists();

        $riwayat        = IndeksDesa::orderByDesc('tahun')->get();
        $requestedTahun = $this->input->post('tahun') ?? $this->input->get('tahun');

        if ($requestedTahun !== null && is_numeric($requestedTahun)) {
            $tahun = (int) $requestedTahun;
            set_session('tahun', $tahun);
        } elseif (session('tahun') !== null && is_numeric(session('tahun'))) {
            $tahun = (int) session('tahun');
        } elseif ($riwayat->isNotEmpty()) {
            $tahun = (int) $riwayat->first()->tahun;
        } else {
            $tahun = (int) (setting('tahun_idm') ?: date('Y'));
        }

        $maxTahun = (int) date('Y') + 1;
        $tahun    = max(2020, min($maxTahun + 1, $tahun));

        $record = $riwayat->firstWhere('tahun', $tahun);

        $tahunOptions = range($maxTahun, 2024);
        foreach ($riwayat as $row) {
            if (! in_array((int) $row->tahun, $tahunOptions, true)) {
                $tahunOptions[] = (int) $row->tahun;
            }
        }
        if (! in_array($tahun, $tahunOptions, true)) {
            $tahunOptions[] = $tahun;
        }
        rsort($tahunOptions);

        $data = [
            'tahun'         => $tahun,
            'record'        => $record,
            'riwayat'       => $riwayat,
            'dimensiMeta'   => IndeksDesa::dimensiMeta(),
            'statusList'    => IndeksDesa::STATUS_LIST,
            'tahunOptions'  => $tahunOptions,
            'identitasDesa' => identitas(),
        ];

        return view('admin.status_desa.idm', $data);
    }

    private function sdgs()
    {
        set_session('navigasi', 'sdgs');

        $data = [
            'sdgs'          => sdgs(),
            'kode_desa'     => identitas('kode_desa'),
            'kode_desa_bps' => identitas('kode_desa_bps'),
        ];

        return view('admin.status_desa.sdgs', $data);
    }
}
