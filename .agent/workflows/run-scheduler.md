---
description: Menjalankan dan menguji Laravel Scheduler & artisan command ringkasan laporan harian TokoKita secara manual
---

# Workflow: Run Scheduler (Ringkasan Laporan Harian)

Gunakan workflow ini untuk menguji secara manual artisan command `reports:generate-daily-summaries` yang mengisi tabel `daily_store_sales_summaries` dan `daily_product_sales_summaries` (terjadwal otomatis setiap hari pukul `01:00` di `app/Console/Kernel.php`).

## Langkah Pengujian

1. **Lihat daftar jadwal aktif** untuk memastikan command terdaftar pukul `01:00`:
   ```powershell
   php artisan schedule:list
   ```

2. **Jalankan command untuk tanggal kemarin (default):**
   ```powershell
   php artisan reports:generate-daily-summaries
   ```

3. **Jalankan command untuk tanggal tertentu (opsional, idempotent):**
   ```powershell
   php artisan reports:generate-daily-summaries --date=2026-12-29
   ```

4. **Jalankan scheduler secara langsung (simulasi cron):**
   ```powershell
   php artisan schedule:run
   ```

5. **Verifikasi hasil di database (opsional via Tinker):**
   ```powershell
   php artisan tinker --execute="echo 'Store summaries: ' . App\Models\DailyStoreSalesSummary::count() . PHP_EOL . 'Product summaries: ' . App\Models\DailyProductSalesSummary::count();"
   ```
