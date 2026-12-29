---
name: laravel-setup
description: Panduan instalasi proyek Laravel 10 untuk TokoKita, mencakup versi PHP minimum, package wajib, konfigurasi .env ke database tokokita, serta setup autentikasi Laravel Breeze (Blade + Tailwind CSS).
---

# Skill: Laravel 10 Project Setup (TokoKita)

Gunakan skill ini saat menginisialisasi atau memverifikasi kerangka proyek **Laravel 10** untuk aplikasi **TokoKita** pada workspace yang sudah memiliki `docs/`, `.agent/`, `database/migrations/`, dan `database/seeders/`.

---

## 1. Prasyarat & Versi Minimum

| Komponen | Versi Minimum | Catatan |
|---|---|---|
| **PHP** | `>= 8.1` (disarankan `8.1` / `8.2`) | Aktifkan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `xml`, `curl`, `gd`, `zip`, `bcmath`, `fileinfo`. |
| **Composer** | `>= 2.5` | Untuk manajemen *package* PHP/Laravel. |
| **Node.js & NPM** | `Node >= 18.x`, `NPM >= 9.x` | Untuk kompilasi aset Vite, Tailwind CSS, Alpine.js, dan Chart.js. |
| **MySQL** | `>= 8.0` | Database `tokokita` (`charset: utf8mb4`, `collation: utf8mb4_unicode_ci`). |

---

## 2. Langkah Instalasi Laravel 10 (Tanpa Menimpa File Eksisting)

Karena `database/migrations/`, `database/seeders/`, `docs/`, dan `.agent/` sudah tersedia di root repositori, lakukan instalasi ke folder sementara lalu salin kerangka Laravel 10 ke root:

1. Buat proyek Laravel 10 di folder sementara (misalnya `_laravel_tmp`):
   ```bash
   composer create-project "laravel/laravel:^10.0" _laravel_tmp --no-interaction
   ```
2. Salin kerangka Laravel ke root workspace **tanpa menimpa** `database/migrations/`, `database/seeders/`, `README.md`, dan `.gitignore` milik TokoKita.
3. Hapus folder sementara `_laravel_tmp` setelah penyalinan selesai.
4. Pastikan file migrasi bawaan `2014_10_12_000000_create_users_table.php` dari template Laravel **tidak ikut masuk** (atau dihapus) karena sudah digantikan oleh `database/migrations/2026_01_01_000001_create_users_table.php`. Pertahankan migrasi sistem Laravel seperti `password_reset_tokens`, `failed_jobs`, dan `personal_access_tokens` bila diperlukan.

---

## 3. Package Wajib yang Diinstal

### 3.1 Package Composer (Backend)
```bash
# Autentikasi & UI Starter (Dev)
composer require laravel/breeze:^1.29 --dev

# Payment Gateway (Midtrans Sandbox)
composer require midtrans/midtrans-php

# Ekspor PDF (Faktur, Label Pengiriman, & Laporan PDF)
composer require barryvdh/laravel-dompdf

# Ekspor Excel (.xlsx) untuk Laporan
composer require maatwebsite/excel
```

### 3.2 Package NPM (Frontend)
```bash
npm install
npm install chart.js
```

---

## 4. Konfigurasi `.env` untuk Database `tokokita`

Salin `.env.example` menjadi `.env`, generate application key, lalu sesuaikan variabel berikut:

```env
APP_NAME=TokoKita
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tokokita
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public

# Konfigurasi Midtrans Sandbox (Payment Gateway)
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

Jalankan perintah inisialisasi dasar setelah `.env` siap:
```bash
php artisan key:generate
php artisan storage:link
```

---

## 5. Setup Autentikasi Laravel Breeze (Blade + Tailwind CSS)

1. Pasang *scaffolding* Breeze dengan stack **Blade**:
   ```bash
   php artisan breeze:install blade --no-interaction
   ```
2. Build aset frontend (Tailwind CSS + Alpine.js + Chart.js):
   ```bash
   npm run build
   ```
3. **Penyesuaian Wajib Pasca-Instalasi Breeze untuk TokoKita:**
   - **Cek Migrasi:** Hapus file `create_users_table` yang mungkin dibuat ulang oleh Breeze agar tidak bentrok dengan `2026_01_01_000001_create_users_table.php`.
   - **Model `App\Models\User`:**
     - Implementasikan `Illuminate\Contracts\Auth\MustVerifyEmail` (sesuai `UC-01`).
     - Tambahkan `'phone'`, `'role'`, `'avatar'`, dan `'is_active'` ke `$fillable`, serta cast `'is_active' => 'boolean'` dan `'email_verified_at' => 'datetime'`.
   - **Registrasi (`RegisteredUserController`):** Tambahkan validasi dan penyimpanan kolom `phone` (wajib diisi saat registrasi sesuai skema `users`), dengan default `role = 'customer'` dan `is_active = true`.
   - **Login (`LoginRequest`):** Pastikan akun dengan `is_active === false` ditolak saat login dan *rate limiting* tetap aktif (sesuai `UC-02`).

---

## 6. Checklist Verifikasi Setup

1. `php -v` menunjukkan PHP `>= 8.1`.
2. `php artisan --version` menunjukkan Laravel `10.x`.
3. `composer.json` memuat `laravel/breeze`, `midtrans/midtrans-php`, `barryvdh/laravel-dompdf`, dan `maatwebsite/excel`.
4. `.env` terhubung ke database `tokokita` (`DB_DATABASE=tokokita`).
5. `php artisan migrate:fresh --seed` berhasil tanpa error dan aset Tailwind (`public/build/manifest.json`) terbentuk.
