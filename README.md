<p align="center">
  <img src="public/images/jaga-ruang-logo.png" alt="JagaRuang Logo" width="280">
</p>

# Web-Application-Techcomfest-2027_DelNexus — JagaRuang

**JagaRuang** adalah platform layanan pelaporan publik anonim (*Zero-PII*) dan koordinasi intelijen ruang digital untuk membantu masyarakat serta otoritas (**Komdigi**, **Polri**, dan **PPATK**) mendeteksi, memverifikasi, dan menindaklanjuti situs perjudian daring, rekening/e-wallet penampung, akun promosi, serta grup distribusi secara cepat dan akuntabel.

- **Production URL:** https://www.delnexus.my.id
- **Tech Stack:** Laravel 13, PHP 8.4, Blade, Tailwind CSS v4, Alpine.js, Chart.js, Vite 8

---

## Fitur Utama

1. **Portal Transparansi & Cek Target Instan (`/`)**
   - Pemeriksa keamanan tautan, rekening/e-wallet, dan akun media sosial secara *real-time* (`/api/check`).
   - Visualisasi distribusi laporan per platform dan kanal pembayaran terlapor.
   - Open Threat Intelligence Feed JSON read-only (`/api/v1/public-threats`).
2. **Pelaporan Anonim 3 Langkah (`/lapor`)**
   - Tanpa login dan tanpa KTP (*Zero-PII*).
   - **Auto-Defang URL** otomatis (`hxxps://domain[.]tld`) agar tautan berbahaya tidak dapat diklik.
   - **Perisai Privasi Otomatis**: penghapusan metadata EXIF/GPS/perangkat pada gambar (`0 Bytes EXIF`) & segel integritas **SHA-256**.
   - **Smart Duplicate Consolidation**: laporan dengan target sama otomatis digabungkan untuk menaikkan skor prioritas.
3. **Pelacakan Kode Tiket (`/lacak`)**
   - Pelacakan progres 4 tahap secara transparan menggunakan kode tiket anonim.
   - Unduhan dokumen resmi otoritas dan cetak *Surat Keterangan Tindak Lanjut* untuk kasus yang telah selesai.
4. **Panduan Perlindungan (`/edukasi`)**
   - Edukasi anti-phishing dan cara mengenali pola jerat judi daring.
5. **Portal Otoritas & Antrean Prioritas (`/petugas/login`, `/petugas/dashboard`)**
   - Manajemen antrean kasus berbasis **RBAC 4 Instansi** (*Verifikator*, *Komdigi*, *Polri*, *PPATK*).
   - Brankas dokumen (*Document Vault*), pembaruan status dengan *audit trail*, serta ekspor **Dossier Resmi (PDF & CSV)**.

---

## Kredensial Login & Akun Demo Evaluasi (Portal Otoritas)

Untuk menguji seluruh fitur di balik *login wall* (**Dashboard Otoritas**, **Verifikasi Kasus**, **Brankas Dokumen**, dan **Ekspor Dossier PDF/CSV**), akses halaman login di:

- **URL Login:** `/petugas/login` (Produksi: https://www.delnexus.my.id/petugas/login)

Seluruh akun di bawah ini merupakan **akun demo/evaluasi** yang dibuat otomatis oleh `DatabaseSeeder` (bukan kredensial produksi rahasia):

| Peran (Role RBAC) | Instansi | Email | Password | No. Lencana | Hak Akses & Ruang Kerja |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Verifikator** (`verifier`) | Tim Verifikasi Intelijen JagaRuang | `verifikator@jagaruang.id` | `password` | `VR-014` | Antrean laporan masuk & validasi bukti (kontak darurat pelapor tetap terenkripsi/tersembunyi) |
| **Komdigi** (`komdigi`) | Ditjen Aptika Komdigi RI | `komdigi@jagaruang.id` | `password` | `KDG-208` | Fokus pemblokiran situs/domain mirror & akun promosi + akses dekripsi kontak darurat |
| **Polri** (`polri`) | Dittipidsiber Bareskrim Polri | `siber@jagaruang.id` | `password` | `POL-419` | Fokus penyelidikan siber & grup Telegram/WA + akses dekripsi kontak darurat |
| **PPATK** (`ppatk`) | Pusat Pelaporan dan Analisis Transaksi Keuangan (PPATK) | `ppatk@jagaruang.id` | `password` | `PPK-305` | Fokus intelijen aliran dana, rekening bank & e-wallet penampung + akses dekripsi kontak darurat |

### Fitur Evaluasi & Pemisahan Peran (Strict RBAC + Account Chooser SSO)

- **Pemisahan Tugas RBAC Ketat:** Setiap peran memiliki antrean kasus, aksi utama, dan validasi status sendiri di UI maupun backend (`Verifikator` → *Verifikasi & Disposisi*, `Komdigi` → *Blokir / Takedown*, `Polri` → *Proses Lidik / Sidik*, `PPATK` → *Bekukan / Analisis Transaksi*).
- **Google & Apple Account Chooser:** Pada halaman `/petugas/login`, tombol **Google** dan **Apple** membuka modal pemilih akun (*Pilih akun Google* termasuk *"Gunakan akun lain"* serta *Masuk dengan ID Apple* lengkap dengan opsi *"Sembunyikan Email Saya"*) sesuai peran instansi yang dipilih.
- **One-Click Evaluation Login (Backend Route):** Endpoint `POST /petugas/akses-cepat` (`route('login.quick')`) tetap aktif di sisi server dengan parameter `selected_role` (`verifier`, `komdigi`, `polri`, atau `ppatk`) untuk mendukung pengujian otomatis.

### Contoh Kode Tiket Dummy untuk Uji Pelacakan (`/lacak`)

Data awal seeder menggunakan domain sintetis RFC-2606 (`.test` / `.example`) yang aman untuk pengujian:

| Kode Tiket | Kategori | Status | Keterangan |
| :--- | :--- | :--- | :--- |
| `JR-2026-8F92A` | Situs / Link Judi | Selesai Diblokir | Memiliki dokumen resmi PDF & mendukung cetak *Surat Keterangan Tindak Lanjut* |
| `JR-2026-4C19D` | Rekening / E-Wallet Bandar | Diteruskan ke Instansi | Rekening penampung BCA (`PPATK & Polri`) beserta dokumen rekomendasi |
| `JR-2026-9B73E` | Rekening / E-Wallet Bandar | Terverifikasi | Akun e-wallet DANA siap masuk dossier |

---

## Panduan Menjalankan Aplikasi Secara Lokal

### Prasyarat
- **PHP** >= 8.3 (disarankan PHP 8.4+) dengan ekstensi `pdo_sqlite`, `gd`, `mbstring`, `openssl`
- **Composer** >= 2.x
- **Node.js** >= 20.19 / 22.x & **npm**

### Langkah Instalasi

```bash
# 1. Clone repositori
git clone https://github.com/PetraIPNaibaho/delnexus.git
cd delnexus

# 2. Instal dependensi PHP & JavaScript
composer install
npm install

# 3. Salin konfigurasi environment & generate APP_KEY
cp .env.example .env
php artisan key:generate

# 4. Buat file database SQLite (jika memakai SQLite lokal)
touch database/database.sqlite

# 5. Jalankan migrasi & seeder (membuat tabel, 12 kasus dummy, & 4 akun demo otoritas)
php artisan migrate --seed

# 6. Build aset frontend (Tailwind CSS + Vite)
npm run build

# 7. Jalankan server pengembangan lokal
php artisan serve
```

> **Windows (PowerShell):** Ganti `cp .env.example .env` dengan `Copy-Item .env.example .env`, dan ganti `touch database/database.sqlite` dengan `New-Item -ItemType File -Path database/database.sqlite -Force`.

Aplikasi lokal akan berjalan di `http://127.0.0.1:8000`.

### Menjalankan Pengujian Otomatis

```bash
php artisan test
```
