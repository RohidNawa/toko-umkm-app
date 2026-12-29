import { test, expect } from '@playwright/test';

test.describe('Modul Seller: Produk, Stok & Pesanan', () => {
    test.beforeEach(async ({ page }) => {
        await page.goto('/login');
        await page.locator('input[name="email"]').fill('siti@dapurrasanusantara.id');
        await page.locator('input[name="password"]').fill('password123');
        await page.locator('button[type="submit"]').click();
        await expect(page).toHaveURL(/\/seller\/dashboard/);
    });

    test('penjual dapat mengakses halaman daftar produk', async ({ page }) => {
        await page.goto('/seller/products');
        await expect(page).toHaveURL(/\/seller\/products/);
        await expect(page.locator('body')).toContainText(/Produk/i);
    });

    test('penjual dapat mengakses halaman stok dan pesanan', async ({ page }) => {
        await page.goto('/seller/stocks');
        await expect(page).toHaveURL(/\/seller\/stocks/);

        await page.goto('/seller/orders');
        await expect(page).toHaveURL(/\/seller\/orders/);
    });
});
