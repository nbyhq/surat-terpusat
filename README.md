<div align="center">

# SURAT TERPUSAT

**Aplikasi pengelolaan surat masuk dan paket untuk mendukung proses pencatatan, monitoring, dan serah terima kiriman secara terpusat.**

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.5%2B-777BB4?logo=php&logoColor=white)
![Database](https://img.shields.io/badge/Database-MySQL%20%7C%20MariaDB-003545?logo=mariadb&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-build-646CFF?logo=vite&logoColor=white)
![Tests](https://img.shields.io/badge/tests-62%20passed-2ea44f)

</div>

---

## Ringkasan

**SURAT TERPUSAT** merupakan aplikasi internal untuk membantu proses pengelolaan surat masuk dan paket di lingkungan perusahaan. Aplikasi menyediakan pencatatan kedatangan kiriman, pemilihan penerima, monitoring status pengambilan, pengelolaan master data pendukung, serta dokumentasi serah terima dalam satu alur kerja.

## Fitur

### Operasional

- **Dashboard** — ringkasan total transaksi, kiriman belum dan sudah diambil, kiriman hari ini, distribusi surat dan paket, serta aktivitas terbaru.
- **Pencatatan Surat dan Paket** — pencatatan waktu kedatangan, nama pengirim, jenis dan kategori kiriman, judul/keterangan, nomor resi, serta penerima. Nomor referensi internal dibuat oleh sistem.
- **Monitoring Kiriman** — daftar transaksi dengan pencarian dan filter berdasarkan jenis kiriman, kategori, serta status pengambilan.
- **Serah Terima** — pencatatan pihak yang mengambil kiriman, waktu penyerahan, dan foto verifikasi menggunakan kamera sebagai bukti serah terima.

### Master Data dan Administrasi

- **Data Tenant** — pengelolaan nama perusahaan, lokasi, PIC, nomor WhatsApp, email PIC, dan status Tenant.
- **Data Office Boy** — pengelolaan nama, nomor telepon, unit/lantai, dan status Office Boy, termasuk pencarian data.
- **Data Pegawai** — data pegawai digunakan sebagai sumber penerima dan mengikuti sumber data perusahaan/ERP; bukan ditambahkan oleh Operator melalui form aplikasi.
- **Activity Log** — pencatatan aktivitas pengguna, dilengkapi pencarian serta filter jenis aktivitas dan rentang tanggal.
- **Notifikasi Email** — notifikasi terkait pencatatan kiriman dan proses serah terima mengikuti konfigurasi email aplikasi.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.5+, Laravel 13 |
| Database | MySQL / MariaDB |
| Frontend | Blade, Tailwind CSS 4, JavaScript |
| Build Tool | Vite |
| Dependency Manager | Composer, npm |

## Alur Operasional

1. **Catat kiriman** — Operator memasukkan informasi surat atau paket yang diterima.
2. **Tentukan penerima** — kiriman diarahkan kepada pegawai atau Tenant yang sesuai.
3. **Monitoring** — status kiriman dapat dipantau melalui halaman Surat & Paket.
4. **Verifikasi serah terima** — pihak pengambil dicatat dan foto bukti diambil melalui kamera.
5. **Selesaikan transaksi** — status berubah setelah proses serah terima berhasil dikonfirmasi.

## Instalasi

### Prasyarat

Pastikan perangkat pengembangan sudah memiliki:

- PHP yang kompatibel dengan Laravel 13 beserta ekstensi yang dibutuhkan.
- Composer.
- MySQL atau MariaDB.
- Node.js dan npm.
- Git.

### Langkah-langkah

**1. Clone repository**

```bash
git clone https://github.com/fakhrularifin/suratterpusat.git
cd suratterpusat
```

**2. Install dependency**

```bash
composer install
npm install
```

**3. Siapkan environment**

```bash
cp .env.example .env
php artisan key:generate
```

**4. Buat database**

Buat database kosong pada MySQL/MariaDB, kemudian sesuaikan konfigurasi berikut di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=surat_terpusat
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

Gunakan kredensial database lokal dan jangan menaruh kredensial asli perusahaan di repository.

**5. Jalankan migration**

```bash
php artisan migrate
```

**6. Siapkan penyimpanan dan asset frontend**

```bash
php artisan storage:link
npm run build
```

**7. Jalankan aplikasi**

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000` melalui browser.

Untuk pengembangan frontend dengan Vite, jalankan pada terminal terpisah:

```bash
npm run dev
```

## Menjalankan Test

Jalankan seluruh pengujian otomatis menggunakan:

```bash
php artisan test
```

Pada pengujian terakhir yang tercatat, seluruh **62 test berhasil dengan 271 assertions**. Jalankan kembali test suite setelah perubahan kode berikutnya.

## Screenshot Aplikasi

Screenshot berikut diambil langsung dari aplikasi pada lingkungan pengembangan. File gambar disimpan pada resolusi dan komposisi aslinya.

### Autentikasi

![Halaman Login SURAT TERPUSAT](docs/screenshots/login.webp)

### Dashboard Operator

![Dashboard Operator SURAT TERPUSAT](docs/screenshots/dashboard.webp)

### Surat dan Paket

**Daftar dan monitoring kiriman**

![Daftar Surat dan Paket](docs/screenshots/incoming-items-index.webp)

**Form pencatatan surat dan paket**

![Form Pencatatan Surat dan Paket](docs/screenshots/incoming-items-create.webp)

### Serah Terima

**Verifikasi serah terima melalui kamera**

![Verifikasi Serah Terima](docs/screenshots/handover-verification.webp)

**Detail serah terima dan bukti pengambilan**

![Detail Serah Terima](docs/screenshots/handover-detail.webp)

### Master Data Tenant

| Daftar Tenant | Form Tenant |
|---|---|
| ![Daftar Tenant](docs/screenshots/tenant-index.webp) | ![Form Tenant](docs/screenshots/tenant-form.webp) |

**Detail Tenant**

![Detail Tenant](docs/screenshots/tenant-detail.webp)

### Master Data Office Boy

| Daftar Office Boy | Form Office Boy |
|---|---|
| ![Daftar Office Boy](docs/screenshots/office-boy-index.webp) | ![Form Office Boy](docs/screenshots/office-boy-form.webp) |

**Detail Office Boy**

![Detail Office Boy](docs/screenshots/office-boy-detail.webp)

### Activity Log

![Activity Log](docs/screenshots/activity-log.webp)

## Catatan Keamanan

- Jangan mengunggah file `.env`, application key, password, token, atau kredensial database.
- Jangan mengunggah dump database, data pegawai, data Tenant, maupun foto bukti serah terima yang bersifat operasional.
- Gunakan data dummy untuk pengembangan dan dokumentasi.
- Sesuaikan konfigurasi database dan email pada setiap environment.
- Pastikan akses terhadap foto bukti serah terima mengikuti mekanisme penyimpanan dan otorisasi aplikasi.

## Status Pengembangan

Aplikasi masih dalam tahap pengembangan dan penyempurnaan. Modul **Laporan** sedang dikembangkan dan akan didokumentasikan setelah implementasi serta integrasi selesai.

---

<div align="center">

**SURAT TERPUSAT**
Sistem Pengelolaan Surat Masuk dan Paket

</div>
