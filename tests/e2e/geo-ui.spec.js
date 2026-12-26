import { expect, test } from '@playwright/test';

test('device GEO search keeps coordinates and radius on mobile', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await page.goto('/kajian');
    await page.context().grantPermissions(['geolocation']);
    await page.context().setGeolocation({ latitude: -5.147665, longitude: 119.432732 });
    await page.getByRole('button', { name: 'Gunakan lokasi perangkat' }).click();
    await expect(page.locator('[data-geo-lon]')).toHaveValue('119.432732');
    await page.getByRole('combobox', { name: 'Radius' }).selectOption('5');
    await page.getByRole('button', { name: 'Cari' }).click();
    await expect(page).toHaveURL(/near_lat=-5\.147665/);
    await expect(page.locator('[data-geo-lat]')).toHaveValue('-5.147665');
    await expect(page.getByRole('combobox', { name: 'Radius' })).toHaveValue('5');
    expect(await page.evaluate(() => document.documentElement.scrollWidth > innerWidth)).toBe(false);
});

test('denied browser location leaves city fallback usable', async ({ page }) => {
    await page.addInitScript(() => {
        Object.defineProperty(navigator, 'geolocation', {
            configurable: true,
            value: { getCurrentPosition: (_success, error) => error({ code: 1 }) },
        });
    });
    await page.goto('/masjid');
    await page.getByRole('button', { name: 'Gunakan lokasi perangkat' }).click();
    await expect(page.getByRole('status')).toContainText('Izin lokasi ditolak');
    await page.getByRole('combobox', { name: 'Kota' }).selectOption('Banjarmasin');
    await page.getByRole('button', { name: 'Cari' }).click();
    await expect(page).toHaveURL(/city=Banjarmasin/);
    await expect(page.getByRole('heading', { name: 'Direktori masjid' })).toBeVisible();
});

for (const path of ['/masjid', '/kajian']) {
    test('region choices and reset on ' + path, async ({ page }) => {
        await page.setViewportSize({ width: 390, height: 844 });
        await page.goto(path);
        const province = page.getByLabel('Provinsi', { exact: true });
        const city = page.getByLabel('Kota', { exact: true });
        await expect(province.locator('option')).toHaveCount(6);
        await expect(city.locator('option')).toHaveText(['Semua kota', 'Banjarmasin', 'Banjarbaru', 'Martapura']);
        await city.selectOption('Banjarbaru');
        await expect(province).toHaveValue('Kalimantan Selatan');
        await page.getByRole('button', { name: 'Cari' }).click();
        await expect(city).toHaveValue('Banjarbaru');
        await province.selectOption('Kalimantan Timur');
        await expect(city).toBeDisabled();
        await expect(city).toHaveValue('');
        await province.selectOption('Kalimantan Selatan');
        await city.selectOption('Martapura');
        await page.getByRole('link', { name: 'Reset' }).click();
        await expect(city).toHaveValue('');
        await expect(province).toHaveValue('');
        expect(await page.evaluate(() => document.documentElement.scrollWidth > innerWidth)).toBe(false);
    });
}
