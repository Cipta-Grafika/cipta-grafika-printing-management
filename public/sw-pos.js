const POS_CACHE_VERSION = 'pos-cipta-v2';
const POS_STATIC_ASSETS = [
    '/images/icons/pos-icon-192.png',
    '/images/icons/pos-icon-512.png',
    '/images/icons/pos-favicon-dark.png',
    '/images/icons/pos-favicon-light.png',
    '/images/logo-cipta-dark.png',
    '/images/logo-cipta-light.png'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(POS_CACHE_VERSION).then((cache) => {
            return cache.addAll(POS_STATIC_ASSETS).catch(() => Promise.resolve());
        })
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys
                    .filter((key) => key.startsWith('pos-cipta-') && key !== POS_CACHE_VERSION)
                    .map((key) => caches.delete(key))
            );
        }).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const req = event.request;

    // Never intercept non-GET requests (POST quotations, calculations, etc.)
    if (req.method !== 'GET') {
        return;
    }

    const url = new URL(req.url);

    // Only handle same-origin requests
    if (url.origin !== self.location.origin) {
        return;
    }

    // Dynamic POS API / CSRF / estimation endpoints MUST always hit network directly
    const isDynamicApi =
        url.pathname.startsWith('/pos/csrf-token') ||
        url.pathname.startsWith('/pos/cetakia-') ||
        url.pathname.startsWith('/pos/a3plus-options') ||
        url.pathname.startsWith('/pos/refresh-data') ||
        url.pathname.startsWith('/estimation/') ||
        url.pathname.startsWith('/api/');

    if (isDynamicApi) {
        return;
    }

    // Navigation requests for /pos: Network-First so updates & CSRF tokens stay fresh
    if (req.mode === 'navigate' && url.pathname.startsWith('/pos')) {
        event.respondWith(
            fetch(req)
                .then((networkRes) => {
                    if (networkRes && networkRes.ok) {
                        const copy = networkRes.clone();
                        caches.open(POS_CACHE_VERSION).then((cache) => cache.put(req, copy));
                    }
                    return networkRes;
                })
                .catch(async () => {
                    const cached = await caches.match(req);
                    if (cached) return cached;
                    return new Response(
                        '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>POS Cipta Grafika · Offline</title><style>body{margin:0;min-height:100vh;display:grid;place-items:center;background:#0B162C;color:#f8fafc;font-family:system-ui,sans-serif;padding:24px;text-align:center}.card{max-width:420px;background:#16294d;border:1px solid rgba(255,255,255,.15);border-radius:18px;padding:28px}h1{font-size:18px;margin:0 0 8px}p{font-size:13px;color:#cbd5e1;line-height:1.5;margin:0 0 18px}button{background:#c2a857;color:#0B162C;border:0;border-radius:10px;padding:10px 18px;font-weight:700;cursor:pointer}</style></head><body><div class="card"><h1>Koneksi Internet Terputus</h1><p>POS Cipta Grafika membutuhkan koneksi ke server untuk menghitung estimasi harga terbaru. Periksa jaringan lalu muat ulang.</p><button onclick="location.reload()">Muat Ulang</button></div></body></html>',
                        { status: 503, headers: { 'Content-Type': 'text/html; charset=utf-8' } }
                    );
                })
        );
        return;
    }

    // Static assets (images, vendor css/js, fonts, vite build): Stale-While-Revalidate
    const isStaticAsset =
        url.pathname.startsWith('/images/') ||
        url.pathname.startsWith('/vendor/') ||
        url.pathname.startsWith('/fonts/') ||
        url.pathname.startsWith('/build/');

    if (isStaticAsset) {
        event.respondWith(
            caches.match(req).then((cached) => {
                const networkFetch = fetch(req)
                    .then((networkRes) => {
                        if (networkRes && networkRes.ok) {
                            const copy = networkRes.clone();
                            caches.open(POS_CACHE_VERSION).then((cache) => cache.put(req, copy));
                        }
                        return networkRes;
                    })
                    .catch(() => cached);
                return cached || networkFetch;
            })
        );
    }
});
