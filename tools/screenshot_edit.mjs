/**
 * Visual check for the "bed will change" notice on the edit screen.
 * Opens admission 6, picks a different vacant bed, screenshots without saving.
 */
import path from 'node:path';
import puppeteer from 'puppeteer-core';

const base = 'http://127.0.0.1:8000';
const outDir = path.resolve('storage/app/screenshots');
const browser = await puppeteer.launch({
    executablePath: 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
    headless: 'new',
    args: ['--no-sandbox', '--disable-gpu'],
    defaultViewport: { width: 1440, height: 1100 },
});

const page = await browser.newPage();
await page.goto(`${base}/login`, { waitUntil: 'networkidle2' });
await page.type('#username', 'admin');
await page.type('#password', 'Hospital@2026');
await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle2' }), page.click('button[type=submit]')]);

await page.goto(`${base}/admissions/6/edit`, { waitUntil: 'networkidle2' });
await new Promise((resolve) => setTimeout(resolve, 600));

const triggers = await page.$$('.ech-combo-trigger');
await triggers[1].click();
await new Promise((resolve) => setTimeout(resolve, 300));

// Pick the first selectable bed that is not the current one.
const picked = await page.evaluate(() => {
    const current = document.querySelector('.ech-combo-trigger')?.textContent?.trim();
    const items = [...document.querySelectorAll('.ech-combo-item')].filter(
        (item) => !item.disabled && item.textContent.trim() !== 'Unassigned (no bed)',
    );

    if (!items.length) {
        return null;
    }

    const chosen = items[0];
    const label = chosen.textContent.trim();
    chosen.click();

    return `${label} (was ${current})`;
});

await new Promise((resolve) => setTimeout(resolve, 600));
console.log('picked bed:', picked);

await page.screenshot({ path: path.join(outDir, '07c-edit-bed-change.png'), fullPage: true });
console.log('captured 07c-edit-bed-change');

await browser.close();
