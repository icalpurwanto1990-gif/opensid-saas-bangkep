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

namespace App\Models;

use App\Traits\ConfigId;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

defined('BASEPATH') || exit('No direct script access allowed');

class IndeksDesa extends BaseModel
{
    use ConfigId;

    public const DEFAULT_SUMBER_URL = 'https://id.kemendesa.go.id/';

    public const STATUS_LIST = [
        'Desa Mandiri',
        'Desa Maju',
        'Desa Berkembang',
        'Desa Tertinggal',
        'Desa Sangat Tertinggal',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'indeks_desa';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'config_id',
        'tahun',
        'skor_layanan_dasar',
        'skor_sosial',
        'skor_ekonomi',
        'skor_lingkungan',
        'skor_aksesibilitas',
        'skor_tata_kelola',
        'skor_total',
        'status_desa',
        'target_status',
        'nomor_sk',
        'catatan',
        'sumber_url',
        'is_demo',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'config_id'          => 'integer',
        'tahun'              => 'integer',
        'skor_layanan_dasar' => 'float',
        'skor_sosial'        => 'float',
        'skor_ekonomi'       => 'float',
        'skor_lingkungan'    => 'float',
        'skor_aksesibilitas' => 'float',
        'skor_tata_kelola'   => 'float',
        'skor_total'         => 'float',
        'is_demo'            => 'boolean',
    ];

    private static bool $tableEnsured = false;

    /**
     * Pastikan tabel indeks_desa tersedia secara aman & idempoten pada DB tenant.
     */
    public static function ensureTableExists(): void
    {
        if (self::$tableEnsured) {
            return;
        }

        if (! Schema::hasTable('indeks_desa')) {
            Schema::create('indeks_desa', static function (Blueprint $table): void {
                $table->id();
                $table->integer('config_id')->nullable()->index();
                $table->unsignedSmallInteger('tahun');
                $table->decimal('skor_layanan_dasar', 6, 2)->default(0);
                $table->decimal('skor_sosial', 6, 2)->default(0);
                $table->decimal('skor_ekonomi', 6, 2)->default(0);
                $table->decimal('skor_lingkungan', 6, 2)->default(0);
                $table->decimal('skor_aksesibilitas', 6, 2)->default(0);
                $table->decimal('skor_tata_kelola', 6, 2)->default(0);
                $table->decimal('skor_total', 6, 2)->default(0);
                $table->string('status_desa', 40)->default('Desa Berkembang');
                $table->string('target_status', 60)->nullable();
                $table->string('nomor_sk', 150)->nullable();
                $table->text('catatan')->nullable();
                $table->string('sumber_url', 255)->default(self::DEFAULT_SUMBER_URL);
                $table->boolean('is_demo')->default(false);
                $table->timestamps();

                $table->unique(['config_id', 'tahun'], 'indeks_desa_config_tahun_unique');
            });
        }

        self::$tableEnsured = true;
    }

    /**
     * Metadata 6 Dimensi Resmi Indeks Desa (Kemendesa PDTT).
     *
     * @return array<int, array<string, string>>
     */
    public static function dimensiMeta(): array
    {
        return [
            [
                'key'    => 'layanan_dasar',
                'column' => 'skor_layanan_dasar',
                'label'  => 'Layanan Dasar',
                'short'  => 'Layanan Dasar',
                'icon'   => 'fa-heartbeat',
                'color'  => '#0e7490',
                'desc'   => 'Akses dan kualitas pendidikan, kesehatan, serta layanan sosial dasar masyarakat desa.',
            ],
            [
                'key'    => 'sosial',
                'column' => 'skor_sosial',
                'label'  => 'Sosial',
                'short'  => 'Sosial',
                'icon'   => 'fa-users',
                'color'  => '#0284c7',
                'desc'   => 'Ketahanan sosial, modal sosial, partisipasi warga, dan keamanan lingkungan desa.',
            ],
            [
                'key'    => 'ekonomi',
                'column' => 'skor_ekonomi',
                'label'  => 'Ekonomi',
                'short'  => 'Ekonomi',
                'icon'   => 'fa-store',
                'color'  => '#059669',
                'desc'   => 'Keragaman produksi, UMKM/BUMDes, akses perdagangan, dan lembaga keuangan desa.',
            ],
            [
                'key'    => 'lingkungan',
                'column' => 'skor_lingkungan',
                'label'  => 'Lingkungan',
                'short'  => 'Lingkungan',
                'icon'   => 'fa-leaf',
                'color'  => '#16a34a',
                'desc'   => 'Kualitas lingkungan pesisir/darat, pengelolaan sampah, dan tanggap bencana desa.',
            ],
            [
                'key'    => 'aksesibilitas',
                'column' => 'skor_aksesibilitas',
                'label'  => 'Aksesibilitas',
                'short'  => 'Aksesibilitas',
                'icon'   => 'fa-road',
                'color'  => '#d97706',
                'desc'   => 'Kondisi jalan, transportasi, keterjangkauan wilayah, telekomunikasi, dan internet.',
            ],
            [
                'key'    => 'tata_kelola',
                'column' => 'skor_tata_kelola',
                'label'  => 'Tata Kelola Pemerintahan Desa',
                'short'  => 'Tata Kelola',
                'icon'   => 'fa-landmark',
                'color'  => '#1e3a8a',
                'desc'   => 'Kinerja pelayanan pemerintahan desa, transparansi anggaran, dan tata kelola regulasi.',
            ],
        ];
    }

    /**
     * Hitung skor rata-rata 6 dimensi (skala 0–100).
     *
     * @param array<int|string, float|int> $dimensi
     */
    public static function hitungSkorTotal(array $dimensi): float
    {
        if ($dimensi === []) {
            return 0.0;
        }

        $total = 0.0;
        foreach ($dimensi as $nilai) {
            $total += (float) $nilai;
        }

        return round($total / count($dimensi), 2);
    }

    /**
     * Klasifikasi status kemandirian desa berdasarkan skor Indeks Desa (skala 0–100).
     */
    public static function klasifikasiStatus(float $skor): string
    {
        if ($skor >= 80.0) {
            return 'Desa Mandiri';
        }
        if ($skor >= 70.0) {
            return 'Desa Maju';
        }
        if ($skor >= 60.0) {
            return 'Desa Berkembang';
        }
        if ($skor >= 50.0) {
            return 'Desa Tertinggal';
        }

        return 'Desa Sangat Tertinggal';
    }

    /**
     * Tentukan target status berikutnya dari status saat ini.
     */
    public static function targetBerikutnya(string $status): string
    {
        return match ($status) {
            'Desa Sangat Tertinggal' => 'Desa Tertinggal',
            'Desa Tertinggal'        => 'Desa Berkembang',
            'Desa Berkembang'        => 'Desa Maju',
            'Desa Maju'              => 'Desa Mandiri',
            'Desa Mandiri'           => 'Pertahankan Mandiri',
            default                  => 'Desa Mandiri',
        };
    }

    /**
     * Kelas badge semantik untuk tampilan UI.
     */
    public static function statusSlug(string $status): string
    {
        return match ($status) {
            'Desa Mandiri'           => 'mandiri',
            'Desa Maju'              => 'maju',
            'Desa Berkembang'        => 'berkembang',
            'Desa Tertinggal'        => 'tertinggal',
            'Desa Sangat Tertinggal' => 'sangat-tertinggal',
            default                  => 'berkembang',
        };
    }

    /**
     * Daftar 6 dimensi lengkap dengan nilai untuk instance ini.
     *
     * @return array<int, array<string, mixed>>
     */
    public function dimensiValues(): array
    {
        $items = [];
        foreach (self::dimensiMeta() as $meta) {
            $col   = $meta['column'];
            $score = round(max(0.0, min(100.0, (float) ($this->{$col} ?? 0))), 2);

            $items[] = array_merge($meta, [
                'score' => $score,
            ]);
        }

        return $items;
    }
}
