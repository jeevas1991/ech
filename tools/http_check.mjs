/**
 * End-to-end HTTP smoke check against the running dev server.
 * Usage: node tools/http_check.mjs [baseUrl]
 */
const base = process.argv[2] ?? 'http://127.0.0.1:8000';

const jar = new Map();

function saveCookies(headers) {
    const raw = typeof headers.getSetCookie === 'function' ? headers.getSetCookie() : (headers['set-cookie'] ?? []);

    for (const cookie of raw) {
        const [pair] = cookie.split(';');
        const index = pair.indexOf('=');
        jar.set(pair.slice(0, index), pair.slice(index + 1));
    }
}

function cookieHeader() {
    return [...jar.entries()].map(([k, v]) => `${k}=${v}`).join('; ');
}

async function request(path, options = {}) {
    const response = await fetch(base + path, {
        redirect: 'manual',
        ...options,
        headers: {
            cookie: cookieHeader(),
            ...(options.headers ?? {}),
        },
    });

    saveCookies(response.headers);
    const body = await response.text();

    return { status: response.status, location: response.headers.get('location'), body };
}

function pageComponent(body) {
    // Inertia v3 embeds the payload as <script data-page="app" type="application/json">.
    const v3 = body.match(/<script data-page="app"[^>]*type="application\/json">([\s\S]*?)<\/script>/);

    if (v3) {
        return JSON.parse(v3[1]);
    }

    const v2 = body.match(/data-page="([^"]*)"/);

    if (!v2) {
        return null;
    }

    try {
        return JSON.parse(v2[1].replace(/&quot;/g, '"').replace(/&amp;/g, '&').replace(/&#039;/g, "'"));
    } catch {
        return null;
    }
}

const results = [];

const login = await request('/login');
const token = (login.body.match(/name="csrf-token" content="([^"]+)"/) ?? [])[1];
results.push(['GET /login', login.status, login.body.includes('Sign in')]);

const guarded = await request('/');
results.push(['GET / (guest)', guarded.status, guarded.location === `${base}/login`, guarded.location]);

const form = new URLSearchParams({ username: 'admin', password: 'Hospital@2026', remember: '1' });
const post = await request('/login', {
    method: 'POST',
    headers: {
        'content-type': 'application/x-www-form-urlencoded',
        'x-csrf-token': token ?? '',
    },
    body: form.toString(),
});
results.push(['POST /login', post.status, post.location]);

const dashboard = await request('/');
const page = pageComponent(dashboard.body);
results.push([
    'GET / (auth)',
    dashboard.status,
    page?.component,
    page?.props?.census ? `beds=${page.props.census.totals.beds} occupied=${page.props.census.totals.occupied} unassigned=${page.props.census.totals.unassigned}` : 'no census',
]);

if (page?.props?.census) {
    const firstWard = page.props.census.wards[0];
    results.push(['census wards', page.props.census.wards.length > 0 ? 200 : 500, `wards=${page.props.census.wards.length}`, `first=${firstWard.name} beds=${firstWard.total}`]);
}

const tv = await request('/tv/sw');
const tvPage = pageComponent(tv.body);
results.push(['GET /tv/sw', tv.status, tvPage?.component, `board=${tvPage?.props?.board?.label}`]);

const reports = await request('/reports/admissions');
results.push(['GET /reports/admissions', reports.status, pageComponent(reports.body)?.props?.rows?.length + ' rows']);

const users = await request('/users');
results.push(['GET /users', users.status, pageComponent(users.body)?.props?.users?.length + ' users']);

const masters = await request('/masters');
results.push(['GET /masters', masters.status, pageComponent(masters.body)?.props?.stats ? 'ok' : 'missing']);

const audit = await request('/audit');
results.push(['GET /audit', audit.status, pageComponent(audit.body)?.props?.logs?.total + ' logs']);

let failures = 0;
for (const row of results) {
    const ok = row[1] >= 200 && row[1] < 400;
    if (!ok) failures++;
    console.log(`${ok ? 'PASS' : 'FAIL'}  ${row.filter((cell) => cell !== undefined).join('  |  ')}`);
}

console.log(failures === 0 ? '\nall checks passed' : `\n${failures} check(s) failed`);
process.exit(failures === 0 ? 0 : 1);
