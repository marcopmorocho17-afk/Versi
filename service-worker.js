const CACHE_NAME = 'carolina-calendar-shell-v2';
const CORE_ASSETS = [
    './index.html',
    './styles.css',
    './manifest.webmanifest',
    './offline.html',
    './app-icon.svg',
    './art/illustrations/adventure.svg',
    './art/illustrations/anniversary.svg',
    './art/illustrations/christmas.svg',
    './art/illustrations/distance.svg',
    './art/illustrations/graduation.svg',
    './art/illustrations/memory.svg',
    './art/illustrations/mjs.svg',
    './art/illustrations/music.svg',
    './art/illustrations/video.svg'
];
const CORE_PATHS = new Set(CORE_ASSETS.map(function (asset) {
    return new URL(asset, self.location.href).pathname;
}));
const OFFLINE_URL = new URL('./offline.html', self.location.href).href;
const INDEX_URL = new URL('./index.html', self.location.href).href;

self.addEventListener('install', function (event) {
    event.waitUntil((async function () {
        const cache = await caches.open(CACHE_NAME);
        await cache.addAll(CORE_ASSETS);
        await self.skipWaiting();
    })());
});

self.addEventListener('activate', function (event) {
    event.waitUntil((async function () {
        const cacheNames = await caches.keys();
        await Promise.all(cacheNames
            .filter(function (name) {
                return name.startsWith('carolina-calendar-shell-') && name !== CACHE_NAME;
            })
            .map(function (name) {
                return caches.delete(name);
            }));
        await self.clients.claim();
    })());
});

self.addEventListener('fetch', function (event) {
    const request = event.request;
    const requestUrl = new URL(request.url);
    if (request.method !== 'GET' || requestUrl.origin !== self.location.origin) return;

    if (request.mode === 'navigate') {
        event.respondWith(fetch(request).catch(async function () {
            const calendarPage = await caches.match(INDEX_URL);
            if (calendarPage) return calendarPage;
            const offlinePage = await caches.match(OFFLINE_URL);
            if (offlinePage) return offlinePage;
            return new Response('Conéctate a internet para abrir el calendario.', {
                status: 503,
                headers: { 'Content-Type': 'text/plain; charset=utf-8' }
            });
        }));
        return;
    }

    if (!CORE_PATHS.has(requestUrl.pathname)) return;
    event.respondWith((async function () {
        const cached = await caches.match(request);
        if (cached) return cached;

        const response = await fetch(request);
        if (response.ok) {
            const cache = await caches.open(CACHE_NAME);
            await cache.put(request, response.clone());
        }
        return response;
    })());
});
