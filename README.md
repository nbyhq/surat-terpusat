<div align="center">

# SURAT TERPUSAT

**Sistem Pengelolaan Surat Masuk dan Paket**

Aplikasi internal untuk mencatat kedatangan kiriman, memantau status pengambilan, dan mendokumentasikan proses serah terima dalam satu sistem terpusat.


</div>

---

## Daftar Isi

- [Tentang Aplikasi](#tentang-aplikasi)
- [Fitur Utama](#fitur-utama)
- [Teknologi](#teknologi)
- [Alur Operasional](#alur-operasional)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi dan Konfigurasi](#instalasi-dan-konfigurasi)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Pengujian](#pengujian)
- [Keamanan dan Privasi](#keamanan-dan-privasi)

## Tentang Aplikasi

**SURAT TERPUSAT** membantu Operator mengelola surat masuk dan paket yang diterima perusahaan. Seluruh proses utama—mulai dari pencatatan kiriman, penentuan penerima, pemantauan status, hingga verifikasi serah terima—tersedia dalam satu aplikasi.

Aplikasi juga menyediakan master data pendukung, riwayat aktivitas, notifikasi email, serta laporan yang dapat diekspor ke format Excel.

## Fitur Utama

### 1. Dashboard

- Ringkasan jumlah transaksi, kiriman belum diambil, kiriman sudah diambil, dan kiriman hari ini.
- Distribusi kiriman berdasarkan jenis dan kategori.
- Ringkasan status untuk membantu pemantauan operasional.

### 2. Pencatatan dan Monitoring Kiriman

- Pencatatan tanggal dan waktu kedatangan serta nama pengirim.
- Pengelompokan kiriman sebagai surat atau paket, dengan kategori Dinas atau Non Dinas.
- Pencatatan perihal atau nama kiriman, nomor resi, dan catatan tambahan.
- Pemilihan penerima dari data Pegawai atau Tenant.
- Pembuatan nomor referensi transaksi oleh sistem.
- Pencarian dan filter berdasarkan kata kunci, jenis, kategori, dan status kiriman.

### 3. Verifikasi Serah Terima

- Pencatatan pihak yang mengambil kiriman: penerima, Office Boy, atau pihak lain.
- Pengambilan foto sebagai bukti serah terima melalui kamera.
- Pencatatan waktu pengambilan dan petugas yang memproses.
- Perubahan status menjadi **Sudah Diambil** setelah proses konfirmasi berhasil.
- Penyimpanan bukti foto pada penyimpanan privat aplikasi.

### 4. Master Data Tenant dan Office Boy

- Pengelolaan data Tenant, lokasi, PIC, kontak WhatsApp, email, dan status.
- Pengelolaan data Office Boy, nomor telepon, unit/lokasi tugas, dan status.
- Normalisasi nomor telepon Indonesia menggunakan awalan `+62` pada form terkait.
- Pencarian, penyaringan, penambahan, pengubahan, dan pengarsipan data sesuai hak akses.

### 5. Data Pegawai

- Data pegawai digunakan sebagai referensi penerima kiriman.
- Data pegawai mengikuti sumber data perusahaan/ERP dan tidak ditambahkan melalui form Operator.

### 6. Activity Log

- Pencatatan aktivitas penting yang dilakukan pengguna.
- Informasi aktivitas dapat ditelusuri melalui pencarian dan filter.

### 7. Notifikasi Email

- Notifikasi terkait pencatatan kiriman dan penyelesaian serah terima.
- Pengiriman email mengikuti konfigurasi layanan email pada lingkungan aplikasi.

### 8. Laporan dan Ekspor Excel

- Ringkasan laporan surat dan paket berdasarkan rentang tanggal.
- Visualisasi jumlah dokumen berdasarkan jenis dan kategori.
- Rekapitulasi berdasarkan divisi atau Tenant.
- Pratinjau data sebelum ekspor.
- Ekspor data laporan ke format `.xlsx`.

## Teknologi

| Area | Teknologi |
|---|---|
| Backend | PHP 8.3+, Laravel 13 |
| Database | MySQL / MariaDB |
| Template dan UI | Laravel Blade, Tailwind CSS 4 |
| Interaksi antarmuka | JavaScript |
| Grafik laporan | Chart.js |
| Ekspor dokumen | PhpSpreadsheet |
| Asset bundler | Vite |
| Dependency manager | Composer, npm |

## Alur Operasional

1. **Pencatatan:** Operator mencatat informasi surat atau paket yang diterima.
2. **Penentuan penerima:** Operator memilih Pegawai atau Tenant yang menjadi tujuan kiriman.
3. **Monitoring:** Kiriman tercatat dan dapat dipantau berdasarkan statusnya.
4. **Serah terima:** Saat kiriman diambil, Operator mencatat pihak pengambil dan mengambil foto bukti.
5. **Konfirmasi:** Sistem menyimpan catatan serah terima dan memperbarui status kiriman.
6. **Pelaporan:** Data dapat ditinjau berdasarkan periode dan diekspor untuk kebutuhan administrasi.

## Persyaratan Sistem

Pastikan lingkungan pengembangan memiliki:

- PHP **8.3 atau lebih baru**, beserta ekstensi yang dibutuhkan Laravel dan PhpSpreadsheet.
- Composer.
- MySQL atau MariaDB.
- Node.js dan npm.
- Git.
- Browser dengan izin kamera untuk proses verifikasi serah terima.

## Instalasi dan Konfigurasi

### 1. Clone repository

```bash
git clone https://github.com/nbyhq/surat-terpusat.git
cd surat-terpusat
```

### 2. Install dependency

```bash
composer install
npm install
```

### 3. Siapkan konfigurasi lokal

Salin template konfigurasi, lalu buat application key:

```bash
cp .env.example .env
php artisan key:generate
```

Atur konfigurasi aplikasi, database, dan layanan email secara lokal pada file `.env` sesuai lingkungan masing-masing. **Jangan menyalin isi `.env` ke README, issue, chat, atau repository.** Dokumentasi ini sengaja tidak menyertakan nilai konfigurasi maupun kredensial.

### 4. Siapkan database

Buat database kosong pada MySQL/MariaDB melalui perangkat administrasi database yang digunakan. Pastikan koneksi lokal pada `.env` sudah mengarah ke database tersebut, kemudian jalankan:

```bash
php artisan migrate
```

### 5. Build asset frontend

```bash
npm run build
```

## Menjalankan Aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Buka aplikasi melalui alamat lokal yang ditampilkan oleh Artisan, umumnya `http://127.0.0.1:8000`.

Untuk pengembangan frontend dengan Vite, jalankan perintah berikut pada terminal terpisah:

```bash
npm run dev
```

Akun Operator dan akses ke layanan integrasi disiapkan sesuai prosedur pengelolaan akses pada lingkungan pengembangan atau deployment. Kredensial tidak dicantumkan dalam dokumentasi ini.

## Pengujian

Jalankan seluruh pengujian otomatis dengan:

```bash
php artisan test
```

Pengujian mencakup fitur pencatatan kiriman, Tenant, Office Boy, serah terima, laporan, autentikasi, dan aktivitas. Jalankan test suite kembali setelah melakukan perubahan untuk memastikan tidak ada regresi.

## Keamanan dan Privasi

- File `.env` hanya digunakan pada lingkungan lokal atau server dan tidak boleh di-commit.
- Jangan membagikan application key, password, token, kredensial database/ERP, atau kredensial SMTP.
- Jangan memasukkan dump database, data pegawai atau Tenant asli, maupun foto bukti serah terima operasional ke repository.
- Gunakan data dummy untuk pengembangan, pengujian, dan dokumentasi.
- Batasi akses terhadap bukti foto serah terima melalui autentikasi dan otorisasi aplikasi.
- Simpan konfigurasi produksi melalui mekanisme secret management yang sesuai dengan lingkungan deployment.

## Status Proyek

SURAT TERPUSAT dikembangkan secara bertahap. Fitur operasional, master data, Activity Log, notifikasi email, dan laporan beserta ekspor Excel tersedia pada rangkaian pengembangan saat ini. Integrasi dengan layanan perusahaan dan konfigurasi deployment mengikuti akses serta kebijakan lingkungan perusahaan.

---

<div align="center">

**SURAT TERPUSAT**
Sistem Pengelolaan Surat Masuk dan Paket

</div>
