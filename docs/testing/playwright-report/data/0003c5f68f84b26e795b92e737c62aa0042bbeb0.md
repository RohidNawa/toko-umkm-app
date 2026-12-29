# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: excel-exports.spec.ts >> Pengujian Ekspor Laporan Excel (.xlsx) TokoKita >> admin dapat mengunduh semua 2 laporan platform dalam format Excel (.xlsx)
- Location: tests\e2e\excel-exports.spec.ts:55:5

# Error details

```
Test timeout of 30000ms exceeded.
```

```
Error: expect(page).toHaveURL(expected) failed

Expected pattern: /\/admin\/dashboard/
Error: Test timeout of 30000ms exceeded.

Call log:
  - Expect "toHaveURL" with timeout 5000ms
  - Test timeout of 30000ms exceeded.

```

# Test source

```ts
  1  | import { test, expect } from '@playwright/test';
  2  | import * as fs from 'fs';
  3  | import * as path from 'path';
  4  | 
  5  | const SPREADSHEET_OUTPUT_DIR = path.resolve(process.cwd(), 'docs/testing/spreadsheet-output');
  6  | 
  7  | const SELLER_REPORTS = [
  8  |     { url: '/seller/reports/sales', type: 'sales', label: 'LAP-02 Penjualan Periodik' },
  9  |     { url: '/seller/reports/transactions', type: 'transactions', label: 'LAP-03 Rincian Transaksi' },
  10 |     { url: '/seller/reports/top-products', type: 'top-products', label: 'LAP-04 Produk Terlaris' },
  11 |     { url: '/seller/reports/categories', type: 'categories', label: 'LAP-05 Penjualan per Kategori' },
  12 |     { url: '/seller/reports/inventory', type: 'inventory', label: 'LAP-06 Status Persediaan' },
  13 |     { url: '/seller/reports/stock-movements', type: 'stock-movements', label: 'LAP-07 Kartu Stok' },
  14 |     { url: '/seller/reports/balance', type: 'balance', label: 'LAP-08 Mutasi Saldo Toko' },
  15 |     { url: '/seller/reports/cancellations', type: 'cancellations', label: 'LAP-09 Pembatalan & Retur' },
  16 | ];
  17 | 
  18 | const ADMIN_REPORTS = [
  19 |     { url: '/admin/reports/stores', type: 'admin-stores', label: 'LAP-11 Rekap Antar-Toko' },
  20 |     { url: '/admin/reports/payouts', type: 'admin-payouts', label: 'LAP-12 Realisasi Payout' },
  21 | ];
  22 | 
  23 | test.describe('Pengujian Ekspor Laporan Excel (.xlsx) TokoKita', () => {
  24 |     test.beforeAll(() => {
  25 |         if (!fs.existsSync(SPREADSHEET_OUTPUT_DIR)) {
  26 |             fs.mkdirSync(SPREADSHEET_OUTPUT_DIR, { recursive: true });
  27 |         }
  28 |     });
  29 | 
  30 |     test('penjual dapat mengunduh semua 8 laporan toko dalam format Excel (.xlsx)', async ({ page }) => {
  31 |         await page.goto('/login');
  32 |         await page.locator('input[name="email"]').fill('siti@dapurrasanusantara.id');
  33 |         await page.locator('input[name="password"]').fill('password123');
  34 |         await page.locator('button[type="submit"]').click();
  35 |         await expect(page).toHaveURL(/\/seller\/dashboard/);
  36 | 
  37 |         for (const report of SELLER_REPORTS) {
  38 |             await page.goto(report.url);
  39 |             const exportLink = page.getByRole('link', { name: 'Ekspor Excel' });
  40 |             await expect(exportLink, `Tombol Ekspor Excel harus tampil pada ${report.label}`).toBeVisible();
  41 | 
  42 |             const [download] = await Promise.all([
  43 |                 page.waitForEvent('download'),
  44 |                 exportLink.click(),
  45 |             ]);
  46 | 
  47 |             const filename = download.suggestedFilename();
  48 |             const pattern = new RegExp(`^laporan-${report.type}-\\d{8}_\\d{6}\\.xlsx$`, 'i');
  49 |             expect(filename, `Nama file ${report.label} harus sesuai pola`).toMatch(pattern);
  50 | 
  51 |             await download.saveAs(path.join(SPREADSHEET_OUTPUT_DIR, filename));
  52 |         }
  53 |     });
  54 | 
  55 |     test('admin dapat mengunduh semua 2 laporan platform dalam format Excel (.xlsx)', async ({ page }) => {
  56 |         await page.goto('/login');
  57 |         await page.locator('input[name="email"]').fill('admin@tokokita.id');
  58 |         await page.locator('input[name="password"]').fill('password123');
  59 |         await page.locator('button[type="submit"]').click();
> 60 |         await expect(page).toHaveURL(/\/admin\/dashboard/);
     |                            ^ Error: expect(page).toHaveURL(expected) failed
  61 | 
  62 |         for (const report of ADMIN_REPORTS) {
  63 |             await page.goto(report.url);
  64 |             const exportLink = page.getByRole('link', { name: 'Ekspor Excel' });
  65 |             await expect(exportLink, `Tombol Ekspor Excel harus tampil pada ${report.label}`).toBeVisible();
  66 | 
  67 |             const [download] = await Promise.all([
  68 |                 page.waitForEvent('download'),
  69 |                 exportLink.click(),
  70 |             ]);
  71 | 
  72 |             const filename = download.suggestedFilename();
  73 |             const pattern = new RegExp(`^laporan-${report.type}-\\d{8}_\\d{6}\\.xlsx$`, 'i');
  74 |             expect(filename, `Nama file ${report.label} harus sesuai pola`).toMatch(pattern);
  75 | 
  76 |             await download.saveAs(path.join(SPREADSHEET_OUTPUT_DIR, filename));
  77 |         }
  78 |     });
  79 | });
  80 | 
```