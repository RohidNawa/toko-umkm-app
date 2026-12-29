import { test, expect } from '@playwright/test';

test.describe('Modul Admin: Master Data & Laporan', () => {
    test.beforeEach(async ({ page }) => {
        await page.goto('/login');
        await page.locator('input[name="email"]').fill('admin@tokokita.id');
        await page.locator('input[name="password"]').fill('password123');
        await page.locator('button[type="submit"]').click();
        await expect(page).toHaveURL(/\/admin\/dashboard/);
    });

    test('admin dapat mengakses master data kategori, kurir, dan tarif ongkir', async ({ page }) => {
        for (const path of ['/admin/categories', '/admin/couriers', '/admin/shipping-rates']) {
            await page.goto(path);
            await expect(page).toHaveURL(new RegExp(path));
        }
    });

    test('admin dapat mengakses halaman verifikasi toko dan keuangan', async ({ page }) => {
        for (const path of ['/admin/stores', '/admin/finance/manual-payments', '/admin/finance/withdrawals']) {
            await page.goto(path);
            await expect(page).toHaveURL(new RegExp(path));
        }
    });
});
