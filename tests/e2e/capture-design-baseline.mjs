import { execFileSync } from 'node:child_process';
import { randomBytes } from 'node:crypto';
import { mkdirSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { chromium } from '@playwright/test';

const project = process.env.KAJIANKAMI_E2E_PROJECT;
const base = process.env.WAVE0_BASE_URL;
if (!project?.startsWith('kajiankami_audit_') || base !== 'http://127.0.0.1:8081') {
    throw new Error('Use an explicit isolated audit Compose project and loopback port 8081.');
}

const password = randomBytes(32).toString('hex');
const docker = (...args) => execFileSync('docker', [
    'compose', '-p', project, 'exec', '-T', '-u', 'www-data',
    '-e', 'DESIGN_FIXTURE_ISOLATED=1', '-e', `DESIGN_FIXTURE_PROJECT=${project}`,
    '-e', `DESIGN_FIXTURE_PASSWORD=${password}`, 'app', ...args,
], { encoding: 'utf8' }).trim();
const fixture = JSON.parse(docker('php', 'tests/e2e/design-fixture.php'));
const out = join(process.cwd(), 'Current_UI_Screenshots');
mkdirSync(out, { recursive: true });
const browser = await chromium.launch({ headless: true });
const rows = [];

async function capture(page, size, id, url, expected = 200, note = '') {
    const response = await page.goto(base + url, { waitUntil: 'networkidle' });
    const status = response?.status() ?? 0;
    if (status !== expected) throw new Error(`${id}: ${url} returned ${status}, expected ${expected}`);
    const filename = `${id}-${size}.png`;
    await page.screenshot({ path: join(out, filename), fullPage: true, animations: 'disabled' });
    const displayUrl = id === 'reset-password' ? '/reset-password/{synthetic-token}?email=synthetic@example.test' : url;
    rows.push(`| ${id} | ${size} | ${displayUrl.replaceAll('|', '%7C')} | ${status} | [${filename}](${filename}) | ${note} |`);
}

async function login(page, email) {
    await page.goto(base + '/login');
    await page.locator('input[name=email]').fill(email);
    await page.locator('input[name=password]').fill(password);
    await page.getByRole('button', { name: 'Masuk' }).click();
    await page.waitForURL(/\/(admin|super-admin|email\/verify)(?:$|\?)/);
    await page.waitForLoadState('networkidle');
}

for (const [size, viewport] of Object.entries({ desktop: { width: 1440, height: 900 }, mobile: { width: 390, height: 844 } })) {
    const anonymous = await browser.newContext({ viewport });
    const publicPage = await anonymous.newPage();
    for (const [id, url] of [
        ['home', '/'], ['mosques-index', '/masjid'], ['mosques-show', `/masjid/${fixture.organizer_slug}`],
        ['events-index', '/kajian'], ['events-show', `/kajian/${fixture.event_slug}`],
        ['mosques-geo', '/masjid?near_lat=-5.147665&near_lon=119.432732&radius=5'],
        ['events-geo', '/kajian?near_lat=-5.147665&near_lon=119.432732&radius=5'],
        ['mosques-empty', '/masjid?q=tidak-ada-hasil-desain'],
        ['events-invalid-filter', '/kajian?radius=3&near_lat=-5.1&near_lon=119.4'],
        ['login', '/login'], ['register', '/register'], ['forgot-password', '/forgot-password'],
        ['reset-password', `/reset-password/${fixture.reset_token}?email=${encodeURIComponent(fixture.owner_email)}`],
        ['ui-preview', '/ui-preview'], ['ui-preview-organizer', '/ui-preview/organizer'],
        ['ui-preview-super-admin', '/ui-preview/super-admin'],
    ]) await capture(publicPage, size, id, url);
    await capture(publicPage, size, 'error-404', '/halaman-tidak-ada-desain', 404);
    const rendered419 = docker('php', '-r', "require 'vendor/autoload.php'; $app=require 'bootstrap/app.php'; $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap(); echo view('errors.419')->render();");
    await publicPage.setContent(rendered419.replace('<head>', `<head><base href="${base}/">`), { waitUntil: 'networkidle' });
    await publicPage.screenshot({ path: join(out, `error-419-template-${size}.png`), fullPage: true, animations: 'disabled' });
    rows.push(`| error-419-template | ${size} | rendered Blade template | template | [error-419-template-${size}.png](error-419-template-${size}.png) | CSRF behavior verified in regression; no runtime fault induced |`);
    const rendered500 = docker('php', '-r', "require 'vendor/autoload.php'; $app=require 'bootstrap/app.php'; $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap(); echo view('errors.500')->render();");
    await publicPage.setContent(rendered500.replace('<head>', `<head><base href="${base}/">`), { waitUntil: 'networkidle' });
    await publicPage.screenshot({ path: join(out, `error-500-template-${size}.png`), fullPage: true, animations: 'disabled' });
    rows.push(`| error-500-template | ${size} | rendered Blade template | template | [error-500-template-${size}.png](error-500-template-${size}.png) | No runtime fault induced |`);
    await anonymous.close();

    const ownerContext = await browser.newContext({ viewport });
    const ownerPage = await ownerContext.newPage();
    await login(ownerPage, fixture.owner_email);
    for (const [id, url] of [
        ['admin-dashboard', '/admin'], ['admin-organizer', '/admin/organizer'],
        ['admin-verification', '/admin/verification'], ['admin-events-index', '/admin/events'],
        ['admin-events-create', '/admin/events/create'], ['admin-events-show', `/admin/events/${fixture.event_id}`],
        ['admin-events-edit', `/admin/events/${fixture.event_id}/edit`],
        ['admin-events-draft', `/admin/events/${fixture.draft_id}`],
    ]) await capture(ownerPage, size, id, url);
    await capture(ownerPage, size, 'error-403', '/super-admin', 403);
    await ownerContext.close();

    const unverifiedContext = await browser.newContext({ viewport });
    const unverifiedPage = await unverifiedContext.newPage();
    await login(unverifiedPage, fixture.unverified_email);
    await capture(unverifiedPage, size, 'verify-email', '/email/verify');
    await unverifiedContext.close();

    const superContext = await browser.newContext({ viewport });
    const superPage = await superContext.newPage();
    await login(superPage, fixture.super_email);
    for (const [id, url] of [
        ['super-dashboard', '/super-admin'], ['super-organizers-index', '/super-admin/organizers'],
        ['super-organizers-show', `/super-admin/organizers/${fixture.pending_organizer_id}`],
        ['super-events-index', '/super-admin/events'], ['super-categories-index', '/super-admin/categories'],
        ['super-users-index', '/super-admin/users'],
    ]) await capture(superPage, size, id, url);
    await superContext.close();
}

await browser.close();
writeFileSync(join(out, 'README.md'), [
    '# Current UI screenshots — synthetic local baseline', '',
    'Captured at 1440×900 desktop and 390×844 mobile against isolated audit Compose on 18 Desember 2026 WITA. Full-page PNGs. Fixture accounts and content use `@example.test` and synthetic labels; the generated password and reset token were held only in process memory.',
    'The 419 and 500 images are rendered Blade templates; no runtime fault was induced. 403 and 404 are live HTTP responses. These images record the interim E-06A UI, not approved final design.', '',
    '| Page | Viewport | Path/state | HTTP | Screenshot | Note |', '|---|---|---|---:|---|---|',
    ...rows, '',
].join('\n'));
console.log(`Captured ${rows.length} screenshots in ${out}; no credentials written.`);
