# TokoKita — Platform E-Commerce Multi-Toko UMKM

**TokoKita** adalah aplikasi web *e-commerce* multi-toko (*multi-vendor marketplace*) untuk pemberdayaan Usaha Mikro, Kecil, dan Menengah (UMKM) yang dibangun dengan **Laravel 10 (PHP 8.1+)** dan **MySQL 8.0+**.

Aplikasi ini mendukung arsitektur *multi-vendor* (*order splitting*), transaksi atomik (`DB::transaction` + `lockForUpdate`), kartu stok otomatis (*stock ledger*), saldo *escrow* & pencairan dana (*payout*), integrasi pembayaran Midtrans Snap Sandbox & transfer manual, serta **12 jenis laporan analitik** dalam format Dashboard KPI, Grafik Interaktif (**Chart.js**), PDF (**DomPDF**), dan Excel (`.xlsx` via **Maatwebsite Excel**).

---

## Fitur Utama

- **Autentikasi & RBAC (`MOD-01`)**: Registrasi, verifikasi email, login, reset password, serta kontrol akses 3 peran (`customer`, `seller`, `admin`) menggunakan Middleware & Policy.
- **Onboarding & Manajemen Toko UMKM (`MOD-02`)**: Pengajuan buka toko, persetujuan/suspend oleh Admin, pengaturan profil, status buka/tutup sementara, rekening bank, dan kurir toko.
- **Katalog, Varian, Promo & Kartu Stok (`MOD-03`)**: Kategori 2 tingkat, CRUD produk, multi-foto, varian 1–2 atribut, promo/diskon rentang tanggal, ambang batas stok minimum, dan kartu stok otomatis (`stock_movements`).
- **Keranjang Multi-Toko & Checkout Atomik (`MOD-04`)**: *Selective checkout*, *multi-vendor order splitting*, kalkulasi ongkos kirim lokal per kota/kurir, dan reservasi stok atomik (`lockForUpdate`).
- **Pembayaran, Escrow & Payout (`MOD-05`)**: Midtrans Snap Sandbox + *webhook* idempoten, opsi transfer bank manual, buku besar saldo toko (*pending/escrow* → *available*), dan pengajuan penarikan dana.
- **Operasional Pesanan & Komplain (`MOD-06`)**: Siklus hidup pesanan lengkap, cetak Invoice & Label Pengiriman PDF, input resi, serta modul komplain/retur.
- **Ulasan, Rating & Notifikasi (`MOD-07`)**: Rating 1–5 bintang, ulasan foto, balasan penjual, dan notifikasi *in-app*.
- **Administrasi Platform (`MOD-08`)**: Verifikasi toko, manajemen pengguna, moderasi produk/ulasan, master kategori/kurir/tarif ongkir, dan pengaturan global platform.

---

## Daftar Laporan & Analitik (`LAP-01` s.d. `LAP-12`)

| Kode | Nama Laporan | Pengguna | Format Output |
|---|---|---|---|
| `LAP-01` | Dashboard KPI & Ringkasan Kinerja Toko | Seller | Dashboard Web + Chart.js (Line & Donut) + Auto-refresh 5 menit |
| `LAP-02` | Laporan Penjualan & Pendapatan Periodik | Seller | Web + PDF + Excel (`.xlsx`) |
| `LAP-03` | Laporan Rincian Transaksi Pesanan | Seller | Web + PDF + Excel (`.xlsx`) |
| `LAP-04` | Laporan Peringkat & Performa Produk Terlaris | Seller | Web + PDF + Excel (`.xlsx`) |
| `LAP-05` | Laporan Penjualan per Kategori Produk | Seller | Web + PDF + Excel (`.xlsx`) |
| `LAP-06` | Laporan Status Persediaan & Stok Kritis | Seller | Web + PDF + Excel (`.xlsx`) |
| `LAP-07` | Laporan Riwayat Pergerakan Stok (Kartu Stok) | Seller | Web + PDF + Excel (`.xlsx`) |
| `LAP-08` | Laporan Mutasi Saldo Toko & Pencairan Dana | Seller | Web + PDF + Excel (`.xlsx`) |
| `LAP-09` | Laporan Pembatalan, Komplain & Retur Pesanan | Seller | Web + PDF + Excel (`.xlsx`) |
| `LAP-10` | Dashboard Eksekutif & Pertumbuhan Platform | Admin | Dashboard Web + Chart.js (Line, Bar & Donut) + Auto-refresh 5 menit |
| `LAP-11` | Laporan Rekapitulasi Transaksi & Komisi Antar-Toko | Admin | Web + PDF + Excel (`.xlsx`) |
| `LAP-12` | Laporan Realisasi Pencairan Dana (*Payout*) Platform | Admin | Web + PDF + Excel (`.xlsx`) |

**Dokumen Cetak Operasional (PDF):** Invoice Pesanan & Label Pengiriman (A6).

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.1+, Laravel 10, Laravel Breeze
- **Database:** MySQL 8.0+
- **Frontend:** Blade, Tailwind CSS, Alpine.js, Vite
- **Visualisasi & Ekspor:** Chart.js, `barryvdh/laravel-dompdf`, `maatwebsite/excel`
- **Payment Gateway:** `midtrans/midtrans-php` (Sandbox)
- **Testing:** PHPUnit, Playwright (`@playwright/test`, Chromium)

---

## Panduan Instalasi Lokal

1. **Clone repository & masuk ke folder proyek:**
   ```bash
   git clone <url-repo-github-anda>
   cd toko-umkm-app
   ```

2. **Install dependensi PHP & Node.js:**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database (`DB_DATABASE=tokokita`, `DB_USERNAME`, `DB_PASSWORD`) pada file `.env`.

4. **Migrasi & seeder database:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Build aset frontend & jalankan server:**
   ```bash
   npm run build
   php artisan serve --host=127.0.0.1 --port=8000
   ```

6. **Menjalankan Scheduler (Ringkasan Penjualan Harian):**
   Command `reports:generate-daily-summaries` terjadwal otomatis setiap hari pukul `01:00` di `app/Console/Kernel.php`.
   ```bash
   php artisan schedule:list
   php artisan reports:generate-daily-summaries
   php artisan schedule:run
   ```

---

## Menjalankan Pengujian E2E (Playwright)

Pastikan database MySQL dan `php artisan serve --host=127.0.0.1 --port=8000` sedang berjalan.

```bash
# Jalankan seluruh test E2E
npm run test:e2e

# Jalankan test ekspor laporan Excel secara spesifik
npx playwright test tests/e2e/excel-exports.spec.ts --workers=1

# Buka laporan HTML hasil pengujian
npm run test:e2e:report
```

---

## Struktur Folder Penting

```text
toko-umkm-app/
├── .agent/
│   ├── rules/                # Konvensi Laravel & standar dokumentasi UML
│   ├── skills/               # Panduan setup, migrasi, model, & E2E testing
│   └── workflows/            # Workflow db-reset, generate-crud, run-scheduler
├── app/
│   ├── Console/Commands/     # GenerateDailySalesSummaries (scheduler 01:00)
│   ├── Exports/              # 10 class export Excel (.xlsx) & sumber data PDF
│   ├── Http/Controllers/     # Controller Public, Customer, Seller, Admin
│   ├── Models/               # Eloquent Models & relasi
│   └── Services/             # Business logic layer
├── database/
│   ├── migrations/           # Skema tabel & summary harian
│   └── seeders/              # Data awal akun uji, toko, produk, & transaksi
├── docs/
│   ├── 01-deskripsi-sistem.md
│   ├── 02-scope-aplikasi.md
│   ├── database/             # ERD (DBML) & query laporan
│   └── uml/                  # Use Case, Class, Activity, & Sequence Diagrams
├── resources/views/
│   ├── admin/                # Dashboard Chart.js & laporan admin
│   ├── seller/               # Dashboard Chart.js & laporan seller
│   └── reports/pdf/          # Template PDF generik untuk 10 laporan
├── routes/web.php
└── tests/e2e/                # Pengujian End-to-End Playwright (TypeScript)
```

---

## Identitas Penulis

- **Nama:** Muhammad Rohid
- **NIM:** 2310010347
- **Program Studi:** Teknik Informatika

---

## Lisensi

Proyek ini dilisensikan di bawah lisensi [MIT](LICENSE).
