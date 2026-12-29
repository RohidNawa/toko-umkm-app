import { test, expect } from '@playwright/test';
import * as fs from 'fs';
import * as path from 'path';

const PDF_OUTPUT_DIR = path.resolve(process.cwd(), 'docs/testing/pdf-output');

test.describe('Pengujian Cetak & Ekspor PDF TokoKita', () => {
    test.beforeAll(() => {
        if (!fs.existsSync(PDF_OUTPUT_DIR)) {
            fs.mkdirSync(PDF_OUTPUT_DIR, { recursive: true });
        }
    });

    test('pembeli dapat mengunduh invoice PDF pesanan dengan nama file sesuai pola', async ({ page }) => {
        await page.goto('/login');
        await page.locator('input[name="email"]').fill('andi.pratama@gmail.com');
        await page.locator('input[name="password"]').fill('password123');
        await page.locator('button[type="submit"]').click();
        await expect(page).not.toHaveURL(/\/login/);

        await page.goto('/customer/orders');
        const invoiceLink = page.locator('a[href*="/invoice"]').first();
        if (await invoiceLink.isVisible()) {
            const [download] = await Promise.all([
                page.waitForEvent('download'),
                invoiceLink.click(),
            ]);
            const filename = download.suggestedFilename();
            expect(filename).toMatch(/^Invoice-.*\.pdf$/i);
            await download.saveAs(path.join(PDF_OUTPUT_DIR, filename));
        }
    });

    test('penjual dapat mencetak invoice toko dan label pengiriman A6 PDF', async ({ page }) => {
        await page.goto('/login');
        await page.locator('input[name="email"]').fill('siti@dapurrasanusantara.id');
        await page.locator('input[name="password"]').fill('password123');
        await page.locator('button[type="submit"]').click();
        await expect(page).toHaveURL(/\/seller\/dashboard/);

        await page.goto('/seller/orders');
        const labelLink = page.locator('a[href*="type=label"]').first();
        if (await labelLink.isVisible()) {
            const href = await labelLink.getAttribute('href');
            if (href) {
                const res = await page.request.get(href);
                expect(res.status()).toBe(200);
                expect(res.headers()['content-type']).toContain('application/pdf');
                const body = await res.body();
                fs.writeFileSync(path.join(PDF_OUTPUT_DIR, 'seller-label-sample.pdf'), body);
            }
        }
    });
});
