const CACHE_NAME = 'dompetku-v1';

self.addEventListener('install', () => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
        )
    );
    self.clients.claim();
});

// Biarkan request transaksi selalu ambil data terbaru dari server
self.addEventListener('fetch', (event) => {
    event.respondWith(fetch(event.request));
});