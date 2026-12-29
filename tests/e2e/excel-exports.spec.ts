import { test, expect } from '@playwright/test';
import * as fs from 'fs';
import * as path from 'path';

const SPREADSHEET_OUTPUT_DIR = path.resolve(process.cwd(), 'docs/testing/spreadsheet-output');

const SELLER_REPORTS = [
    { url: '/seller/reports/sales', type: 'sales', label: 'LAP-02 Penjualan Periodik' },
    { url: '/seller/reports/transactions', type: 'transactions', label: 'LAP-03 Rincian Transaksi' },
    { url: '/seller/reports/top-products', type: 'top-products', label: 'LAP-04 Produk Terlaris' },
    { url: '/seller/reports/categories', type: 'categories', label: 'LAP-05 Penjualan per Kategori' },
    { url: '/seller/reports/inventory', type: 'inventory', label: 'LAP-06 Status Persediaan' },
    { url: '/seller/reports/stock-movements', type: 'stock-movements', label: 'LAP-07 Kartu Stok' },
    { url: '/seller/reports/balance', type: 'balance', label: 'LAP-08 Mutasi Saldo Toko' },
    { url: '/seller/reports/cancellations', type: 'cancellations', label: 'LAP-09 Pembatalan & Retur' },
];

const ADMIN_REPORTS = [
    { url: '/admin/reports/stores', type: 'admin-stores', label: 'LAP-11 Rekap Antar-Toko' },
    { url: '/admin/reports/payouts', type: 'admin-payouts', label: 'LAP-12 Realisasi Payout' },
];

test.describe('Pengujian Ekspor Laporan Excel (.xlsx) TokoKita', () => {
    test.beforeAll(() => {
        if (!fs.existsSync(SPREADSHEET_OUTPUT_DIR)) {
            fs.mkdirSync(SPREADSHEET_OUTPUT_DIR, { recursive: true });
        }
    });

    test('penjual dapat mengunduh semua 8 laporan toko dalam format Excel (.xlsx)', async ({ page }) => {
        await page.goto('/login');
        await page.locator('input[name="email"]').fill('siti@dapurrasanusantara.id');
        await page.locator('input[name="password"]').fill('password123');
        await page.locator('button[type="submit"]').click();
        await expect(page).toHaveURL(/\/seller\/dashboard/);

        for (const report of SELLER_REPORTS) {
            await page.goto(report.url);
            const exportLink = page.getByRole('link', { name: 'Ekspor Excel' });
            await expect(exportLink, `Tombol Ekspor Excel harus tampil pada ${report.label}`).toBeVisible();

            const [download] = await Promise.all([
                page.waitForEvent('download'),
                exportLink.click(),
            ]);

            const filename = download.suggestedFilename();
            const pattern = new RegExp(`^laporan-${report.type}-\\d{8}_\\d{6}\\.xlsx$`, 'i');
            expect(filename, `Nama file ${report.label} harus sesuai pola`).toMatch(pattern);

            await download.saveAs(path.join(SPREADSHEET_OUTPUT_DIR, filename));
        }
    });

    test('admin dapat mengunduh semua 2 laporan platform dalam format Excel (.xlsx)', async ({ page }) => {
        await page.goto('/login');
        await page.locator('input[name="email"]').fill('admin@tokokita.id');
        await page.locator('input[name="password"]').fill('password123');
        await page.locator('button[type="submit"]').click();
        await expect(page).toHaveURL(/\/admin\/dashboard/);

        for (const report of ADMIN_REPORTS) {
            await page.goto(report.url);
            const exportLink = page.getByRole('link', { name: 'Ekspor Excel' });
            await expect(exportLink, `Tombol Ekspor Excel harus tampil pada ${report.label}`).toBeVisible();

            const [download] = await Promise.all([
                page.waitForEvent('download'),
                exportLink.click(),
            ]);

            const filename = download.suggestedFilename();
            const pattern = new RegExp(`^laporan-${report.type}-\\d{8}_\\d{6}\\.xlsx$`, 'i');
            expect(filename, `Nama file ${report.label} harus sesuai pola`).toMatch(pattern);

            await download.saveAs(path.join(SPREADSHEET_OUTPUT_DIR, filename));
        }
    });
});
