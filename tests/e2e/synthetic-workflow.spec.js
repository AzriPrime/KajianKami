import { execFileSync } from 'node:child_process';
import { expect, test } from '@playwright/test';

const project = process.env.KAJIANKAMI_E2E_PROJECT;
const origin = process.env.WAVE0_BASE_URL ?? 'http://127.0.0.1:8080';

function fixture(action, email, extra = '') {
    return execFileSync('docker', [
        'compose', '-p', project, 'exec', '-T', '-u', 'www-data', 'app',
        'php', 'tests/e2e/runtime-fixture.php', action, email, extra,
    ], { encoding: 'utf8' }).trim();
}

test('synthetic organizer to public event workflow with review and moderation', async ({ page, browser }) => {
    test.skip(!project?.startsWith('kajiankami_audit_'), 'Requires an explicit isolated audit Compose project.');

    const suffix = `${Date.now()}${Math.floor(Math.random() * 1000)}`;
    const ownerEmail = `owner-${suffix}@example.test`;
    const superEmail = `super-${suffix}@example.test`;
    const password = `Sandi-Sintetis-${suffix}`;
    const organizerName = `Masjid Browser Sintetis ${suffix}`;
    const eventTitle = `Kajian Browser Sintetis ${suffix}`;
    const png = Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aRzQAAAAASUVORK5CYII=', 'base64');

    fixture('ensure-super', superEmail, password);

    await page.goto('/register');
    await page.locator('input[name=name]').fill('Pengelola Browser Sintetis');
    await page.locator('input[name=email]').fill(ownerEmail);
    await page.locator('input[name=password]').fill(password);
    await page.locator('input[name=password_confirmation]').fill(password);
    await page.getByRole('button', { name: 'Buat akun' }).click();
    await expect(page).toHaveURL(/email\/verify/);
    await page.goto('/');
    await page.locator('header').getByRole('link', { name: 'Verifikasi email' }).click();
    await expect(page).toHaveURL(/email\/verify/);

    await page.goto(fixture('verify-url', ownerEmail, origin));
    await expect(page).toHaveURL(/\/admin/);
    await page.getByRole('button', { name: 'Keluar' }).click();
    await page.goto('/login');
    await page.locator('input[name=email]').fill(ownerEmail);
    await page.locator('input[name=password]').fill(password);
    await page.getByRole('button', { name: 'Masuk' }).click();
    await expect(page).toHaveURL(/\/admin/);

    await page.goto('/admin/organizer');
    await page.locator('input[name=name]').fill(organizerName);
    await page.locator('select[name=type]').selectOption('masjid');
    await page.locator('select[name=province]').selectOption('Kalimantan Selatan');
    await page.locator('select[name=city]').selectOption('Banjarmasin');
    await page.locator('textarea[name=address]').fill('Alamat browser sintetis');
    await page.locator('input[name=contact]').fill('081200000000');
    await page.locator('input[name=logo]').setInputFiles({ name: 'logo-sintetis.png', mimeType: 'image/png', buffer: png });
    await page.getByRole('button', { name: 'Buat organisasi' }).click();
    await expect(page.locator('input[name=name]')).toHaveValue(organizerName);
    await expect(page.getByText('Profil organisasi dibuat.')).toBeVisible();

    await page.goto('/admin/verification');
    await page.locator('input[name=ktp]').setInputFiles({ name: 'ktp-sintetis.png', mimeType: 'image/png', buffer: png });
    await page.locator('input[name=sk_takmir]').setInputFiles({ name: 'sk-sintetis.png', mimeType: 'image/png', buffer: png });
    await expect(page.locator('input[name=latitude], input[name=longitude]')).toHaveCount(0);
    await page.locator('input[name=google_maps_url]').fill('https://maps.google.com/?q=-5.147665,119.432732');
    await page.getByRole('button', { name: 'Ajukan verifikasi' }).click();
    await expect(page.getByText(/menunggu review Super Admin/)).toBeVisible();

    const reviewerContext = await browser.newContext();
    const reviewer = await reviewerContext.newPage();
    await reviewer.goto('/login');
    await reviewer.locator('input[name=email]').fill(superEmail);
    await reviewer.locator('input[name=password]').fill(password);
    await reviewer.getByRole('button', { name: 'Masuk' }).click();
    await reviewer.goto('/super-admin/organizers');
    await reviewer.getByText(organizerName, { exact: true }).locator('..').getByRole('link', { name: 'Tinjau' }).click();
    const organizerId = reviewer.url().match(/organizers\/(\d+)/)?.[1];
    expect(organizerId).toBeTruthy();
    const evidence = await reviewerContext.request.get(`/super-admin/organizers/${organizerId}/documents/ktp`);
    expect(evidence.status()).toBe(200);
    expect(evidence.headers()['cache-control']).toContain('no-store');
    await reviewer.getByRole('button', { name: 'Setujui' }).click();
    await expect(reviewer.getByText(/Status: verified/)).toBeVisible();

    await page.goto('/admin/events/create');
    await expect(page.locator('input[name=contact]')).toHaveValue('081200000000');
    await expect(page.locator('input[name=map_url]')).toHaveValue('https://maps.google.com/?q=-5.147665,119.432732');
    await expect(page.locator('input[name=is_contact_public]')).not.toBeChecked();
    await page.locator('input[name=title]').fill(eventTitle);
    const tomorrow = new Date(Date.now() + 86_400_000).toLocaleString('sv-SE', { timeZone: 'Asia/Makassar' }).slice(0, 16).replace(' ', 'T');
    await page.locator('input[name=starts_at]').fill(tomorrow);
    await page.locator('select[name=mode]').selectOption('offline');
    await page.locator('input[name=venue]').fill('Ruang browser sintetis');
    await page.locator('input[name=poster]').setInputFiles({ name: 'poster-sintetis.png', mimeType: 'image/png', buffer: png });
    await page.getByRole('button', { name: 'Simpan draft' }).click();
    await expect(page.getByRole('heading', { name: eventTitle })).toBeVisible();
    const [publishResponse] = await Promise.all([
        page.waitForResponse((response) => response.url().includes('/publish')),
        page.getByRole('button', { name: 'Publikasikan' }).click(),
    ]);
    expect(publishResponse.status()).toBe(302);
    await expect(page.getByText(/Publikasi: published/)).toBeVisible();
    await page.getByRole('link', { name: 'Edit kegiatan' }).click();
    await page.locator('input[name=speaker]').fill('Pemateri uji');
    await page.getByRole('button', { name: 'Simpan perubahan' }).click();
    await expect(page.getByText(/Publikasi: published/)).toBeVisible();
    const csrfDenied = await page.context().request.post('/admin/events', { data: { title: 'Tanpa token' } });
    expect(csrfDenied.status()).toBe(419);

    const visitorContext = await browser.newContext({ viewport: { width: 390, height: 844 } });
    const visitor = await visitorContext.newPage();
    await visitor.goto('/kajian');
    const row = visitor.locator('.event-row').filter({ hasText: organizerName });
    await expect(row).toContainText('Alamat browser sintetis');
    await expect(row).toContainText('Pemateri uji');
    await expect(row).not.toContainText(eventTitle);
    expect(await visitor.evaluate(() => document.documentElement.scrollWidth > innerWidth)).toBeFalsy();
    await row.getByRole('link', { name: organizerName }).click();
    await expect(visitor.getByRole('heading', { name: eventTitle })).toBeVisible();
    const publicUrl = visitor.url();
    await expect(visitor.locator('body')).not.toContainText('081200000000');
    for (const name of ['Peta lokasi', 'Buka Peta lokasi di Google Maps']) {
        await expect(visitor.getByRole('link', { name, exact: true })).toHaveAttribute('href', 'https://maps.google.com/?q=-5.147665,119.432732');
    }
    await expect(visitor.getByRole('button', { name: 'Take down' })).toHaveCount(0);
    const posterUrl = await visitor.getByRole('img', { name: `Poster ${eventTitle}` }).getAttribute('src');
    expect((await visitorContext.request.get(posterUrl)).status()).toBe(200);
    await expect(visitor.getByRole('link', { name: 'Bagikan lewat WhatsApp' })).toBeVisible();
    const calendar = await visitorContext.request.get(`${publicUrl}/kalender.ics`);
    expect(calendar.status()).toBe(200);
    await visitor.getByRole('link', { name: organizerName }).click();
    const logoUrl = await visitor.getByRole('img', { name: `Logo ${organizerName}` }).getAttribute('src');
    expect((await visitorContext.request.get(logoUrl)).status()).toBe(200);

    await reviewer.goto('/super-admin/events');
    const openEvent = reviewer.locator('[data-open-dialog]').filter({ hasText: eventTitle });
    await openEvent.click();
    const card = reviewer.getByRole('dialog').filter({ hasText: eventTitle });
    await card.getByRole('textbox', { name: /Alasan sembunyikan/ }).fill('Moderasi browser sintetis');
    await card.getByRole('button', { name: 'Sembunyikan' }).click();
    expect((await visitor.goto(publicUrl)).status()).toBe(404);
    expect((await visitorContext.request.get(posterUrl)).status()).toBe(404);
    await reviewer.goto('/super-admin/events');
    await openEvent.click();
    await card.getByRole('button', { name: 'Tampilkan kembali' }).click();
    expect((await visitor.goto(publicUrl)).status()).toBe(200);

    await reviewer.goto(publicUrl);
    await reviewer.getByLabel('Alasan take down').fill('Uji moderasi dari halaman detail');
    await reviewer.getByRole('button', { name: 'Take down' }).click();
    await expect(reviewer).toHaveURL(/\/kajian$/);
    expect((await visitor.goto(publicUrl)).status()).toBe(404);
    await reviewer.goto('/super-admin/events');
    await openEvent.click();
    await card.getByRole('button', { name: 'Tampilkan kembali' }).click();
    expect((await visitor.goto(publicUrl)).status()).toBe(200);

    await page.getByRole('button', { name: 'Kembali ke draft' }).click();
    await expect(page.getByText(/Publikasi: draft/)).toBeVisible();
    expect((await visitor.goto(publicUrl)).status()).toBe(404);

    await reviewerContext.close();
    await visitorContext.close();
});
