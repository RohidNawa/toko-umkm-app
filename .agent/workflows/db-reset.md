---
description: Reset database TokoKita dengan php artisan migrate:fresh --seed, verifikasi seluruh tabel terbentuk, dan laporkan jumlah record per tabel.
---

# Workflow: Database Reset & Seeding Verification (`db-reset`)

Gunakan workflow ini untuk mereset ulang skema basis data MySQL `tokokita`, menjalankan seluruh migrasi dan seeder, serta memverifikasi kelengkapan tabel dan jumlah data *dummy*.

## Langkah-langkah

1. **Pastikan konfigurasi `.env` mengarah ke database `tokokita`:**
   - Periksa `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=tokokita`, dan kredensial MySQL lokal.

2. **Jalankan migrasi ulang beserta seeder:**
   ```bash
   php artisan migrate:fresh --seed
   ```
   *(Catatan: Pada lingkungan Windows dengan sandbox aktif, jika koneksi ke `127.0.0.1:3306` terblokir oleh sandbox, jalankan perintah ini dengan `BypassSandbox: true`).*

3. **Verifikasi seluruh tabel berhasil dibuat:**
   - Jalankan perintah berikut menggunakan `php artisan tinker` atau `mysql` CLI untuk memastikan seluruh **29 tabel domain** (+ `migrations` / tabel framework) telah terbentuk:
   ```bash
   php artisan db:show --counts
   ```
   Atau melalui MySQL CLI langsung:
   ```sql
   SELECT table_name, table_rows
   FROM information_schema.tables
   WHERE table_schema = 'tokokita'
   ORDER BY table_name;
   ```

4. **Hitung jumlah record eksak (`COUNT(*)`) di setiap tabel dan laporkan:**
   - Jalankan kueri atau skrip `tinker` berikut agar jumlah baris yang dilaporkan akurat (bukan estimasi `table_rows` InnoDB):
   ```bash
   php artisan tinker --execute="collect(\DB::select('SHOW TABLES'))->map(fn(\$t) => array_values((array)\$t)[0])->each(fn(\$tbl) => print(\$tbl . ': ' . \DB::table(\$tbl)->count() . PHP_EOL));"
   ```

5. **Konfirmasi kelulusan verifikasi kepada pengguna:**
   - Tampilkan daftar seluruh tabel beserta jumlah *record*-nya dalam bentuk tabel ringkas.
   - Pastikan target minimum data *dummy* terpenuhi (`stores >= 3`, `users` pembeli `>= 10`, `products >= 50`, `orders >= 100`, serta `daily_store_sales_summaries` dan `daily_product_sales_summaries` terisi).
