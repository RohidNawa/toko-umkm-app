# Dokumentasi Perancangan Database — TokoKita

Dokumen ini menjelaskan rancangan skema basis data MySQL 8.0+ untuk aplikasi **TokoKita** (Laravel 10) yang diturunkan langsung dari [class-diagram.puml](file:///d:/laragon/www/toko-umkm-app/docs/uml/class-diagram.puml) dan didefinisikan dalam format DBML pada [erd.dbml](file:///d:/laragon/www/toko-umkm-app/docs/database/erd.dbml).

> **Cara Visualisasi ERD:** Salin isi [erd.dbml](file:///d:/laragon/www/toko-umkm-app/docs/database/erd.dbml) ke [dbdiagram.io](https://dbdiagram.io) untuk melihat diagram relasi interaktif beserta *cardinality* dan indeksnya.

---

## 1. Konvensi Skema & Integritas Data

1. **Penamaan Laravel:** Seluruh tabel menggunakan `snake_case` jamak (*plural*), kolom menggunakan `snake_case`, dan kunci asing (*foreign key*) mengikuti pola `<nama_tabel_singular>_id`.
2. **Timestamps & Append-Only Logs:**
   - Tabel entitas utama dan transaksional memiliki `created_at` dan `updated_at` (`$table->timestamps()`).
   - Tabel pencatatan historis/audit (*append-only*): `stock_movements`, `order_status_histories`, `store_balance_ledgers`, dan `complaint_messages` hanya menggunakan `created_at` karena baris log tidak boleh diubah setelah ditulis.
3. **Soft Deletes (`deleted_at`):** Diterapkan pada `stores`, `products`, `product_variants`, dan `orders` untuk menjaga keutuhan riwayat faktur, mutasi stok, serta laporan historis ketika data dinonaktifkan atau dihapus oleh pengguna.
4. **Data Snapshot Atomik:** Tabel `orders` menyimpan salinan alamat pengiriman dalam kolom-kolom atomik (`shipping_recipient_name`, `shipping_phone`, `shipping_province`, `shipping_city_id`, `shipping_city_name`, `shipping_district`, `shipping_postal_code`, `shipping_detail_address`) dan `order_items` menyimpan `product_name_snapshot`, `variant_snapshot`, `unit_price_snapshot`, serta `weight_gram_snapshot` agar perubahan alamat, nama produk, atau harga di masa mendatang tidak merusak keakuratan faktur dan laporan keuangan.

---

## 2. Daftar 27 Tabel & Penjelasan Relasi Antar Tabel

### 2.1 Kelompok Pengguna, Alamat & Notifikasi
| Tabel | Relasi Utama | Penjelasan |
|---|---|---|
| `users` | `1:N` ke `user_addresses`, `orders`, `payment_groups`, `reviews`, `complaints`; `1:1` ke `stores`, `carts` | Menyimpan akun `customer`, `seller`, dan `admin` beserta status verifikasi email dan status aktif akun. |
| `user_addresses` | `N:1` ke `users` (`user_id`) | Menyimpan multi-alamat pengiriman pembeli dengan penanda `is_default` untuk alamat utama. |
| `notifications` | Polimorfik (`notifiable_type`, `notifiable_id` -> `users.id`) | Tabel standar *Laravel Database Notifications* dengan PK `uuid` untuk notifikasi *in-app*. |

### 2.2 Kelompok Toko UMKM & Pengiriman Master
| Tabel | Relasi Utama | Penjelasan |
|---|---|---|
| `stores` | `1:1` ke `users` (`user_id` *unique*); `1:N` ke `products`, `orders`, `withdrawals`, `store_balance_ledgers` | Profil toko UMKM (1 pengguna maksimal 1 toko), status persetujuan Admin, status buka/tutup, rekening *payout*, serta saldo `pending_balance` dan `available_balance`. |
| `couriers` | `1:N` ke `store_couriers`, `shipping_rates` | Data master jasa ekspedisi yang dikelola Admin. |
| `store_couriers` | Tabel *pivot* (`store_id` -> `stores.id`, `courier_id` -> `couriers.id`) | Menghubungkan toko UMKM dengan kurir yang diaktifkan pada tokonya (*unique* `(store_id, courier_id)`). |
| `shipping_rates` | `N:1` ke `couriers` (`courier_id`) | Master tarif ongkos kirim per kg berdasarkan `origin_city_id`, `destination_city_id`, dan `courier_id`. |

### 2.3 Kelompok Katalog, Varian, Promo & Kartu Stok
| Tabel | Relasi Utama | Penjelasan |
|---|---|---|
| `categories` | *Self-referencing* `N:1` (`parent_id` -> `categories.id`); `1:N` ke `products` | Kategori produk 2 tingkat (Kategori Induk `parent_id = NULL` dan Sub-Kategori). |
| `products` | `N:1` ke `stores`, `categories`; `1:N` ke `product_images`, `product_variants`, `reviews` | Data induk produk beserta konfigurasi diskon/promo berbasis rentang tanggal (`promo_start_at`–`promo_end_at`) dan ambang stok kritis. |
| `product_images` | `N:1` ke `products` (`product_id`) | Menyimpan hingga 5 foto produk beserta penanda gambar utama (`is_thumbnail`). |
| `product_variants` | `N:1` ke `products` (`product_id`); `1:N` ke `stock_movements`, `cart_items`, `order_items` | Menyimpan SKU, harga, dan stok riil per varian (atau varian *default* untuk produk tunggal) sebagai target `lockForUpdate()`. |
| `stock_movements` | `N:1` ke `product_variants`, `stores` | Kartu stok (*append-only*) yang mencatat setiap mutasi stok (`initial`, `restock`, `order_reserved`, `order_cancelled`, `order_expired`, `adjustment`). |

### 2.4 Kelompok Keranjang & Transaksi Multi-Toko
| Tabel | Relasi Utama | Penjelasan |
|---|---|---|
| `carts` | `1:1` ke `users` (`user_id` *unique*); `1:N` ke `cart_items` | Keranjang belanja milik satu pembeli. |
| `cart_items` | `N:1` ke `carts`, `product_variants` | Item produk/varian dalam keranjang (*unique* `(cart_id, product_variant_id)`) dengan flag `is_selected` untuk *selective checkout*. |
| `payment_groups` | `N:1` ke `users`; `1:N` ke `orders`; `1:1` ke `payments` | Wadah tagihan gabungan (*order splitting*): satu pembayaran mencakup satu atau lebih `orders` dari toko berbeda. |
| `orders` | `N:1` ke `payment_groups`, `users`, `stores`; `1:N` ke `order_items`, `order_status_histories`; `1:1` ke `shipments`, `complaints` | Pesanan terpisah per toko dengan angka finansial lengkap (`subtotal`, `discount_total`, `shipping_cost`, `platform_fee`, `net_amount`) dan *snapshot* alamat. |
| `order_items` | `N:1` ke `orders`, `products`, `product_variants`; `1:1` ke `reviews` | Rincian item pesanan beserta *snapshot* nama, varian, harga satuan, dan berat saat *checkout*. |
| `order_status_histories` | `N:1` ke `orders` (`order_id`) | Jejak audit kronologis setiap transisi status pesanan beserta aktor pemicunya (`buyer`, `seller`, `admin`, `system`). |

### 2.5 Kelompok Pembayaran, Pengiriman & Keuangan Toko
| Tabel | Relasi Utama | Penjelasan |
|---|---|---|
| `payments` | `1:1` ke `payment_groups` (`payment_group_id` *unique*); `N:1` ke `users` (`verified_by`) | Mencatat metode (`midtrans` / `manual_transfer`), *snap_token*, bukti transfer manual, payload *webhook*, dan status verifikasi. |
| `shipments` | `1:1` ke `orders` (`order_id` *unique*) | Menyimpan nama kurir, nomor resi pengiriman (`tracking_number`), dan waktu kirim. |
| `store_balance_ledgers` | `N:1` ke `stores`; opsional `N:1` ke `orders`, `withdrawals` | Buku besar mutasi saldo toko (*escrow* masuk, pelepasan dana, potongan komisi platform, *refund*, hingga penarikan dana). |
| `withdrawals` | `N:1` ke `stores`; `N:1` ke `users` (`processed_by`) | Antrean dan riwayat pengajuan pencairan dana (*payout*) toko beserta nomor referensi transfer Admin. |

### 2.6 Kelompok Ulasan, Komplain & Pengaturan Platform
| Tabel | Relasi Utama | Penjelasan |
|---|---|---|
| `reviews` | `N:1` ke `users`, `stores`, `products`; `1:1` ke `order_items` (`order_item_id` *unique*) | Ulasan terverifikasi (maks. 1 ulasan per `order_item_id`), foto opsional, balasan penjual, dan flag moderasi `is_visible`. |
| `complaints` | `1:1` ke `orders` (`order_id` *unique*); `N:1` ke `users`, `stores`, `users` (`resolved_by`); `1:N` ke `complaint_evidences`, `complaint_messages` | Tiket komplain/retur pesanan dan keputusan mediasi Admin. |
| `complaint_evidences` | `N:1` ke `complaints` (`complaint_id`) | Normalisasi 1NF untuk menyimpan 1–3 foto bukti komplain secara atomik (`image_path`, `sort_order`). |
| `complaint_messages` | `N:1` ke `complaints`, `users` (`user_id`) | Riwayat pesan dan bukti lampiran diskusi antara Pembeli, Penjual, dan Admin pada suatu komplain. |
| `platform_settings` | Berdiri sendiri (*key-value*) | Konfigurasi global platform: persentase komisi (`commission_rate`), batas kedaluwarsa bayar, batas hari *auto-complete*, minimal *payout*, dan rekening bank resmi. |

---

## 3. Strategi Indeksasi MySQL & Integritas Transaksi

- **Pencegahan Overselling:** Pengurangan stok pada `product_variants` dan mutasi saldo pada `stores` wajib dijalankan di dalam `DB::transaction()` dengan `SELECT ... FOR UPDATE` (`lockForUpdate()`).
- **Idempotensi Keuangan:** Indeks `(order_id, type)` pada `store_balance_ledgers` memastikan pelepasan saldo (`order_release`) dan pemotongan komisi (`platform_fee`) tidak pernah tercatat ganda untuk pesanan yang sama.
- **Optimasi Pelaporan (12 Laporan):** Indeks komposit `(store_id, status, created_at)` pada `orders` serta `(store_id, created_at)` pada `stock_movements` dan `store_balance_ledgers` mempercepat agregasi *dashboard*, grafik Chart.js, dan ekspor PDF/Excel tanpa *full-table scan*.

---

## 4. Hasil Audit Normalisasi (1NF, 2NF, 3NF) & Tipe Data Moneter

1. **First Normal Form (1NF — Nilai Atomik):**
   - Bukti foto komplain yang semula berbentuk JSON array (`evidence_photos`) telah dinormalisasi menjadi tabel anak `complaint_evidences`.
   - *Snapshot* alamat pengiriman pada `orders` yang semula berbentuk JSON komposit telah dipecah menjadi kolom-kolom atomik (`shipping_recipient_name`, `shipping_phone`, `shipping_province`, `shipping_city_id`, `shipping_city_name`, `shipping_district`, `shipping_postal_code`, `shipping_detail_address`).
   - Kolom `notifications.data` (bawaan framework Laravel) dan `payments.raw_payload` (log audit mentah respons *webhook* pihak ketiga) dipertahankan sebagai payload audit non-relasional.
2. **Second Normal Form (2NF — Bebas Ketergantungan Parsial):**
   - Seluruh 27 tabel menggunakan *surrogate primary key* tunggal (`id`), sehingga tidak ada ketergantungan parsial terhadap *composite primary key*.
3. **Third Normal Form (3NF — Bebas Ketergantungan Transitif):**
   - Atribut non-kunci bergantung penuh pada *primary key* masing-masing tabel.
   - **Denormalisasi Terkontrol (*Controlled Denormalization*):** Beberapa kolom seperti `products.promo_price`, `stores.pending_balance`/`available_balance`, `stores.avg_rating`, `products.avg_rating`/`total_sold`, serta `order_items.product_id` dan `stock_movements.store_id` dipertahankan secara sadar untuk integritas *snapshot* historis dan efisiensi kueri 12 laporan tanpa *join* berlebih.
4. **Presisi Kolom Moneter:**
   - Seluruh 15+ kolom nilai uang dan tarif (`price`, `promo_value`, `promo_price`, `cost_per_kg`, `total_amount`, `service_fee`, `shipping_cost`, `subtotal`, `discount_total`, `platform_fee`, `net_amount`, `unit_price_snapshot`, `amount`, `pending_balance`, `available_balance`) menggunakan tipe **`DECIMAL(15,2)` / `DECIMAL(12,2)`** (nol kolom `FLOAT`/`DOUBLE`).
