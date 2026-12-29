import { defineConfig, devices } from '@playwright/test';

/**
 * Konfigurasi Playwright E2E Testing untuk TokoKita (Laravel 10)
 * Hanya menggunakan browser Chromium dengan trace, screenshot saat gagal, dan video untuk setiap test.
 */
export default defineConfig({
    testDir: './tests/e2e',
    fullyParallel: true,
    forbidOnly: !!process.env.CI,
    retries: process.env.CI ? 2 : 0,
    workers: process.env.CI ? 1 : undefined,
    reporter: [
        ['html', { outputFolder: 'docs/testing/playwright-report', open: 'never' }],
        ['list'],
    ],
    outputDir: 'docs/testing/test-results',
    use: {
        baseURL: process.env.PLAYWRIGHT_BASE_URL ?? 'http://127.0.0.1:8000',
        trace: 'on',
        screenshot: 'only-on-failure',
        video: 'on',
    },
    projects: [
        {
            name: 'chromium',
            use: { ...devices['Desktop Chrome'] },
        },
    ],
});
