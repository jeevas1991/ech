import puppeteer from 'puppeteer-core';

const edge = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
const base = 'http://127.0.0.1:8000';

const browser = await puppeteer.launch({
    executablePath: edge,
    headless: 'new',
    args: ['--no-sandbox'],
    defaultViewport: { width: 1920, height: 1080 },
});

const page = await browser.newPage();
await page.goto(`${base}/login`, { waitUntil: 'networkidle2' });
await page.type('#username', 'admin');
await page.type('#password', 'Hospital@2026');
await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle2' }), page.click('button[type=submit]')]);

await page.goto(`${base}/tv/sw`, { waitUntil: 'networkidle2' });
await new Promise((resolve) => setTimeout(resolve, 800));

const info = await page.evaluate(() => {
    const title = document.querySelector('.ech-tv-title');
    const head = document.querySelector('.ech-tv-head');

    if (!title) {
        return { found: false, headHtml: head ? head.outerHTML.slice(0, 400) : null };
    }

    const style = window.getComputedStyle(title);
    const rect = title.getBoundingClientRect();

    return {
        found: true,
        text: title.textContent,
        display: style.display,
        color: style.color,
        fontSize: style.fontSize,
        opacity: style.opacity,
        visibility: style.visibility,
        rect: { x: rect.x, y: rect.y, w: rect.width, h: rect.height },
        headChildren: [...head.children].map((child) => `${child.tagName}:${child.className}:${child.getBoundingClientRect().width}`),
        bodyBg: window.getComputedStyle(document.body).backgroundColor,
    };
});

console.log(JSON.stringify(info, null, 2));
await browser.close();
