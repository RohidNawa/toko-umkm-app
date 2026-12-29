# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: admin\master-reports.spec.ts >> Modul Admin: Master Data & Laporan >> admin dapat mengakses master data kategori, kurir, dan tarif ongkir
- Location: tests\e2e\admin\master-reports.spec.ts:12:5

# Error details

```
Error: page.goto: net::ERR_CONNECTION_TIMED_OUT at http://127.0.0.1:8000/login
Call log:
  - navigating to "http://127.0.0.1:8000/login", waiting until "load"

```

# Test source

```ts
  1  | import { test, expect } from '@playwright/test';
  2  | 
  3  | test.describe('Modul Admin: Master Data & Laporan', () => {
  4  |     test.beforeEach(async ({ page }) => {
> 5  |         await page.goto('/login');
     |                    ^ Error: page.goto: net::ERR_CONNECTION_TIMED_OUT at http://127.0.0.1:8000/login
  6  |         await page.locator('input[name="email"]').fill('admin@tokokita.id');
  7  |         await page.locator('input[name="password"]').fill('password123');
  8  |         await page.locator('button[type="submit"]').click();
  9  |         await expect(page).toHaveURL(/\/admin\/dashboard/);
  10 |     });
  11 | 
  12 |     test('admin dapat mengakses master data kategori, kurir, dan tarif ongkir', async ({ page }) => {
  13 |         for (const path of ['/admin/categories', '/admin/couriers', '/admin/shipping-rates']) {
  14 |             await page.goto(path);
  15 |             await expect(page).toHaveURL(new RegExp(path));
  16 |         }
  17 |     });
  18 | 
  19 |     test('admin dapat mengakses halaman verifikasi toko dan keuangan', async ({ page }) => {
  20 |         for (const path of ['/admin/stores', '/admin/finance/manual-payments', '/admin/finance/withdrawals']) {
  21 |             await page.goto(path);
  22 |             await expect(page).toHaveURL(new RegExp(path));
  23 |         }
  24 |     });
  25 | });
  26 | 
```