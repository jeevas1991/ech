/**
 * Capture screenshots of the running app with Edge (headless).
 * Usage: node tools/screenshot.mjs [baseUrl]
 */
import fs from 'node:fs';
import path from 'node:path';
import puppeteer from 'puppeteer-core';

const base = process.argv[2] ?? 'http://127.0.0.1:8000';
const outDir = path.resolve('storage/app/screenshots');
const edge = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';

fs.mkdirSync(outDir, { recursive: true });

const browser = await puppeteer.launch({
    executablePath: edge,
    headless: 'new',
    args: ['--no-sandbox', '--disable-gpu', '--hide-scrollbars', '--force-device-scale-factor=1'],
    defaultViewport: { width: 1440, height: 900 },
});

const page = await browser.newPage();
page.on('console', (message) => {
    if (message.type() === 'error') {
        console.log('browser console error:', message.text());
    }
});
page.on('pageerror', (error) => console.log('page error:', error.message));

const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

async function shot(name, url, { width = 1440, height = 900, full = false } = {}) {
    await page.setViewport({ width, height });
    await page.goto(base + url, { waitUntil: 'networkidle2' });
    await wait(700);
    await page.screenshot({ path: path.join(outDir, `${name}.png`), fullPage: full });
    console.log(`captured ${name} (${width}x${height})`);
}

// Login screen
await shot('01-login', '/login', { width: 1440, height: 900 });
await shot('01-login-mobile', '/login', { width: 390, height: 844 });

// Sign in
await page.setViewport({ width: 1440, height: 900 });
await page.goto(`${base}/login`, { waitUntil: 'networkidle2' });
await page.type('#username', 'admin');
await page.type('#password', 'Hospital@2026');
await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle2' }), page.click('button[type=submit]')]);
console.log('signed in as admin');

await shot('02-dashboard', '/', { width: 1440, height: 1000 });
await shot('02-dashboard-mobile', '/', { width: 390, height: 844 });
await shot('02-dashboard-tablet', '/', { width: 820, height: 1180 });

// Open the mobile menu
await page.setViewport({ width: 390, height: 844 });
await page.goto(`${base}/`, { waitUntil: 'networkidle2' });
await wait(400);
await page.click('.ech-topbar button[aria-label="Open menu"]');
await wait(400);
await page.screenshot({ path: path.join(outDir, '03-mobile-menu.png') });
console.log('captured 03-mobile-menu (390x844)');

await shot('04-tv-sw', '/tv/sw', { width: 1920, height: 1080 });
await shot('04-tv-icu1', '/tv/icu-1', { width: 1920, height: 1080 });
await shot('05-discharges', '/discharges');
await shot('06-admission-form', '/admissions/create');

// Searchable consultant dropdown
await page.goto(`${base}/admissions/create`, { waitUntil: 'networkidle2' });
await wait(500);
const combos = await page.$$('.ech-combo-trigger');
await combos[0].click();
await wait(250);
await page.type('.ech-combo-search', 'venkat');
await wait(400);
await page.screenshot({ path: path.join(outDir, '06b-consultant-search.png') });
console.log('captured 06b-consultant-search');

// Searchable bed dropdown (grouped by ward)
await page.keyboard.press('Escape');
await wait(200);
await (await page.$$('.ech-combo-trigger'))[1].click();
await wait(250);
await page.type('.ech-combo-search', 'icu 2');
await wait(400);
await page.screenshot({ path: path.join(outDir, '06c-bed-search.png') });
console.log('captured 06c-bed-search');
await page.keyboard.press('Escape');

await shot('07-admission-file', '/admissions/1', { full: true });
await shot('07b-admission-edit', '/admissions/1/edit', { full: true });
await shot('08-report-admissions', '/reports/admissions');
await shot('09-report-discharges', '/reports/discharges');
await shot('10-users', '/users');
await shot('11-masters', '/masters');
await shot('12-audit', '/audit');

// Mobile versions of the data-heavy screens
await shot('13-discharges-mobile', '/discharges', { width: 390, height: 844 });
await shot('14-report-mobile', '/reports/admissions', { width: 390, height: 844, full: true });

await browser.close();
console.log('\nsaved to', outDir);
