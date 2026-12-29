# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: seller\products.spec.ts >> Modul Seller: Produk, Stok & Pesanan >> penjual dapat mengakses halaman stok dan pesanan
- Location: tests\e2e\seller\products.spec.ts:18:5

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
  3  | test.describe('Modul Seller: Produk, Stok & Pesanan', () => {
  4  |     test.beforeEach(async ({ page }) => {
> 5  |         await page.goto('/login');
     |                    ^ Error: page.goto: net::ERR_CONNECTION_TIMED_OUT at http://127.0.0.1:8000/login
  6  |         await page.locator('input[name="email"]').fill('siti@dapurrasanusantara.id');
  7  |         await page.locator('input[name="password"]').fill('password123');
  8  |         await page.locator('button[type="submit"]').click();
  9  |         await expect(page).toHaveURL(/\/seller\/dashboard/);
  10 |     });
  11 | 
  12 |     test('penjual dapat mengakses halaman daftar produk', async ({ page }) => {
  13 |         await page.goto('/seller/products');
  14 |         await expect(page).toHaveURL(/\/seller\/products/);
  15 |         await expect(page.locator('body')).toContainText(/Produk/i);
  16 |     });
  17 | 
  18 |     test('penjual dapat mengakses halaman stok dan pesanan', async ({ page }) => {
  19 |         await page.goto('/seller/stocks');
  20 |         await expect(page).toHaveURL(/\/seller\/stocks/);
  21 | 
  22 |         await page.goto('/seller/orders');
  23 |         await expect(page).toHaveURL(/\/seller\/orders/);
  24 |     });
  25 | });
  26 | 
```