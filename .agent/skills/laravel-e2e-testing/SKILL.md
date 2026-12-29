---
name: laravel-e2e-testing
description: Konvensi pengujian End-to-End (E2E) menggunakan Playwright (TypeScript, Chromium) untuk aplikasi Laravel 10 TokoKita, mencakup struktur folder, akun uji seeder, pola penulisan test, eksekusi, dan pelaporan.
---

# Skill: Laravel 10 E2E Testing dengan Playwright (TokoKita)

Gunakan skill ini saat menulis, menjalankan, atau meninjau pengujian *End-to-End* (E2E) pada aplikasi **TokoKita** menggunakan **Playwright (`@playwright/test`)** dengan TypeScript dan browser **Chromium**.

---

## 1. Konfigurasi Proyek & Output

- **File konfigurasi:** [playwright.config.ts](file:///d:/laragon/www/toko-umkm-app/playwright.config.ts)
- **Direktori test:** `tests/e2e/`
- **Browser target:** `chromium` (`Desktop Chrome`) saja.
- **Artefak otomatis:**
  - `trace: 'on'`
  - `screenshot: 'only-on-failure'`
  - `video: 'on'`
- **Lokasi laporan HTML & hasil test:** `docs/testing/playwright-report/`
- **Base URL:** `http://127.0.0.1:8000` (dapat diubah via variabel lingkungan `PLAYWRIGHT_BASE_URL`).

---

## 2. Struktur File & Penamaan

```text
tests/e2e/
├── smoke.spec.ts                 # Uji cepat halaman publik & login
├── auth.spec.ts                  # Registrasi, login, logout, proteksi role
├── customer/
│   ├── catalog.spec.ts           # Etalase, pencarian, filter, detail produk
│   ├── cart-checkout.spec.ts     # Keranjang multi-toko & checkout
│   └── order-review.spec.ts      # Riwayat pesanan, komplain, ulasan
├── seller/
│   ├── products.spec.ts          # CRUD produk, varian, promo
│   ├── stock-orders.spec.ts      # Restock kartu stok & proses pesanan/resi
│   └── finance-reports.spec.ts   # Payout & 9 laporan toko
└── admin/
    ├── verification.spec.ts      # Verifikasi toko & moderasi
    └── master-reports.spec.ts    # Kategori, kurir, tarif, & laporan platform
```

- Gunakan ekstensi `.spec.ts` dengan nama file `kebab-case`.
- Kelompokkan skenario dengan `test.describe('Nama Modul', ...)` dan tulis deskripsi `test('...', ...)` dalam **Bahasa Indonesia** yang menjelaskan perilaku bisnis.

---

## 3. Akun Uji dari Seeder

Seluruh akun uji menggunakan password default: **`password123`** (berasal dari `database/seeders/UserAndStoreSeeder.php`).

| Peran | Email | Keterangan |
|---|---|---|
| **Admin** | `admin@tokokita.id` | Akses penuh `/admin/*` |
| **Seller** | `siti@dapurrasanusantara.id` | Pemilik toko *Dapur Rasa Nusantara* (`/seller/*`) |
| **Seller** | `budi@batiksekararum.id` | Pemilik toko *Batik Sekar Arum* |
| **Customer** | `andi.pratama@gmail.com` | Pembeli umum (`/customer/*`) |

---

## 4. Konvensi Penulisan Test

1. **Gunakan Locator yang Resilien:**
   - Utamakan `getByRole()`, `getByLabel()`, `getByPlaceholder()`, atau `getByText()` dibanding selector CSS rapuh.
2. **Isolasi Data & State:**
   - Setiap test harus mandiri dan tidak bergantung pada urutan eksekusi test lain.
   - Jika test mengubah data secara destruktif, buat data baru dengan penanda unik (misal `Date.now()`) atau bersihkan setelah selesai.
3. **Verifikasi Pesan Flash & Redirect:**
   - Pastikan setiap aksi form (simpan, ubah, hapus) memverifikasi redirect URL (`toHaveURL`) dan kemunculan *flash message* (`success` / error validasi).
4. **Uji Otorisasi Lintas Role:**
   - Pastikan `customer` yang mengakses `/seller/*` atau `/admin/*` mendapat status `403`, dan `seller` tidak dapat mengakses data milik toko lain.

---

## 5. Contoh Pola Test

```ts
import { test, expect } from '@playwright/test';

test.describe('Autentikasi TokoKita', () => {
    test('penjual dapat login dan masuk ke dashboard toko', async ({ page }) => {
        await page.goto('/login');
        await page.locator('input[name="email"]').fill('siti@dapurrasanusantara.id');
        await page.locator('input[name="password"]').fill('password123');
        await page.locator('button[type="submit"]').click();

        await expect(page).toHaveURL(/\/seller\/dashboard/);
        await expect(page.getByText('Dapur Rasa Nusantara')).toBeVisible();
    });
});
```

---

## 6. Perintah Eksekusi

Pastikan server Laravel (`php artisan serve --host=127.0.0.1 --port=8000`) sudah berjalan sebelum menjalankan test:

```bash
# Jalankan seluruh E2E test
npm run test:e2e

# Jalankan satu file test tertentu
npx playwright test tests/e2e/smoke.spec.ts

# Buka laporan HTML interaktif
npm run test:e2e:report
```
