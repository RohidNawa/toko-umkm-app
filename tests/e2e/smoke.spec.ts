import { test, expect } from '@playwright/test';

test.describe('TokoKita Smoke Test', () => {
    test('halaman login dapat diakses dengan baik', async ({ page }) => {
        await page.goto('/login');
        await expect(page).toHaveTitle(/TokoKita/i);
        await expect(page.locator('input[name="email"]')).toBeVisible();
        await expect(page.locator('input[name="password"]')).toBeVisible();
        await expect(page.locator('button[type="submit"]')).toBeVisible();
    });

    test('halaman etalase publik dapat diakses', async ({ page }) => {
        await page.goto('/etalase');
        await expect(page.getByText('Etalase Produk UMKM Nusantara')).toBeVisible();
    });
});
