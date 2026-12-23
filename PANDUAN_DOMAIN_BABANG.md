# 🌐 Panduan Aktivasi Domain Resmi `babang-bulagiselatan.desa.id`

Dokumen ini memandu aktivasi domain resmi **Pemerintah Desa Babang, Kec. Bulagi Selatan, Kab. Banggai Kepulauan** pada VPS Staging/Produksi (`148.230.102.95`).

---

## 1. Status Kesiapan Server (Sudah Terpasang Otomatis)

Seluruh persiapan sisi aplikasi & server VPS **sudah aktif siap pakai (*plug-and-play*)**:
- **Virtual Host Nginx Host Ubuntu**: `/etc/nginx/sites-available/babang-bulagiselatan.desa.id` → meneruskan trafik ke kontainer portal Desa Babang (`127.0.0.1:8091`) secara terisolasi tanpa mengganggu *Labotan Plus* (`:8090`).
- **Reverse Proxy HTTPS Detection**: `APP_URL` otomatis membaca header `X-Forwarded-Proto: https` sehingga bebas *mixed-content* saat HTTPS aktif.
- **Multi-Tenant Domain Mapping**: `babang-bulagiselatan.desa.id` dan `www.babang-bulagiselatan.desa.id` langsung mengarah ke database `opensid_babang` dan tema `babang-gov`.
- **Akses Staging Sementara (Aktif Sekarang)**:
  - Portal Publik: `http://148.230.102.95:8091/`
  - Admin Desa: `http://148.230.102.95:8091/index.php/siteman`
  - Command Center Diskominfo: `http://148.230.102.95:8091/index.php/diskominfo`

---

## 2. Pengaturan DNS (Setelah Pengajuan `.desa.id` Disetujui PANDI / Kominfo)

Masuk ke panel DNS domain `babang-bulagiselatan.desa.id` (registrar `.desa.id` / Cloudflare) lalu tambahkan record berikut:

| Tipe | Nama / Host | Target / Value | TTL | Catatan |
| :--- | :--- | :--- | :--- | :--- |
| **A** | `@` *(root)* | `148.230.102.95` | Auto / 300 | Wajib — IPv4 VPS |
| **A** | `www` | `148.230.102.95` | Auto / 300 | Wajib jika ingin `www.babang-bulagiselatan.desa.id` aktif |
| **AAAA** *(opsional)* | `@` | `2a02:4780:59:5421::1` | Auto / 300 | IPv6 VPS (opsional) |

> **Catatan jika memakai Cloudflare Proxy (Awan Oranye):**
> Set mode SSL/TLS Cloudflare ke **Full (Strict)** setelah Certbot aktif, atau **Flexible** sementara sebelum Certbot diterbitkan. Header `X-Forwarded-Proto: https` sudah didukung penuh oleh aplikasi.

---

## 3. Aktivasi SSL HTTPS Otomatis (1 Perintah di VPS)

Begitu DNS sudah propagasi (`ping babang-bulagiselatan.desa.id` mengarah ke `148.230.102.95`), cukup jalankan **1 perintah** berikut di terminal SSH VPS (`ssh -p 2222 root@148.230.102.95`):

```bash
sudo bash /var/www/opensid-saas/scripts/setup_domain_babang.sh
```

Skrip tersebut akan otomatis:
1. Memverifikasi propagasi DNS ke `148.230.102.95`.
2. Menerbitkan sertifikat SSL gratis **Let's Encrypt** via Certbot untuk `babang-bulagiselatan.desa.id` (dan `www`).
3. Mengaktifkan pengalihan otomatis HTTP → HTTPS (`https://babang-bulagiselatan.desa.id`).

---

## 4. Uji Simulasi Domain Sebelum DNS Aktif

Anda dapat menguji bahwa vhost domain sudah siap di VPS kapan saja lewat terminal:

```bash
curl -I -H "Host: babang-bulagiselatan.desa.id" http://148.230.102.95/
```

Jika hasilnya **`HTTP/1.1 200 OK`**, berarti server VPS sudah 100% siap menerima domain `babang-bulagiselatan.desa.id` begitu disetujui PANDI.
