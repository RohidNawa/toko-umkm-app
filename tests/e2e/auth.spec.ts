import { test, expect } from '@playwright/test';

test.describe('Autentikasi & Otorisasi Peran', () => {
    test('admin dapat login dan mengakses dashboard admin', async ({ page }) => {
        await page.goto('/login');
        await page.locator('input[name="email"]').fill('admin@tokokita.id');
        await page.locator('input[name="password"]').fill('password123');
        await page.locator('button[type="submit"]').click();

        await expect(page).toHaveURL(/\/admin\/dashboard/);
    });

    test('penjual dapat login dan mengakses dashboard seller', async ({ page }) => {
        await page.goto('/login');
        await page.locator('input[name="email"]').fill('siti@dapurrasanusantara.id');
        await page.locator('input[name="password"]').fill('password123');
        await page.locator('button[type="submit"]').click();

        await expect(page).toHaveURL(/\/seller\/dashboard/);
    });

    test('customer dapat login dan dilarang mengakses halaman admin (403)', async ({ page }) => {
        await page.goto('/login');
        await page.locator('input[name="email"]').fill('andi.pratama@gmail.com');
        await page.locator('input[name="password"]').fill('password123');
        await page.locator('button[type="submit"]').click();

        await expect(page).not.toHaveURL(/\/login/);

        const response = await page.goto('/admin/dashboard');
        expect(response?.status()).toBe(403);
    });
});
