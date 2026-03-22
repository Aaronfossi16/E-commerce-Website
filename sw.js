const CACHE_NAME = 'tfac-store-v1';
const urlsToCache = [
  '/PHP/Introduction/MyStore/assets/css/style.css',
  '/PHP/Introduction/MyStore/index.php'
];

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => cache.addAll(urlsToCache))
  );
});

self.addEventListener('fetch', event => {
  event.respondWith(
    caches.match(event.request)
      .then(response => response || fetch(event.request))
  );
});
