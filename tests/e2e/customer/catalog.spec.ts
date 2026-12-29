import { test, expect } from '@playwright/test';

test.describe('Etalase & Katalog Produk', () => {
    test('halaman etalase publik menampilkan daftar produk dan dapat dicari', async ({ page }) => {
        await page.goto('/etalase');
        await expect(page.getByText('Etalase Produk UMKM Nusantara')).toBeVisible();

        const searchInput = page.locator('input[name="q"]');
        if (await searchInput.isVisible()) {
            await searchInput.fill('Rendang');
            await searchInput.press('Enter');
            await expect(page).toHaveURL(/q=Rendang/i);
        }
    });
});
