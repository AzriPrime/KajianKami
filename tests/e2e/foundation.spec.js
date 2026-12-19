import { expect, test } from '@playwright/test';

test('primary public CTA has a visible background and readable contrast on desktop and mobile', async ({ page }) => {
    for (const width of [1440, 390]) {
        await page.setViewportSize({ width, height: 844 });
        await page.goto('/');
        const colors = await page.getByRole('link', { name: 'Cari kajian' }).evaluate((element) => {
            const style = getComputedStyle(element);
            return { foreground: style.color, background: style.backgroundColor };
        });
        expect(colors.background).toMatch(/^rgb\(\d+, \d+, \d+\)$/);
        const rgb = (value) => [...value.matchAll(/\d+/g)].slice(0, 3).map((match) => Number(match[0]));
        const luminance = (value) => rgb(value)
            .map((channel) => channel / 255)
            .map((channel) => channel <= 0.04045 ? channel / 12.92 : ((channel + 0.055) / 1.055) ** 2.4)
            .reduce((sum, channel, index) => sum + channel * [0.2126, 0.7152, 0.0722][index], 0);
        const foreground = luminance(colors.foreground);
        const background = luminance(colors.background);
        const contrast = (Math.max(foreground, background) + 0.05) / (Math.min(foreground, background) + 0.05);
        expect(contrast).toBeGreaterThanOrEqual(4.5);
    }
});

test('serves health and compiled Tailwind through Nginx', async ({ page, request }) => {
    const health = await request.get('/up');
    expect(health.ok()).toBeTruthy();

    const response = await page.goto('/');
    expect(response?.ok()).toBeTruthy();
    const heading = page.getByRole('heading', { name: 'Temukan masjid dan kajian' });
    await expect(heading).toBeVisible();
    await expect(page.getByRole('link', { name: 'Cari kajian' })).toBeVisible();
});

test('browses public directories and shows filter feedback', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    for (const [path, heading] of [['/masjid', 'Direktori masjid'], ['/kajian', 'Direktori kajian']]) {
        const response = await page.goto(path);
        expect(response?.ok()).toBeTruthy();
        await expect(page.getByRole('heading', { name: heading })).toBeVisible();
        expect(await page.evaluate(() => document.documentElement.scrollWidth > innerWidth)).toBeFalsy();
    }
    await page.goto('/kajian?date_from=invalid');
    await expect(page.getByText(/Filter tidak valid/)).toBeVisible();
});

test('shows the provisional component preview on a narrow viewport', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    const response = await page.goto('/ui-preview');
    expect(response?.ok()).toBeTruthy();
    await expect(page.getByRole('heading', { name: 'Fondasi tampilan KajianKami' })).toBeVisible();
    await expect(page.getByRole('navigation', { name: 'Navigasi pratinjau' })).toBeVisible();
    const overflow = await page.evaluate(() => document.documentElement.scrollWidth > window.innerWidth);
    expect(overflow).toBeFalsy();
});

test('renders both provisional dashboard shells without horizontal overflow', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    for (const [path, heading] of [
        ['/ui-preview/organizer', 'Dashboard penyelenggara'],
        ['/ui-preview/super-admin', 'Dashboard Super Admin'],
    ]) {
        const response = await page.goto(path);
        expect(response?.ok()).toBeTruthy();
        await expect(page.getByRole('heading', { name: heading })).toBeVisible();
        const overflow = await page.evaluate(() => document.documentElement.scrollWidth > window.innerWidth);
        expect(overflow).toBeFalsy();
    }
});
