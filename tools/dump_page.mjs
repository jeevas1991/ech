const base = 'http://127.0.0.1:8000';
const jar = new Map();
const save = (h) => {
    const raw = typeof h.getSetCookie === 'function' ? h.getSetCookie() : [];
    raw.forEach((c) => {
        const p = c.split(';')[0];
        const i = p.indexOf('=');
        jar.set(p.slice(0, i), p.slice(i + 1));
    });
};
const ck = () => [...jar].map(([k, v]) => `${k}=${v}`).join('; ');

let r = await fetch(`${base}/login`, { redirect: 'manual' });
save(r.headers);
const html = await r.text();
const token = (html.match(/name="csrf-token" content="([^"]+)"/) ?? [])[1];

r = await fetch(`${base}/login`, {
    method: 'POST',
    redirect: 'manual',
    headers: { cookie: ck(), 'content-type': 'application/x-www-form-urlencoded', 'x-csrf-token': token },
    body: 'username=admin&password=Hospital%402026&remember=1',
});
save(r.headers);

r = await fetch(`${base}/`, { redirect: 'manual', headers: { cookie: ck() } });
const page = (await r.text()).replace(/[\u0000-\u0008]/g, '');

const idx = page.indexOf('id="app"');
console.log('status', r.status, 'len', page.length);
console.log(page.slice(Math.max(0, idx - 80), idx + 400));

const fs = await import('node:fs');
fs.writeFileSync('storage/logs/dashboard.html', page);
console.log('\nwritten storage/logs/dashboard.html');
