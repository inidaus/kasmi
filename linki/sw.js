/*
 * KAS-MIWH Service Worker
 * Strategi:
 *  - Aset statis (CSS/JS/font/img) -> cache-first
 *  - Navigasi HTML -> network-first dengan fallback offline.html
 */
const CACHE_VERSION = 'kasmiwh-v1';
const OFFLINE_URL   = '/offline.html';

const PRECACHE = [
    OFFLINE_URL,
    '/manifest.webmanifest',
    '/assets/img/logomi.png',
    '/assets/img/favicon-32x32.png',
    '/assets/img/favicon-16x16.png',
    '/assets/img/apple-touch-icon.png',
    '/assets/img/android-chrome-192x192.png',
    '/assets/img/android-chrome-512x512.png'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_VERSION).then((cache) => cache.addAll(PRECACHE)).then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => Promise.all(
            keys.filter((k) => k !== CACHE_VERSION).map((k) => caches.delete(k))
        )).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') {
        return;
    }
    const url = new URL(req.url);
    if (url.origin !== self.location.origin) {
        return;
    }

    if (req.mode === 'navigate') {
        event.respondWith(
            fetch(req).catch(() => caches.match(OFFLINE_URL))
        );
        return;
    }

    const isAsset = /\.(?:css|js|png|jpg|jpeg|gif|svg|webp|ico|woff2?|ttf|eot)$/i.test(url.pathname);
    if (isAsset) {
        event.respondWith(
            caches.match(req).then((cached) => cached || fetch(req).then((res) => {
                const copy = res.clone();
                caches.open(CACHE_VERSION).then((cache) => cache.put(req, copy)).catch(() => {});
                return res;
            }).catch(() => cached))
        );
    }
});
