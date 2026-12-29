---
description: Generate modul CRUD lengkap Laravel 10 (Migration, Model, Form Request, Policy, Controller, Route, dan Blade Views index/create/edit/show) untuk suatu entitas sesuai konvensi TokoKita.
---

# Workflow: Generate Modul CRUD Entitas (`generate-crud`)

Gunakan workflow ini dengan memberikan **nama entitas** (misal: `PromoBanner`, `StoreVoucher`, `FaqItem`) serta peran pemilik aksesnya (`admin`, `seller`, atau `customer`). Seluruh artefak wajib mengikuti [laravel-conventions.md](file:///d:/laragon/www/toko-umkm-app/.agent/rules/laravel-conventions.md), skill [laravel-migration](file:///d:/laragon/www/toko-umkm-app/.agent/skills/laravel-migration/SKILL.md), dan skill [laravel-model](file:///d:/laragon/www/toko-umkm-app/.agent/skills/laravel-model/SKILL.md).

---

## Langkah-langkah

1. **Identifikasi & Validasi Spesifikasi Entitas:**
   - Konversikan nama entitas input (`<Entity>`) ke:
     - Model: `PascalCase` singular (contoh: `PromoBanner`).
     - Tabel: `snake_case` plural (contoh: `promo_banners`).
     - Route & View folder: `kebab-case` plural (contoh: `promo-banners`).
     - Controller: `<Entity>Controller` di bawah namespace peran (`Admin\`, `Seller\`, atau `Customer\`).
   - Pastikan entitas belum duplikat di `app/Models/` atau `docs/database/erd.dbml`.

2. **Buat File Migration (`database/migrations/`):**
   - Gunakan `php artisan make:migration create_<table_plural>_table` atau tulis langsung dengan *timestamp* setelah migrasi terakhir.
   - Terapkan standar `laravel-migration`:
     - `$table->id();`
     - Kolom `snake_case`, tipe `decimal(15, 2)` untuk uang (dilarang `float`/`double`), `enum(...)` bila perlu.
     - Foreign key memakai `->constrained('...')->cascadeOnDelete()` / `restrictOnDelete()`.
     - Indeks eksplisit pendek (`<table_col>_idx`), `$table->timestamps();`, dan `$table->softDeletes();` jika entitas bersifat historis.

3. **Buat Eloquent Model (`app/Models/<Entity>.php`):**
   - Terapkan standar `laravel-model`:
     - Traits `HasFactory` (+ `SoftDeletes` jika memakai `deleted_at`).
     - Definisikan `$fillable` secara eksplisit dan `$casts` (`decimal:2`, `boolean`, `integer`, `datetime`).
     - Tambahkan relasi bertipe (`BelongsTo`, `HasMany`, `HasOne`, `BelongsToMany`) dengan blok PHPDoc pada setiap *method* publik.
     - Tambahkan *local scope* (`scopeActive(Builder $query): Builder`) bila relevan.

4. **Buat Form Request (`app/Http/Requests/<Role>/`):**
   - Buat `Store<Entity>Request.php` dan `Update<Entity>Request.php` dengan `authorize(): bool` mengembalikan `true` dan `rules(): array` tervalidasi ketat (gunakan `Rule::unique(...)->ignore(...)` pada update).

5. **Buat Policy Otorisasi (`app/Policies/<Entity>Policy.php`) & Daftarkan:**
   - Jika entitas terikat kepemilikan `user_id` atau `store_id`, buat `<Entity>Policy` dengan *method* `view`, `update`, `delete` dan daftarkan di `app/Providers/AuthServiceProvider.php`.

6. **Buat Service Class (`app/Services/<Entity>Service.php`) jika ada Logika Bisnis / Transaksi Multi-Tabel:**
   - Untuk operasi yang melibatkan validasi aturan bisnis, mutasi multi-tabel, *locking* (`lockForUpdate()`), atau `DB::transaction(...)`, tempatkan seluruh logika bisnis di `app/Services/<Entity>Service.php` (bukan di dalam Controller).
   - Suntikkan (`constructor injection`) Service class tersebut ke Controller terkait.

7. **Buat Resource Controller (`app/Http/Controllers/<Role>/<Entity>Controller.php`):**
   - Implementasikan 7 *method* standar resource (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) sesuai kebutuhan, lengkap dengan PHPDoc, *type hint* return (`View`, `RedirectResponse`), `$this->authorize(...)` bila memakai Policy, dan pesan flash `->with('success', '...')`.
   - Jaga agar Controller tetap tipis (*thin controller*): hanya menerima *request*, memanggil otorisasi, mendelegasikan logika bisnis ke `<Entity>Service`, dan mengembalikan *view* atau *redirect*.

8. **Daftarkan Route di `routes/web.php`:**
   - Tambahkan `Route::resource('<kebab-plural>', <Role><Entity>Controller::class);` di dalam grup middleware peran yang sesuai (`auth`, `verified`, `role:admin|seller|customer`).
   - Tambahkan tautan menu baru pada sidebar atau navigasi di `resources/views/layouts/app.blade.php` menggunakan `request()->routeIs(...)` untuk penanda aktif.

9. **Buat 4 Halaman Blade CRUD (`resources/views/<role>/<kebab-plural>/`):**
   - Buat `index.blade.php`, `create.blade.php`, `edit.blade.php`, dan `show.blade.php`.
   - Seluruh halaman **wajib** menggunakan `@extends('layouts.app')`, `@section('title', ...)`, `@section('header')`, dan `@section('content')`.
   - Gunakan komponen Tailwind CSS yang konsisten dengan proyek (`bg-white rounded-xl border border-slate-200`, tabel `divide-y divide-slate-200`, tombol `bg-emerald-600` untuk Seller/Customer atau `bg-indigo-600` untuk Admin, serta `@csrf` dan `@method('PUT'/'DELETE')`).

10. **Verifikasi Akhir:**
   - Jalankan `php -l` pada seluruh file PHP baru (`Model`, `FormRequest`, `Policy`, `Service`, `Controller`, `Migration`, `routes/web.php`).
   - Jalankan `php artisan route:list --path=<kebab-plural>` untuk memastikan seluruh route terdaftar.
   - Jalankan `npm run build` agar kelas Tailwind CSS baru terkompilasi, dan uji `php artisan migrate` bila database lokal siap.
