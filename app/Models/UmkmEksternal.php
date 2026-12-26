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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

defined('BASEPATH') || exit('No direct script access allowed');

class UmkmEksternal extends BaseModel
{
    use ConfigId;

    public const SOURCE_UMKMKU = 'umkmku.online';

    public const SETTING_ENABLED        = 'umkmku_enabled';
    public const SETTING_API_KEY        = 'umkmku_api_key';
    public const SETTING_WEBHOOK_SECRET = 'umkmku_webhook_secret';
    public const SETTING_AUTO_APPROVE   = 'umkmku_auto_approve';
    public const SETTING_PULL_URL       = 'umkmku_pull_url';

    protected $table = 'umkm_eksternal';

    protected $fillable = [
        'config_id',
        'source_system',
        'external_store_id',
        'external_product_id',
        'kode_desa',
        'nama_toko',
        'nama_pemilik',
        'telepon_wa',
        'alamat_toko',
        'lat',
        'lng',
        'nama_produk',
        'kategori',
        'harga',
        'harga_diskon',
        'satuan',
        'deskripsi',
        'foto_url',
        'product_url',
        'store_url',
        'status',
        'synced_at',
    ];

    protected $casts = [
        'config_id'    => 'integer',
        'harga'        => 'integer',
        'harga_diskon' => 'integer',
        'status'       => 'integer',
        'synced_at'    => 'datetime',
    ];

    private static bool $tableEnsured = false;

    /**
     * Pastikan tabel umkm_eksternal tersedia secara idempoten pada DB tenant.
     */
    public static function ensureTableExists(): void
    {
        if (self::$tableEnsured) {
            return;
        }

        if (! Schema::hasTable('umkm_eksternal')) {
            Schema::create('umkm_eksternal', static function (Blueprint $table): void {
                $table->id();
                $table->integer('config_id')->nullable()->index();
                $table->string('source_system', 60)->default(self::SOURCE_UMKMKU);
                $table->string('external_store_id', 80)->nullable()->index();
                $table->string('external_product_id', 80);
                $table->string('kode_desa', 20)->default('7207092015')->index();
                $table->string('nama_toko', 150);
                $table->string('nama_pemilik', 150)->nullable();
                $table->string('telepon_wa', 30)->nullable();
                $table->string('alamat_toko', 255)->nullable();
                $table->string('lat', 30)->nullable();
                $table->string('lng', 30)->nullable();
                $table->string('nama_produk', 150);
                $table->string('kategori', 100)->default('UMKM Mitra');
                $table->unsignedBigInteger('harga')->default(0);
                $table->unsignedBigInteger('harga_diskon')->nullable();
                $table->string('satuan', 50)->default('pcs');
                $table->text('deskripsi')->nullable();
                $table->string('foto_url', 500)->nullable();
                $table->string('product_url', 500)->nullable();
                $table->string('store_url', 500)->nullable();
                $table->tinyInteger('status')->default(1)->index();
                $table->timestamp('synced_at')->nullable();
                $table->timestamps();

                $table->unique(['config_id', 'source_system', 'external_product_id'], 'umkm_eksternal_unique_item');
            });
        }

        self::$tableEnsured = true;
    }

    /**
     * Ambil nilai konfigurasi integrasi umkmku.online dari tabel setting_aplikasi (tanpa secret di repo).
     */
    public static function getConfig(string $key, ?string $default = null): ?string
    {
        if (! Schema::hasTable('setting_aplikasi')) {
            return $default;
        }

        $configId = identitas('id') ?: DB::table('config')->value('id');
        $row      = DB::table('setting_aplikasi')
            ->where('key', $key)
            ->when($configId, static fn ($q) => $q->where('config_id', $configId))
            ->first();

        if (! $row) {
            return $default;
        }

        return (string) ($row->value ?? $default);
    }

    /**
     * Simpan atau perbarui konfigurasi integrasi umkmku.online pada tabel setting_aplikasi.
     */
    public static function setConfig(string $key, ?string $value, string $keterangan = ''): void
    {
        if (! Schema::hasTable('setting_aplikasi')) {
            return;
        }

        $configId = (int) (identitas('id') ?: (DB::table('config')->value('id') ?? 1));
        $exists   = DB::table('setting_aplikasi')
            ->where('key', $key)
            ->where('config_id', $configId)
            ->exists();

        if ($exists) {
            DB::table('setting_aplikasi')
                ->where('key', $key)
                ->where('config_id', $configId)
                ->update(['value' => (string) ($value ?? '')]);
        } else {
            DB::table('setting_aplikasi')->insert([
                'config_id'  => $configId,
                'key'        => $key,
                'value'      => (string) ($value ?? ''),
                'keterangan' => $keterangan,
                'jenis'      => 'text',
                'kategori'   => 'lapak',
            ]);
        }

        try {
            (new SettingAplikasi())->flushQueryCache();
        } catch (\Throwable $e) {
            // Abaikan bila cache tidak aktif
        }
    }

    /**
     * Validasi egress whitelist: hanya izinkan URL HTTPS dari umkmku.online atau subdomainnya (anti-SSRF).
     */
    public static function isAllowedUmkmkuUrl(?string $url): bool
    {
        $url = trim((string) $url);
        if ($url === '' || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        $host   = strtolower((string) parse_url($url, PHP_URL_HOST));

        if ($scheme !== 'https') {
            return false;
        }

        return $host === 'umkmku.online' || str_ends_with($host, '.umkmku.online');
    }

    /**
     * Validasi URL publik (gambar/toko/produk) hanya boleh http(s) valid.
     */
    public static function sanitizePublicUrl(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '' || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return null;
        }
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        return mb_substr($url, 0, 500);
    }

    /**
     * Buat URL WhatsApp siap pakai untuk pemesanan produk.
     */
    public function getPesanWaUrlAttribute(): ?string
    {
        $tel = preg_replace('/[^0-9]/', '', (string) ($this->telepon_wa ?? ''));
        if ($tel === '') {
            return null;
        }
        if (str_starts_with($tel, '0')) {
            $tel = '62' . substr($tel, 1);
        } elseif (! str_starts_with($tel, '62')) {
            $tel = '62' . $tel;
        }

        $pesan = rawurlencode(
            "Halo {$this->nama_toko}, saya melihat produk \"{$this->nama_produk}\" melalui Portal UMKM Desa Babang (terhubung umkmku.online). Apakah produk masih tersedia?"
        );

        return "https://api.whatsapp.com/send?phone={$tel}&text={$pesan}";
    }

    /**
     * Scope produk mitra yang aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Normalisasi dan upsert batch payload dari umkmku.online (mendukung single/batch/nested/flat).
     *
     * @param array<string, mixed> $payload
     *
     * @return array{synced: int, skipped: int, errors: array<int, string>}
     */
    public static function upsertFromPayload(array $payload, bool $autoApprove = true): array
    {
        self::ensureTableExists();

        $desaKode = preg_replace('/[^0-9]/', '', (string) (identitas('kode_desa') ?: '7207092015'));
        $desaSlug = strtolower(trim((string) (identitas('nama_desa') ?: 'babang')));

        // Ekstrak store default level atas (jika format { store: {...}, products: [...] })
        $rootStore = is_array($payload['store'] ?? null) ? $payload['store'] : [];
        $items     = [];

        if (isset($payload['products']) && is_array($payload['products'])) {
            $items = $payload['products'];
        } elseif (isset($payload['data']) && is_array($payload['data'])) {
            $items = array_is_list($payload['data']) ? $payload['data'] : [$payload['data']];
        } elseif (isset($payload['product']) && is_array($payload['product'])) {
            $items = [$payload['product']];
        } elseif (array_is_list($payload)) {
            $items = $payload;
        } else {
            $items = [$payload];
        }

        $items   = array_slice($items, 0, 100); // Batasi maks 100 item per request
        $synced  = 0;
        $skipped = 0;
        $errors  = [];
        $now     = date('Y-m-d H:i:s');

        foreach ($items as $idx => $raw) {
            if (! is_array($raw)) {
                $skipped++;
                continue;
            }

            // Support JSON:API style { id, attributes: {...} } jika umkmku.online memakainya
            $itemStore = is_array($raw['store'] ?? null) ? $raw['store'] : $rootStore;
            $row       = is_array($raw['attributes'] ?? null) ? array_merge(['id' => $raw['id'] ?? null], $raw['attributes']) : $raw;

            // Validasi wilayah (bila field kode_desa / desa dikirim, wajib cocok dengan Desa Babang)
            $itemKode = preg_replace('/[^0-9]/', '', (string) ($row['kode_desa'] ?? ($itemStore['kode_desa'] ?? ($payload['kode_desa'] ?? ''))));
            $itemDesa = strtolower(trim((string) ($row['desa'] ?? ($itemStore['desa'] ?? ($payload['desa'] ?? '')))));

            if ($itemKode !== '' && $desaKode !== '' && $itemKode !== $desaKode) {
                $skipped++;
                $errors[] = "Item #{$idx}: kode_desa ({$itemKode}) bukan wilayah Desa Babang ({$desaKode}).";
                continue;
            }
            if ($itemDesa !== '' && ! str_contains($itemDesa, $desaSlug)) {
                $skipped++;
                $errors[] = "Item #{$idx}: wilayah desa ({$itemDesa}) bukan Desa Babang.";
                continue;
            }

            $extProdId = trim((string) ($row['external_product_id'] ?? $row['product_id'] ?? $row['id'] ?? $row['sku'] ?? ''));
            $namaProd  = mb_substr(trim(strip_tags((string) ($row['nama_produk'] ?? $row['nama'] ?? $row['name'] ?? $row['title'] ?? ''))), 0, 150);

            if ($extProdId === '' || $namaProd === '') {
                $skipped++;
                $errors[] = "Item #{$idx}: id produk dan nama produk wajib diisi.";
                continue;
            }

            $extStoreId = mb_substr(trim((string) ($row['external_store_id'] ?? $row['store_id'] ?? ($itemStore['id'] ?? ''))), 0, 80);
            $namaToko   = mb_substr(trim(strip_tags((string) ($row['nama_toko'] ?? $row['store_name'] ?? ($itemStore['nama'] ?? $itemStore['name'] ?? 'Mitra UMKM Desa Babang')))), 0, 150);
            $namaPemilik = mb_substr(trim(strip_tags((string) ($row['nama_pemilik'] ?? $row['owner'] ?? ($itemStore['pemilik'] ?? $itemStore['owner'] ?? '')))), 0, 150);
            $teleponWa  = mb_substr(preg_replace('/[^0-9+]/', '', (string) ($row['telepon_wa'] ?? $row['whatsapp'] ?? $row['telepon'] ?? ($itemStore['telepon_wa'] ?? $itemStore['whatsapp'] ?? $itemStore['phone'] ?? ''))), 0, 30);
            $alamat     = mb_substr(trim(strip_tags((string) ($row['alamat_toko'] ?? $row['alamat'] ?? ($itemStore['alamat'] ?? $itemStore['address'] ?? '')))), 0, 255);
            $kategori   = mb_substr(trim(strip_tags((string) ($row['kategori'] ?? $row['category'] ?? 'UMKM Mitra'))), 0, 100);
            $satuan     = mb_substr(trim(strip_tags((string) ($row['satuan'] ?? $row['unit'] ?? 'pcs'))), 0, 50);
            $deskripsi  = mb_substr(trim(strip_tags((string) ($row['deskripsi'] ?? $row['description'] ?? ''))), 0, 2000);

            $harga       = max(0, (int) preg_replace('/[^0-9]/', '', (string) ($row['harga'] ?? $row['price'] ?? 0)));
            $rawDiskon   = $row['harga_diskon'] ?? $row['discount_price'] ?? $row['sale_price'] ?? null;
            $hargaDiskon = ($rawDiskon !== null && $rawDiskon !== '')
                ? max(0, (int) preg_replace('/[^0-9]/', '', (string) $rawDiskon))
                : null;
            if ($hargaDiskon !== null && ($hargaDiskon <= 0 || $hargaDiskon >= $harga)) {
                $hargaDiskon = null;
            }

            $fotoUrl    = self::sanitizePublicUrl((string) ($row['foto_url'] ?? $row['image_url'] ?? $row['foto'] ?? $row['thumbnail'] ?? ''));
            $productUrl = self::sanitizePublicUrl((string) ($row['product_url'] ?? $row['url'] ?? ''));
            $storeUrl   = self::sanitizePublicUrl((string) ($row['store_url'] ?? ($itemStore['store_url'] ?? $itemStore['url'] ?? 'https://umkmku.online/')));

            $incomingStatus = isset($row['status']) ? ((int) $row['status'] === 1 ? 1 : 0) : 1;
            $finalStatus    = ($incomingStatus === 1 && $autoApprove) ? 1 : 0;

            $lat = isset($row['lat']) || isset($itemStore['lat']) ? mb_substr(trim((string) ($row['lat'] ?? $itemStore['lat'])), 0, 30) : null;
            $lng = isset($row['lng']) || isset($itemStore['lng']) ? mb_substr(trim((string) ($row['lng'] ?? $itemStore['lng'])), 0, 30) : null;

            self::updateOrCreate(
                [
                    'source_system'       => self::SOURCE_UMKMKU,
                    'external_product_id' => mb_substr($extProdId, 0, 80),
                ],
                [
                    'external_store_id' => $extStoreId !== '' ? $extStoreId : null,
                    'kode_desa'         => $desaKode ?: '7207092015',
                    'nama_toko'         => $namaToko !== '' ? $namaToko : 'Mitra UMKM Desa Babang',
                    'nama_pemilik'      => $namaPemilik !== '' ? $namaPemilik : null,
                    'telepon_wa'        => $teleponWa !== '' ? $teleponWa : null,
                    'alamat_toko'       => $alamat !== '' ? $alamat : null,
                    'lat'               => $lat,
                    'lng'               => $lng,
                    'nama_produk'       => $namaProd,
                    'kategori'          => $kategori !== '' ? $kategori : 'UMKM Mitra',
                    'harga'             => $harga,
                    'harga_diskon'      => $hargaDiskon,
                    'satuan'            => $satuan !== '' ? $satuan : 'pcs',
                    'deskripsi'         => $deskripsi !== '' ? $deskripsi : null,
                    'foto_url'          => $fotoUrl,
                    'product_url'       => $productUrl,
                    'store_url'         => $storeUrl,
                    'status'            => $finalStatus,
                    'synced_at'         => $now,
                ]
            );

            $synced++;
        }

        return [
            'synced'  => $synced,
            'skipped' => $skipped,
            'errors'  => $errors,
        ];
    }
}
