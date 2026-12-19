import { expect, test } from '@playwright/test';

const ready = process.env.NFR04_GEO_READY === '1';
const origin = process.env.WAVE0_BASE_URL;
const path = process.env.NFR04_GEO_PATH;
const marker = process.env.NFR04_GEO_MARKER;
test.skip(!ready, 'Run after E-05 GEO is available in the isolated NFR project.');

test('NFR-04 GEO directory renders synthetic results on desktop and mobile', async ({ page }) => {
    expect(origin).toBe('http://127.0.0.1:8082');
    expect(path).toMatch(/^\/(?!\/)/);
    expect(marker).toBeTruthy();

    for (const width of [1440, 390]) {
        await page.setViewportSize({ width, height: 844 });
        const response = await page.goto(path);
        expect(response?.status()).toBe(200);
        await expect(page.getByText(marker, { exact: false }).first()).toBeVisible();
        expect(await page.evaluate(() => document.documentElement.scrollWidth > innerWidth)).toBe(false);
    }
});
