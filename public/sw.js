const CACHE_NAME = 'sistema-cache-v1';
const urlsToCache = [
  '/',
  '/manifest.json',
  '/icon.svg'
];

// Instalar Service Worker y cachear recursos iniciales
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        return cache.addAll(urlsToCache);
      })
  );
});

// Estrategia de Cache First con Network Fallback
self.addEventListener('fetch', event => {
  event.respondWith(
    caches.match(event.request)
      .then(response => {
        // Devuelve el cache si existe, si no haz la petición a red
        return response || fetch(event.request).then(fetchResponse => {
            // Se podría actualizar el cache aquí, pero dejémoslo simple
            return fetchResponse;
        });
      })
      .catch(() => {
          // Fallback offline (podría ser una vista offline)
      })
  );
});

// Activar y limpiar caches viejos
self.addEventListener('activate', event => {
  const cacheWhitelist = [CACHE_NAME];
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames.map(cacheName => {
          if (cacheWhitelist.indexOf(cacheName) === -1) {
            return caches.delete(cacheName);
          }
        })
      );
    })
  );
});
