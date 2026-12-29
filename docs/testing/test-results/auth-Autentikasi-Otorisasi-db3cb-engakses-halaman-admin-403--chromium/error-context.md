# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: auth.spec.ts >> Autentikasi & Otorisasi Peran >> customer dapat login dan dilarang mengakses halaman admin (403)
- Location: tests\e2e\auth.spec.ts:22:5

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
  3  | test.describe('Autentikasi & Otorisasi Peran', () => {
  4  |     test('admin dapat login dan mengakses dashboard admin', async ({ page }) => {
  5  |         await page.goto('/login');
  6  |         await page.locator('input[name="email"]').fill('admin@tokokita.id');
  7  |         await page.locator('input[name="password"]').fill('password123');
  8  |         await page.locator('button[type="submit"]').click();
  9  | 
  10 |         await expect(page).toHaveURL(/\/admin\/dashboard/);
  11 |     });
  12 | 
  13 |     test('penjual dapat login dan mengakses dashboard seller', async ({ page }) => {
  14 |         await page.goto('/login');
  15 |         await page.locator('input[name="email"]').fill('siti@dapurrasanusantara.id');
  16 |         await page.locator('input[name="password"]').fill('password123');
  17 |         await page.locator('button[type="submit"]').click();
  18 | 
  19 |         await expect(page).toHaveURL(/\/seller\/dashboard/);
  20 |     });
  21 | 
  22 |     test('customer dapat login dan dilarang mengakses halaman admin (403)', async ({ page }) => {
> 23 |         await page.goto('/login');
     |                    ^ Error: page.goto: net::ERR_CONNECTION_TIMED_OUT at http://127.0.0.1:8000/login
  24 |         await page.locator('input[name="email"]').fill('andi.pratama@gmail.com');
  25 |         await page.locator('input[name="password"]').fill('password123');
  26 |         await page.locator('button[type="submit"]').click();
  27 | 
  28 |         await expect(page).not.toHaveURL(/\/login/);
  29 | 
  30 |         const response = await page.goto('/admin/dashboard');
  31 |         expect(response?.status()).toBe(403);
  32 |     });
  33 | });
  34 | 
```