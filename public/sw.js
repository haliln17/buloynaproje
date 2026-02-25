// Buloyna Service Worker - v1
const CACHE = 'buloyna-v1';
const STATIC = [
    '/assets/js/app.js',
    '/assets/img/default-avatar.svg',
];

self.addEventListener('install', e => {
    e.waitUntil(
        caches.open(CACHE).then(c => c.addAll(STATIC)).then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', e => {
    e.waitUntil(
        caches.keys().then(keys =>
            Promise.all(keys.filter(k => k !== CACHE).map(k => caches.delete(k)))
        ).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', e => {
    // API isteklerini ve navigasyonu cache'leme
    const url = new URL(e.request.url);
    if (url.pathname.startsWith('/api/') || e.request.method !== 'GET') return;

    // Statik asset'leri cache-first ile sun
    if (url.pathname.startsWith('/assets/')) {
        e.respondWith(
            caches.match(e.request).then(cached => cached || fetch(e.request).then(res => {
                if (res.ok) {
                    const clone = res.clone();
                    caches.open(CACHE).then(c => c.put(e.request, clone));
                }
                return res;
            }))
        );
    }
});
