# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: smoke.spec.ts >> TokoKita Smoke Test >> halaman etalase publik dapat diakses
- Location: tests\e2e\smoke.spec.ts:12:5

# Error details

```
Error: page.goto: net::ERR_CONNECTION_TIMED_OUT at http://127.0.0.1:8000/etalase
Call log:
  - navigating to "http://127.0.0.1:8000/etalase", waiting until "load"

```

# Test source

```ts
  1  | import { test, expect } from '@playwright/test';
  2  | 
  3  | test.describe('TokoKita Smoke Test', () => {
  4  |     test('halaman login dapat diakses dengan baik', async ({ page }) => {
  5  |         await page.goto('/login');
  6  |         await expect(page).toHaveTitle(/TokoKita/i);
  7  |         await expect(page.locator('input[name="email"]')).toBeVisible();
  8  |         await expect(page.locator('input[name="password"]')).toBeVisible();
  9  |         await expect(page.locator('button[type="submit"]')).toBeVisible();
  10 |     });
  11 | 
  12 |     test('halaman etalase publik dapat diakses', async ({ page }) => {
> 13 |         await page.goto('/etalase');
     |                    ^ Error: page.goto: net::ERR_CONNECTION_TIMED_OUT at http://127.0.0.1:8000/etalase
  14 |         await expect(page.getByText('Etalase Produk UMKM Nusantara')).toBeVisible();
  15 |     });
  16 | });
  17 | 
```