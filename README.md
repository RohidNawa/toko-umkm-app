# TokoKita — Platform E-Commerce Multi-Toko UMKM

**TokoKita** adalah aplikasi web *e-commerce* multi-toko (*multi-vendor marketplace*) untuk pemberdayaan Usaha Mikro, Kecil, dan Menengah (UMKM) yang dirancang sebagai proyek skripsi menggunakan **Laravel 10 (PHP 8.1+)** dan **MySQL 8.0+**.

Pemilik usaha kecil dapat membuka toko online secara mandiri, mengelola katalog produk (termasuk varian, promo periode tanggal, dan kartu stok), memproses pesanan hingga pengiriman, menerima pembayaran digital terverifikasi dengan sistem *escrow* & pencairan dana (*payout*), serta memantau kinerja bisnis melalui **12 jenis laporan** dalam format *dashboard*, grafik interaktif (Chart.js), cetak/PDF (`laravel-dompdf`), dan Excel (`.xlsx`).

---

## Struktur Proyek Saat Ini

```text
toko-umkm-app/
├── .agent/
│   └── rules/
│       ├── documentation-standards.md   # Standar penulisan & penamaan diagram UML
│       └── laravel-conventions.md       # Konvensi penamaan, kode PHP 8.1+, & keamanan Laravel
├── docs/
│   ├── 01-deskripsi-sistem.md           # Analisis kebutuhan fungsional, non-fungsional & aturan bisnis
│   ├── 02-scope-aplikasi.md             # Penentuan scope realistis 1 semester skripsi & 12 laporan
│   └── uml/
│       ├── README.md                    # Indeks lengkap & panduan render seluruh diagram UML
│       ├── use-case.puml                # Use Case Diagram utama (50 Use Case)
│       ├── class-diagram.puml           # Class Diagram lengkap (Laravel 10 MVC + Service Layer)
│       ├── activity-uc-*.puml           # 38 Activity Diagram proses bisnis & operasional
│       ├── activity-lap-*.puml          # 12 Activity Diagram modul pelaporan & analitik
│       ├── sequence-uc-*.puml           # 38 Sequence Diagram interaksi teknis MVC
│       └── sequence-lap-*.puml          # 12 Sequence Diagram pelaporan & ekspor
├── .gitignore
└── README.md
```

---

## Ringkasan Dokumentasi & Aturan

### 1. Dokumen Analisis & Scope (`docs/`)
- [01-deskripsi-sistem.md](file:///d:/laragon/www/toko-umkm-app/docs/01-deskripsi-sistem.md) — Gambaran umum sistem, identifikasi 4 aktor (`Guest`, `Customer`, `Seller`, `Admin`), analisis kebutuhan fungsional (`FR-AUTH` s.d. `FR-ADM`), kebutuhan non-fungsional (`NFR`), aturan bisnis, serta batasan sistem.
- [02-scope-aplikasi.md](file:///d:/laragon/www/toko-umkm-app/docs/02-scope-aplikasi.md) — Batasan *in-scope* vs *out-of-scope* untuk 1 semester skripsi (16 minggu), spesifikasi **12 jenis laporan** (`LAP-01` s.d. `LAP-12`) + 2 dokumen cetak PDF operasional, serta rencana kerja bertahap.

### 2. Aturan Pengembangan & Dokumentasi (`.agent/rules/`)
- [laravel-conventions.md](file:///d:/laragon/www/toko-umkm-app/.agent/rules/laravel-conventions.md) — Standar penamaan Model, Controller, tabel, kolom, dan *route*; kewajiban fitur PHP 8.1+, *Form Request*, *Eloquent relationships*, PHPDoc, serta praktik keamanan (`.env`, CSRF, *Policy*).
- [documentation-standards.md](file:///d:/laragon/www/toko-umkm-app/.agent/rules/documentation-standards.md) — Standar format PlantUML (`.puml`), header komentar, penggunaan Bahasa Indonesia untuk label/deskripsi dan Bahasa Inggris untuk komponen teknis, serta kewajiban pembaruan `docs/uml/README.md`.

### 3. Daftar Diagram UML Tersedia (`docs/uml/`)
Seluruh diagram dirancang saling konsisten dan terdokumentasi rinci di [docs/uml/README.md](file:///d:/laragon/www/toko-umkm-app/docs/uml/README.md):

| Jenis Diagram | Jumlah | Berkas / Pola Nama | Keterangan |
|---|---|---|---|
| **Use Case Diagram** | 1 | [use-case.puml](file:///d:/laragon/www/toko-umkm-app/docs/uml/use-case.puml) | Pemetaan seluruh aktor terhadap 50 Use Case (`UC-01`–`UC-38` dan `LAP-01`–`LAP-12`). |
| **Class Diagram** | 1 | [class-diagram.puml](file:///d:/laragon/www/toko-umkm-app/docs/uml/class-diagram.puml) | Sintesis seluruh diagram: 26 *Eloquent Models*, 5 *Services*, 5 *Policies*, 13 *FormRequests*, 37 *Controllers*, `ProcessOrderAutomation`, dan `GenericReportExport`. |
| **Activity Diagram** | 50 | `activity-uc-01`..`38-*.puml` & `activity-lap-01`..`12-*.puml` | Alur aktivitas lengkap dengan *swimlane*, *decision node*, *loop*, dan *fork/join*. |
| **Sequence Diagram** | 50 | `sequence-uc-01`..`38-*.puml` & `sequence-lap-01`..`12-*.puml` | Penurunan teknis dari Activity Diagram ke *lifeline* Laravel 10 MVC dan blok `alt`. |
