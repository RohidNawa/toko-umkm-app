# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: customer\catalog.spec.ts >> Etalase & Katalog Produk >> halaman etalase publik menampilkan daftar produk dan dapat dicari
- Location: tests\e2e\customer\catalog.spec.ts:4:5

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
  3  | test.describe('Etalase & Katalog Produk', () => {
  4  |     test('halaman etalase publik menampilkan daftar produk dan dapat dicari', async ({ page }) => {
> 5  |         await page.goto('/etalase');
     |                    ^ Error: page.goto: net::ERR_CONNECTION_TIMED_OUT at http://127.0.0.1:8000/etalase
  6  |         await expect(page.getByText('Etalase Produk UMKM Nusantara')).toBeVisible();
  7  | 
  8  |         const searchInput = page.locator('input[name="q"]');
  9  |         if (await searchInput.isVisible()) {
  10 |             await searchInput.fill('Rendang');
  11 |             await searchInput.press('Enter');
  12 |             await expect(page).toHaveURL(/q=Rendang/i);
  13 |         }
  14 |     });
  15 | });
  16 | 
```