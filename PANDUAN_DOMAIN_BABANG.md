# 🌐 Panduan Domain Resmi & SSL Cloudflare `babang-bulagiselatan.desa.id`

Dokumen ini merupakan panduan operasional domain produksi resmi **Pemerintah Desa Babang, Kec. Bulagi Selatan, Kab. Banggai Kepulauan** pada VPS `148.230.102.95` melalui **Cloudflare Proxy**.

---

## 1. Status Arsitektur Produksi (Aktif & Terisolasi)

- **Domain Resmi**: `https://babang-bulagiselatan.desa.id` & `https://www.babang-bulagiselatan.desa.id`
- **Nameserver (`domain.go.id`)**: Cloudflare (`ivan.ns.cloudflare.com`, `raphaela.ns.cloudflare.com`)
- **Host Reverse Proxy (Ubuntu Nginx)**: `/etc/nginx/sites-available/babang-bulagiselatan.desa.id` → meneruskan ke kontainer portal Desa Babang (`127.0.0.1:8091`), terisolasi penuh dari `umkmku.online` (*Labotan Plus*, `127.0.0.1:8100–8102`) dan `diskominfo-app` (`:8080`).
- **Cloudflare-Aware HTTPS**:
  - Host Nginx mempertahankan header `X-Forwarded-Proto`, `CF-Visitor`, dan `CF-Connecting-IP` dari Cloudflare sehingga bebas *mixed-content*.
  - Certbot Let's Encrypt Origin SSL diterbitkan dengan opsi `--no-redirect` agar kompatibel dengan seluruh mode SSL Cloudflare (**Flexible**, **Full**, maupun **Full (Strict)**) tanpa risiko *infinite redirect loop* (`ERR_TOO_MANY_REDIRECTS`).
- **Akses Utama**:
  - **Portal Web Publik**: `https://babang-bulagiselatan.desa.id/`
  - **Layanan Mandiri Warga**: `https://babang-bulagiselatan.desa.id/index.php/layanan-mandiri/masuk`
  - **Portal Admin Desa**: `https://babang-bulagiselatan.desa.id/index.php/siteman`
  - **Command Center Diskominfo**: `https://babang-bulagiselatan.desa.id/index.php/diskominfo/login`
  - **Fallback Staging IP**: `http://148.230.102.95:8091/`

---

## 2. Pengaturan Rekomendasi di Dashboard Cloudflare

1. **DNS → Records** *(Sudah aktif)*:
   - `A` | `@` → `148.230.102.95` | **Proxied (Awan Oranye)**
   - `A` | `www` → `148.230.102.95` | **Proxied (Awan Oranye)**
2. **SSL/TLS → Edge Certificates**:
   - Pastikan **Universal SSL** berstatus **`Active`**.
   - Aktifkan **Always Use HTTPS** (ON) agar pengunjung `http://` otomatis diarahkan ke `https://` di sisi edge Cloudflare.
3. **SSL/TLS → Overview**:
   - Setelah sertifikat SSL Origin Let's Encrypt aktif di VPS port `443`, pilih mode **`Full (Strict)`** untuk enkripsi ujung-ke-ujung (*end-to-end*) paling aman. *(Mode `Flexible` atau `Full` juga tetap bekerja tanpa error).*

---

## 3. Pemeliharaan & Pembaruan Sertifikat SSL Origin

Sertifikat SSL Origin Let's Encrypt diperbarui otomatis via `certbot.timer` dan juga dicek secara idempoten oleh skrip:

```bash
sudo bash /var/www/opensid-saas/scripts/setup_domain_babang.sh
```
