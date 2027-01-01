<div align="center">

# 📬 SURAT TERPUSAT

**Sistem pengelolaan surat masuk dan paket: tercatat, terpantau, dan terbukti.**

![PHP](https://img.shields.io/badge/PHP-8.4.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-8-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL_%2F_MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

[Fitur](#fitur) · [Alur](#alur-kerja) · [Quick Start](#quick-start) · [Testing](#testing) · [Keamanan](#keamanan)

</div>

---

## Tentang

**SURAT TERPUSAT** adalah aplikasi web internal yang membantu Operator mengelola surat dan paket yang diterima perusahaan, dari kedatangan sampai diserahkan. Setiap serah terima didokumentasikan dengan foto, dan aktivitas penting tercatat di log.

## Fitur

| Modul | Kemampuan |
|---|---|
| **Dashboard** | Ringkasan status kiriman, transaksi terbaru, dan aktivitas terbaru |
| **Surat & Paket** | Pencatatan, nomor referensi otomatis, peringatan resi ganda, pencarian, dan filter |
| **Serah Terima** | Satuan atau massal, pengambil berupa penerima, Office Boy, atau pihak lain, dengan foto bukti |
| **Master Data** | Kelola Tenant dan Office Boy |
| **Activity Log** | Jejak aktivitas yang bisa dicari dan difilter |
| **Notifikasi** | Email saat kiriman datang dan saat diserahkan |
| **Laporan** | Rekap per periode, divisi, atau Tenant, pratinjau, dan ekspor `.xlsx` |

## Alur Kerja

```mermaid
flowchart LR
    A([Kiriman datang]) --> B[Operator mencatat]
    B --> C[Email ke penerima]
    B --> D{{Belum diambil}}
    D --> E[Serah terima + foto]
    E --> F{{Sudah diambil}}
    F --> G[Email konfirmasi]
    F --> H[(Laporan)]
```

## Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | PHP, Laravel 13 |
| Frontend | Blade, Tailwind CSS 4, JavaScript |
| Grafik | Chart.js |
| Database | MySQL / MariaDB |
| Ekspor | PhpSpreadsheet |
| Tooling | Vite, Composer, npm, PHPUnit |

## Quick Start

### Prasyarat

- PHP **8.4.1 atau lebih baru** beserta ekstensi untuk Laravel dan PhpSpreadsheet
- Composer, Node.js, npm, dan Git
- MySQL atau MariaDB
- Ekstensi `pdo_sqlite` untuk menjalankan test

### Instalasi

```bash
git clone https://github.com/nbyhq/surat-terpusat.git
cd surat-terpusat

composer install
npm install

cp .env.example .env
php artisan key:generate
```

### Konfigurasi

Buat database kosong, lalu lengkapi file `.env`:

| Variabel | Keterangan |
|---|---|
| `DB_*` | Koneksi database |
| `MAIL_*` | Layanan SMTP, misalnya Mailtrap untuk pengembangan |
| `SURAT_OPERATOR_PASSWORD` | Password akun Operator, minimal 8 karakter di lokal |

### Migrasi, data awal, dan menjalankan

```bash
php artisan migrate
php artisan db:seed      # hanya untuk local/testing: akun Operator dan data contoh
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`, lalu login dengan username `operator` (atau nilai `SURAT_OPERATOR_USERNAME`).

### Menjalankan queue worker

Email notifikasi dikirim lewat antrean (`QUEUE_CONNECTION=database`). Jalankan worker di **terminal terpisah** dan biarkan tetap aktif:

```bash
php artisan queue:work
```

> [!IMPORTANT]
> Tanpa queue worker, data tetap tersimpan, tetapi email hanya menumpuk di antrean dan tidak terkirim.

Worker tidak memuat ulang perubahan kode secara otomatis. Setelah mengubah kode atau `.env`, hentikan worker (`Ctrl+C`) lalu jalankan lagi. Di server produksi, jalankan worker sebagai service (misalnya Supervisor di Linux atau NSSM di Windows) agar otomatis hidup kembali, dan jalankan `php artisan queue:restart` setiap selesai deploy.

> [!TIP]
> Saat mengerjakan tampilan, jalankan `npm run dev` di terminal terpisah.

> [!IMPORTANT]
> Kamera hanya bisa diakses lewat `localhost` atau **HTTPS**. Membuka aplikasi lewat alamat IP dengan HTTP akan membuat fitur foto diblokir browser.

## Testing

```bash
php artisan test
```

Test otomatis mencakup autentikasi, pencatatan kiriman, serah terima, master data, laporan, dan activity log. Database test memakai SQLite di memori, jadi data lokalmu tidak tersentuh.

## Keamanan

- Foto bukti disimpan di penyimpanan privat dan hanya bisa dibuka setelah login.
- Percobaan login dibatasi (*rate limiting*), dan akun nonaktif otomatis dikeluarkan.
- Jangan commit `.env`, kredensial, dump database, data pegawai atau Tenant asli, maupun foto operasional.
- Gunakan data dummy untuk pengembangan dan dokumentasi.

---

<div align="center">

**SURAT TERPUSAT** · Sistem Pengelolaan Surat Masuk dan Paket

</div>
