# Analisis Kebutuhan Query Pelaporan & Optimasi Index — TokoKita

**Referensi:** [use-case.puml](file:///d:/laragon/www/toko-umkm-app/docs/uml/use-case.puml) (`LAP-01` s.d. `LAP-12`) & [erd.dbml](file:///d:/laragon/www/toko-umkm-app/docs/database/erd.dbml)  
**Dokumen:** `docs/database/laporan-query.md`

---

## 1. Ringkasan Strategi Optimasi Pelaporan

Modul pelaporan **TokoKita** melayani **12 jenis laporan** (9 laporan Pemilik Toko UMKM + 3 laporan Eksekutif Admin) dalam format *dashboard*, grafik Chart.js, tabel terfilter, serta ekspor PDF/Excel tanpa *pagination*. Tanpa optimasi khusus, kueri agregasi lintas jutaan baris `orders`, `order_items`, `stock_movements`, dan `store_balance_ledgers` akan memicu *full-table scan* dan *temporary table filesort* di MySQL.

Solusi optimasi yang diterapkan pada skema basis data:
1. **Penambahan 2 Tabel Summary Harian (*Pre-Aggregated Materialized Tables*):**
   - `daily_store_sales_summaries` — Menyimpan rekapitulasi harian penjualan, diskon, ongkir, komisi, dan pendapatan bersih per toko.
   - `daily_product_sales_summaries` — Menyimpan rekapitulasi harian unit terjual dan omzet per produk & kategori.
2. **Penambahan 7 Composite Index Tambahan** pada tabel operasional (`orders`, `product_variants`, `stock_movements`, `store_balance_ledgers`, `withdrawals`) agar seluruh kueri *real-time* maupun filter laporan berjalan menggunakan *Index Range Scan*.

---

## 2. Analisis Kebutuhan Query per Jenis Laporan (`LAP-01` s.d. `LAP-12`)

### 2.1 Laporan Pemilik Toko UMKM (`LAP-01` s.d. `LAP-09`)

| Kode | Nama Laporan | Kebutuhan Query Utama & Pola Agregasi | Tabel Sumber | Index / Summary yang Dimanfaatkan |
|---|---|---|---|---|
| `LAP-01` | **Dashboard KPI & Grafik Kinerja Toko** | 1) Hitung jumlah pesanan per status (`paid`, `processing`, `shipped`) pada `orders`.<br>2) Hitung omzet bersih periode berjalan & tren harian 30 hari.<br>3) Hitung jumlah varian stok kritis (`stock <= low_stock_threshold`).<br>4) Top 5 produk terlaris. | `orders`, `daily_store_sales_summaries`, `product_variants`, `daily_product_sales_summaries` | `orders_store_status_created_idx`, `daily_store_sales_unique`, `product_variants_prod_act_stock_idx`, `daily_prod_sales_store_date_idx` |
| `LAP-02` | **Laporan Penjualan & Pendapatan Periodik** | `SUM(completed_orders_count)`, `SUM(items_sold_count)`, `SUM(gross_sales)`, `SUM(discount_total)`, `SUM(platform_fee_total)`, `SUM(net_revenue)` dikelompokkan per `summary_date` (harian) atau `DATE_FORMAT(summary_date, '%Y-%m')` (bulanan) dalam rentang tanggal. | `daily_store_sales_summaries` (fallback: `orders`) | `daily_store_sales_unique (store_id, summary_date)` + `orders_store_status_completed_idx` |
| `LAP-03` | **Laporan Rincian Transaksi Pesanan** | `SELECT` daftar rinci `orders` `JOIN users` `LEFT JOIN shipments` dengan filter `store_id`, rentang `created_at`, `status`, dan `courier_name`, disertai `SUM()` ringkasan periode. | `orders`, `users`, `shipments` | `orders_store_status_created_idx (store_id, status, created_at)` |
| `LAP-04` | **Laporan Peringkat & Performa Produk Terlaris** | `SUM(qty_sold)`, `SUM(gross_revenue)` per `product_id` dalam rentang tanggal, `JOIN products` (`views_count`, `avg_rating`), diurutkan `qty_sold DESC` atau `gross_revenue DESC`. | `daily_product_sales_summaries`, `products` | `daily_prod_sales_store_date_idx (store_id, summary_date)` & `daily_prod_sales_unique` |
| `LAP-05` | **Laporan Penjualan per Kategori Produk** | `SUM(qty_sold)` & `SUM(gross_revenue)` `GROUP BY category_id` untuk toko tertentu pada rentang `summary_date`, `JOIN categories` untuk nama kategori & pangsa (%). | `daily_product_sales_summaries`, `categories` | `daily_prod_sales_cat_date_idx (store_id, category_id, summary_date)` |
| `LAP-06` | **Laporan Status Persediaan & Stok Kritis** | Evaluasi seluruh `product_variants` aktif milik toko (`JOIN products`), klasifikasi `Habis` (`stock = 0`), `Menipis` (`stock <= low_stock_threshold`), `Aman`, serta `SUM(stock * price)` untuk nilai aset stok. | `product_variants`, `products`, `categories` | `products_store_status_idx` & `product_variants_prod_act_stock_idx (product_id, is_active, stock)` |
| `LAP-07` | **Laporan Riwayat Pergerakan Stok (Kartu Stok)** | `SELECT` kronologis `stock_movements` `JOIN product_variants` & `products` dengan filter `store_id`, `movement_type`, `product_variant_id`, dan rentang `created_at`. | `stock_movements`, `product_variants`, `products` | `stock_mov_store_type_created_idx (store_id, movement_type, created_at)` & `stock_mov_variant_created_idx` |
| `LAP-08` | **Laporan Mutasi Saldo Toko & Pencairan Dana** | 1) Baca `pending_balance` & `available_balance` dari `stores`.<br>2) Query `store_balance_ledgers` filter `store_id`, `type`, rentang `created_at`.<br>3) Query `withdrawals` milik toko.<br>4) Agregasi grafik arus dana masuk vs ditarik. | `stores`, `store_balance_ledgers`, `withdrawals` | `balance_ledger_store_type_created_idx (store_id, type, created_at)` & `withdrawals_store_status_idx` |
| `LAP-09` | **Laporan Pembatalan, Komplain & Retur Pesanan** | 1) Hitung rasio `completed` vs `cancelled/refunded`.<br>2) `GROUP BY cancelled_by` untuk Grafik Donut penyebab batal.<br>3) Daftar rincian `orders` batal/komplain `LEFT JOIN complaints`. | `orders`, `complaints` | `orders_store_cancel_created_idx (store_id, cancelled_by, created_at)` & `complaints_store_status_idx` |

### 2.2 Laporan Administrator Platform (`LAP-10` s.d. `LAP-12`)

| Kode | Nama Laporan | Kebutuhan Query Utama & Pola Agregasi | Tabel Sumber | Index / Summary yang Dimanfaatkan |
|---|---|---|---|---|
| `LAP-10` | **Dashboard Eksekutif & Pertumbuhan Platform** | 1) KPI agregat GMV, total komisi, pesanan selesai lintas toko.<br>2) Tren GMV & komisi bulanan (`GROUP BY bulan`).<br>3) Pertumbuhan registrasi `users` & `stores` baru per bulan.<br>4) Distribusi transaksi per `category_id`. | `daily_store_sales_summaries`, `daily_product_sales_summaries`, `users`, `stores`, `withdrawals`, `complaints` | `daily_store_sales_date_idx (summary_date)`, `orders_status_completed_idx (status, completed_at)`, `users_role_active_idx` |
| `LAP-11` | **Laporan Rekapitulasi Transaksi & Komisi Antar-Toko** | `SUM(gross_sales) AS gmv`, `SUM(platform_fee_total) AS commission`, `SUM(completed_orders_count)` `GROUP BY store_id`, `JOIN stores` (kota, rating, status), urut `gmv DESC`. | `daily_store_sales_summaries`, `stores` | `daily_store_sales_date_idx` & `daily_store_sales_unique (store_id, summary_date)` |
| `LAP-12` | **Laporan Realisasi Pencairan Dana (*Payout*) Platform** | Query `withdrawals` `JOIN stores` & `users` (admin pemroses) dengan filter `status`, `store_id`, dan rentang `created_at` / `processed_at`, plus `SUM(amount) GROUP BY status`. | `withdrawals`, `stores`, `users` | `withdrawals_status_created_idx (status, created_at)` & `withdrawals_status_processed_idx (status, processed_at)` |

---

## 3. Spesifikasi Tabel Summary & Index Tambahan

### 3.1 Tabel Summary Baru
1. **`daily_store_sales_summaries`** (Migration `2026_01_01_000028`):
   - Kunci unik: `(store_id, summary_date)` — mencegah duplikasi baris per toko per hari.
   - Indeks tanggal: `summary_date` — mempercepat agregasi lintas toko oleh Admin (`LAP-10`, `LAP-11`).
2. **`daily_product_sales_summaries`** (Migration `2026_01_01_000029`):
   - Kunci unik: `(product_id, summary_date)`.
   - Indeks komposit: `(store_id, summary_date)` dan `(store_id, category_id, summary_date)` untuk `LAP-04` dan `LAP-05`.

### 3.2 Index Tambahan pada Tabel Operasional (Migration `2026_01_01_000030`)
| Tabel | Nama Index | Kolom | Tujuan Laporan |
|---|---|---|---|
| `product_variants` | `product_variants_prod_act_stock_idx` | `(product_id, is_active, stock)` | `LAP-01`, `LAP-06` |
| `stock_movements` | `stock_mov_store_type_created_idx` | `(store_id, movement_type, created_at)` | `LAP-07` |
| `orders` | `orders_store_status_completed_idx` | `(store_id, status, completed_at)` | `LAP-01`, `LAP-02` |
| `orders` | `orders_status_completed_idx` | `(status, completed_at)` | `LAP-10`, `LAP-11` |
| `orders` | `orders_store_cancel_created_idx` | `(store_id, cancelled_by, created_at)` | `LAP-09` |
| `store_balance_ledgers` | `balance_ledger_store_type_created_idx` | `(store_id, type, created_at)` | `LAP-08` |
| `withdrawals` | `withdrawals_status_processed_idx` | `(status, processed_at)` | `LAP-12` |

---

## 4. Strategi Pembaruan Data Summary

Agar data pada `daily_store_sales_summaries` dan `daily_product_sales_summaries` selalu sinkron dan akurat:
1. **Pembaruan Real-Time (Event-Driven / Service):** Setiap kali pesanan berubah status menjadi `completed` (pada `UC-24`, `UC-32`, atau `UC-37`) atau `cancelled` (pada `UC-19`, `UC-23`, `UC-28`, `UC-32`), `ReportService` melakukan operasi atomik `INSERT ... ON DUPLICATE KEY UPDATE` (upsert) pada baris `(store_id, summary_date)` dan `(product_id, summary_date)` di dalam transaksi yang sama.
2. **Rekonsiliasi Harian (Laravel Scheduler):** Sebagai pengaman tambahan (*idempotent safeguard*), sebuah *scheduled command* malam hari menghitung ulang ringkasan hari berjalan (`H-1` dan `H-0`) langsung dari tabel `orders` dan `order_items` agar tidak ada selisih angka.
