const CACHE_NAME = 'elkamedis-shell-v1';
const STATIC_ASSETS = [
    '/favicon.svg',
    '/apple-touch-icon.png',
    '/css/liquid-glass.css',
    '/js/liquid-glass.js',
    '/assets/logo-uny.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches
            .open(CACHE_NAME)
            .then((cache) => cache.addAll(STATIC_ASSETS))
            .catch(() => {}),
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((keys) =>
                Promise.all(
                    keys
                        .filter((k) => k !== CACHE_NAME)
                        .map((k) => caches.delete(k)),
                ),
            ),
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    if (event.request.method !== 'GET') return;
    const url = new URL(event.request.url);
    if (url.origin !== self.location.origin) return;

    // Network-first for HTML pages; stale-while-revalidate for static assets
    if (event.request.mode === 'navigate') {
        event.respondWith(
            fetch(event.request).catch(() => caches.match(event.request)),
        );
        return;
    }

    if (/\.(css|js|svg|png|jpg|webp|woff2?)$/i.test(url.pathname)) {
        event.respondWith(
            caches.match(event.request).then((cached) => {
                const networkFetch = fetch(event.request)
                    .then((response) => {
                        if (response && response.ok) {
                            const copy = response.clone();
                            caches
                                .open(CACHE_NAME)
                                .then((cache) =>
                                    cache.put(event.request, copy),
                                );
                        }
                        return response;
                    })
                    .catch(() => cached);
                return cached || networkFetch;
            }),
        );
    }
});
