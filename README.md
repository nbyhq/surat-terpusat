# SURAT TERPUSAT

Aplikasi pengelolaan surat masuk dan paket untuk kebutuhan operasional perusahaan.

## Teknologi

- PHP
- Laravel 13
- MariaDB / MySQL
- Blade
- Tailwind CSS 4
- Vite

## Role Pengguna

- **Admin** — mengelola aplikasi dan data sesuai hak akses.
- **Operator** — menjalankan proses pencatatan dan operasional surat masuk.

## Fitur yang Dikembangkan

- Autentikasi dan pembatasan akses berdasarkan role.
- Manajemen data tenant.
- Data karyawan (read-only).
- Pencatatan surat dan paket masuk.
- Monitoring status pengambilan.
- Bukti pengambilan menggunakan foto.
- Laporan dan ekspor data.
- Notifikasi melalui email.

## Instalasi Lokal

### 1. Clone Repository

    git clone https://github.com/nbyhq/surat-terpusat.git
    cd surat-terpusat

### 2. Install Dependency

    composer install
    npm install

### 3. Konfigurasi Environment

    cp .env.example .env

Sesuaikan konfigurasi database pada file `.env`.

Tambahkan konfigurasi password akun development:

    SURAT_ADMIN_PASSWORD="PasswordAdminLokal"
    SURAT_OPERATOR_PASSWORD="PasswordOperatorLokal"

Untuk environment local dan testing, password minimal 8 karakter.

### 4. Generate Application Key

    php artisan key:generate

### 5. Jalankan Migration dan Seeder

    php artisan migrate --seed

### 6. Build Asset

    npm run build

### 7. Jalankan Aplikasi

    php artisan serve

Buka aplikasi melalui http://127.0.0.1:8000

## Keamanan

- Jangan mengunggah file `.env`.
- Jangan mengunggah password atau kredensial database.
- Jangan mengunggah application key.
- Gunakan password yang kuat untuk environment production.
- Data dummy hanya digunakan untuk pengembangan lokal.

## Status Pengembangan

Aplikasi masih dalam tahap pengembangan.
