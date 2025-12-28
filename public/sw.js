const CACHE_NAME = 'haitour-shuttle-v4-debug';
const ASSETS = [
  './',
  './manifest.json',
  './css/style.css',
  './js/alpine.js',
  './js/qrcode.min.js',
  './images/logo.png',
  './images/bca.svg',
  './images/cs_avatar.jpg'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(ASSETS))
  );
});

self.addEventListener('fetch', (event) => {
  // Navigation preload or network first for html
  if (event.request.mode === 'navigate') {
    event.respondWith(
      fetch(event.request).catch(() => {
        return caches.match(event.request);
        // Ideally return an offline.html here if not found
      })
    );
  } else {
    // Stale while revalidate for assets
    event.respondWith(
      caches.match(event.request).then((response) => {
        return response || fetch(event.request);
      })
    );
  }
});
