---
name: laravel-model
description: Konvensi penulisan Eloquent Model Laravel 10 untuk TokoKita berdasarkan pola pada app/Models/, mencakup traits, fillable, casts, relasi bertipe, query scope, tabel append-only, dan domain helpers.
---

# Skill: Laravel 10 Eloquent Model Conventions (TokoKita)

Gunakan skill ini saat membuat atau memperbarui Eloquent Model di `app/Models/` agar konsisten dengan arsitektur **TokoKita**, [laravel-conventions.md](file:///d:/laragon/www/toko-umkm-app/.agent/rules/laravel-conventions.md), dan [class-diagram.puml](file:///d:/laragon/www/toko-umkm-app/docs/uml/class-diagram.puml).

---

## 1. Struktur Dasar & Traits

1. **Namespace & Traits Wajib:**
   - Seluruh model berada di `namespace App\Models;` dan menggunakan `HasFactory`.
   - Gunakan `SoftDeletes` hanya pada model yang memiliki `deleted_at` di migrasi: `Store`, `Product`, `ProductVariant`, dan `Order`.
   - Khusus `User`: mengimplementasikan `MustVerifyEmail` dan memakai `HasApiTokens, HasFactory, Notifiable`.
2. **Nama Tabel Eksplisit:**
   - Gunakan nama `snake_case` plural otomatis Laravel. Tetapkan `protected $table = '...';` secara eksplisit apabila nama jamak Inggris tidak standar (contoh: `ComplaintEvidence` -> `protected $table = 'complaint_evidences';`).

---

## 2. Tabel Append-Only (Log & Audit)

Untuk tabel pencatatan kronologis yang hanya memiliki kolom `created_at` tanpa `updated_at` (`StockMovement`, `OrderStatusHistory`, `StoreBalanceLedger`, `ComplaintMessage`):
- Wajib mendefinisikan konstanta:
  ```php
  public const UPDATED_AT = null;
  ```
- Tambahkan `'created_at' => 'datetime'` pada `$casts`.

---

## 3. Aturan `$fillable` & `$casts`

1. **Mass Assignment (`$fillable`):**
   - Selalu definisikan `$fillable` secara eksplisit (jangan gunakan `$guarded = []`).
2. **Type Casting (`$casts`):**
   - **Kolom Moneter & Rating:** Selalu cast sebagai `'decimal:2'` (bukan `float` atau `double`) agar presisi Rupiah tetap terjaga sebagai string desimal.
   - **Flag Boolean:** Cast seluruh kolom `is_*` sebagai `'boolean'`.
   - **Numerik Bulat:** Cast `qty`, `stock`, `weight_gram`, `city_id`, `sort_order`, `rating`, `views_count`, `total_sold` sebagai `'integer'`.
   - **Tanggal & Waktu:** Cast kolom `*_at` sebagai `'datetime'` dan kolom tanggal murni (`transfer_date`, `summary_date`) sebagai `'date'`.
   - **JSON Payload:** Cast `raw_payload` sebagai `'array'`.

---

## 4. Relasi Eloquent & PHPDoc

1. **Strict Return Type & PHPDoc:**
   - Setiap *method* publik (relasi, *scope*, dan *helper*) wajib memiliki blok PHPDoc dan *return type hint* eksplisit (`BelongsTo`, `HasMany`, `HasOne`, `BelongsToMany`, `Builder`, `bool`, `string`, `void`).
2. **Relasi Terurut / Terfilter Bawaan:**
   - Jika relasi selalu ditampilkan berurutan atau memiliki filter tetap, definisikan langsung pada relasinya:
     - `Product::images()` -> `->orderBy('sort_order')`
     - `Product::thumbnail()` -> `hasOne(...)->where('is_thumbnail', true)`
     - `Order::statusHistories()` -> `->orderBy('created_at')`
     - `Complaint::evidences()` -> `->orderBy('sort_order')`
     - `Complaint::messages()` -> `->orderBy('created_at')`
     - `Store::couriers()` / `Courier::stores()` -> `->withTimestamps()`

---

## 5. Pola Query Scope (`scope*`)

Gunakan *local scope* dengan parameter `Builder $query` dan *return type* `Builder` untuk filter yang sering dipakai ulang di *Controller* dan *Service*:
- `scopeActive(Builder $query): Builder` (`Courier`, `Category`, `Product`, `ProductVariant`)
- `scopeVisible(Builder $query): Builder` (`Review`)
- `scopeWhereOriginAndDest(Builder $query, int $originCityId, int $destCityId, int $courierId): Builder` (`ShippingRate`)
- `scopeFilterDate(Builder $query, ?string $from, ?string $to): Builder` (`StockMovement`)

---

## 6. Domain Helpers & Cache pada Model

Logika kecil yang melekat erat pada satu entitas boleh ditempatkan di Model, sedangkan orkestrasi lintas banyak entitas wajib ditempatkan di `App\Services`:
- **Status & Harga Entitas:** `Store::isOpenForCheckout()`, `Product::isPromoActive()`, `Product::getActivePrice()`, `ProductVariant::isLowStock()`, `CartItem::getSubtotal()`, `ShippingRate::calculateCost()`.
- **Operasi Atomik Tunggal:** `UserAddress::setAsDefault()` membungkus reset + update `is_default` dalam `DB::transaction()`.
- **Konfigurasi Global Ter-Cache:** `PlatformSetting::getValue()`, `setMany()`, dan `getBankAccounts()` memanfaatkan `Cache::rememberForever('platform_settings', ...)` dan `Cache::forget('platform_settings')`.

---

## 7. Contoh Template Model Lengkap

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExampleItem extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'store_id',
        'name',
        'price',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get the store that owns this item.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Scope query to only active items.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
```
