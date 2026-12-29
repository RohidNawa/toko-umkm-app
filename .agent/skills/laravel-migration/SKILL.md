---
name: laravel-migration
description: Panduan membuat file migration Laravel 10 yang konsisten dengan ERD di docs/database/erd.dbml, mencakup urutan dependensi tabel, tipe data MySQL, index komposit, foreign key, soft delete, dan timestamps.
---

# Skill: Laravel 10 Migration (TokoKita)

Gunakan skill ini setiap kali membuat atau memodifikasi file migrasi basis data di `database/migrations/` agar 100% selaras dengan [docs/database/erd.dbml](file:///d:/laragon/www/toko-umkm-app/docs/database/erd.dbml) dan [laravel-conventions.md](file:///d:/laragon/www/toko-umkm-app/.agent/rules/laravel-conventions.md).

---

## 1. Urutan Pembuatan Tabel (Dependency Order)

MySQL menolak pembuatan *foreign key* jika tabel target belum dibuat. Selalu urutkan *timestamp* nama file migrasi dari tabel independen ke tabel dependen:

1. **Kelompok 1 — Independen & Pengguna:**
   - `users` (bawaan Laravel, sesuaikan kolom `phone`, `role`, `avatar`, `is_active`)
   - `password_reset_tokens`, `failed_jobs`, `personal_access_tokens` (bawaan Laravel)
   - `user_addresses` (ref -> `users`)
   - `notifications` (`uuid` PK, bawaan `php artisan notifications:table`)
   - `couriers`
   - `categories` (*self-referencing* `parent_id` -> `categories.id`)
   - `platform_settings`
2. **Kelompok 2 — Toko & Tarif Pengiriman:**
   - `stores` (ref -> `users`, `unique('user_id')`)
   - `store_couriers` (pivot ref -> `stores`, `couriers`)
   - `shipping_rates` (ref -> `couriers`)
3. **Kelompok 3 — Katalog, Varian & Keranjang:**
   - `products` (ref -> `stores`, `categories`)
   - `product_images` (ref -> `products`)
   - `product_variants` (ref -> `products`)
   - `carts` (ref -> `users`)
   - `cart_items` (ref -> `carts`, `product_variants`)
4. **Kelompok 4 — Transaksi, Pembayaran & Pengiriman:**
   - `payment_groups` (ref -> `users`)
   - `orders` (ref -> `payment_groups`, `users`, `stores`)
   - `order_items` (ref -> `orders`, `products`, `product_variants`)
   - `order_status_histories` (ref -> `orders`)
   - `payments` (ref -> `payment_groups`, `users`)
   - `shipments` (ref -> `orders`)
5. **Kelompok 5 — Keuangan, Audit Stok & Interaksi:**
   - `withdrawals` (ref -> `stores`, `users`)
   - `stock_movements` (ref -> `product_variants`, `stores`)
   - `store_balance_ledgers` (ref -> `stores`, `orders`, `withdrawals`)
   - `reviews` (ref -> `users`, `stores`, `products`, `order_items`)
   - `complaints` (ref -> `orders`, `users`, `stores`)
   - `complaint_evidences` (ref -> `complaints`)
   - `complaint_messages` (ref -> `complaints`, `users`)

---

## 2. Pemetaan Tipe Data DBML ke Laravel 10 & MySQL

| Tipe di `erd.dbml` | Laravel Schema Builder | Catatan Penting |
|---|---|---|
| `bigint [pk, increment]` | `$table->id();` | Gunakan `foreignId('...')` untuk FK-nya. |
| `uuid [pk]` | `$table->uuid('id')->primary();` | Khusus tabel `notifications`. |
| `varchar(N)` | `$table->string('col', N);` | Pertahankan panjang `N` (mis. `20`, `50`, `100`, `150`, `255`). |
| `text` | `$table->text('col');` | Tambahkan `->nullable()` jika `[null]`. |
| `int` | `$table->integer('col');` / `$table->unsignedInteger('col');` | Untuk `qty`, `weight_gram`, `city_id`, `stock_before`, `stock_after`. Gunakan `integer` bertanda untuk `qty_change` (`+/-`). |
| `bigint` (counter/FK) | `$table->unsignedBigInteger('col');` | Untuk `views_count`, `total_sold`, `reference_id`. |
| `tinyint` | `$table->unsignedTinyInteger('rating');` | Untuk nilai rating `1–5`. |
| `decimal(15,2)` / `(12,2)` | `$table->decimal('col', 15, 2);` | **WAJIB** untuk seluruh kolom uang & tarif. Dilarang memakai `float` atau `double`. |
| `decimal(3,2)` | `$table->decimal('avg_rating', 3, 2)->default(0);` | Untuk rata-rata rating `0.00`–`5.00`. |
| `boolean` | `$table->boolean('col')->default(true/false);` | Sesuaikan nilai default dengan `erd.dbml`. |
| `enum` | `$table->enum('col', [...]);` | Pastikan daftar nilai sama persis dengan blok `Enum` di `erd.dbml`. |
| `datetime` / `date` | `$table->dateTime('col')` / `$table->date('col')` | Tambahkan `->nullable()` sesuai `erd.dbml`. |
| `json` | `$table->json('col');` | Hanya untuk `notifications.data` & `payments.raw_payload`. |

---

## 3. Aturan Timestamps, Soft Deletes, Foreign Key & Index

1. **Timestamps:**
   - Tabel standar: `$table->timestamps();` (`created_at` & `updated_at`).
   - Tabel *append-only* (`stock_movements`, `order_status_histories`, `store_balance_ledgers`, `complaint_messages`): hanya `$table->timestamp('created_at')->useCurrent();`.
2. **Soft Deletes:**
   - Hanya ditambahkan pada tabel yang memiliki `deleted_at` di `erd.dbml`: `stores`, `products`, `product_variants`, `orders` (`$table->softDeletes();`).
3. **Foreign Keys:**
   - Data anak yang ikut terhapus bersama induk (mis. `user_addresses`, `product_images`, `cart_items`, `store_couriers`, `complaint_evidences`): `->cascadeOnDelete()`.
   - Data historis/keuangan/transaksi (mis. `orders`, `order_items`, `stock_movements`, `store_balance_ledgers`, `withdrawals`, `reviews`): `->restrictOnDelete()` agar riwayat akuntansi & faktur tidak terhapus secara tidak sengaja.
   - FK opsional (`nullable`): gunakan `$table->foreignId('...')->nullable()->constrained(...)->nullOnDelete();`.
4. **Index & Batas Panjang Nama MySQL (64 karakter):**
   - Untuk *composite index* dengan >= 3 kolom atau nama panjang, berikan nama indeks pendek secara eksplisit sebagai argumen kedua:
     `$table->index(['store_id', 'status', 'created_at'], 'orders_store_status_created_idx');`

---

## 4. Contoh Pola Implementasi Migration

### Pola A: Tabel Transaksi (`orders`)
Mencakup *foreign key* bertingkat, kolom uang `decimal`, kolom *snapshot* alamat atomik (1NF), `enum`, *soft delete*, `timestamps`, dan *composite index*.

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_group_id')->constrained('payment_groups')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->string('order_number', 50)->unique();
            $table->enum('status', [
                'pending_payment', 'paid', 'processing', 'shipped',
                'completed', 'cancelled', 'complained', 'refunded',
            ])->default('pending_payment');

            // Snapshot alamat pengiriman atomik (1NF)
            $table->string('shipping_recipient_name', 255);
            $table->string('shipping_phone', 20);
            $table->string('shipping_province', 100);
            $table->unsignedInteger('shipping_city_id');
            $table->string('shipping_city_name', 100);
            $table->string('shipping_district', 100);
            $table->string('shipping_postal_code', 10);
            $table->text('shipping_detail_address');

            $table->string('courier_name', 100);
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('subtotal', 15, 2);
            $table->decimal('discount_total', 15, 2)->default(0);
            $table->decimal('platform_fee', 12, 2)->default(0);
            $table->decimal('net_amount', 15, 2);
            $table->text('buyer_note')->nullable();
            $table->enum('cancelled_by', ['buyer', 'seller', 'system'])->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->dateTime('processed_at')->nullable();
            $table->dateTime('shipped_at')->nullable();
            $table->dateTime('auto_complete_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->enum('completed_by', ['buyer', 'system', 'admin'])->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['store_id', 'status', 'created_at'], 'orders_store_status_created_idx');
            $table->index(['user_id', 'status'], 'orders_user_status_idx');
            $table->index(['status', 'auto_complete_at'], 'orders_status_autocomplete_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
```

### Pola B: Tabel Pivot (`store_couriers`)
Mencakup *foreign key* kedua entitas dengan `cascadeOnDelete()` dan `unique` *composite* agar tidak ada duplikasi relasi.

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_couriers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignId('courier_id')->constrained('couriers')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['store_id', 'courier_id'], 'store_couriers_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_couriers');
    }
};
```

### Pola C: Tabel Append-Only dengan Index Komposit (`stock_movements`)
Mencakup *composite index* untuk kebutuhan pelaporan kartu stok (`LAP-07`), `created_at` tanpa `updated_at`, dan `restrictOnDelete()`.

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_variant_id')->constrained('product_variants')->restrictOnDelete();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->enum('movement_type', [
                'initial', 'restock', 'order_reserved',
                'order_cancelled', 'order_expired', 'adjustment',
            ]);
            $table->integer('qty_change');
            $table->integer('stock_before');
            $table->integer('stock_after');
            $table->string('reference_type', 100)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['store_id', 'created_at'], 'stock_mov_store_created_idx');
            $table->index(['product_variant_id', 'created_at'], 'stock_mov_variant_created_idx');
            $table->index('movement_type', 'stock_mov_type_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
```

---

## 5. Checklist Verifikasi Migration

Sebelum menganggap migrasi selesai:
1. Pastikan seluruh 27 tabel di [erd.dbml](file:///d:/laragon/www/toko-umkm-app/docs/database/erd.dbml) telah memiliki file migrasi sesuai urutan dependensi.
2. Pastikan setiap `up()` memiliki `down()` yang membalikkan perubahan secara bersih (`dropIfExists` atau `dropColumn`).
3. Jalankan `php artisan migrate:fresh` pada database uji untuk memastikan tidak ada galat *foreign key*, *enum*, atau panjang nama indeks MySQL.
