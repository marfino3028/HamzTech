// Versi 12 Des 2026 sempat memasang service worker. Berkas ini melepasnya dari peramban pengunjung dan menghapus cache-nya.
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (e) => e.waitUntil(
  caches.keys().then((k) => Promise.all(k.filter((n) => n.startsWith('hamztech-')).map((n) => caches.delete(n))))
    .then(() => self.registration.unregister())
));
