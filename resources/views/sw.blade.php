@php
    // Nama cache ikut berubah setiap CSS/JS dibangun ulang.
    $versi = substr(md5(@file_get_contents(public_path('assets/.vite/manifest.json')).filemtime(resource_path('views/offline.blade.php'))), 0, 10);
@endphp
const CACHE = 'hamztech-{{ $versi }}';
const AWAL = ['/offline.html', '/fonts/albert-sans.woff2', '/images/pwa/ikon-192.png'];

self.addEventListener('install', (e) => {
  e.waitUntil(caches.open(CACHE).then((c) => c.addAll(AWAL)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (e) => {
  e.waitUntil(caches.keys()
    .then((k) => Promise.all(k.filter((n) => n.startsWith('hamztech-') && n !== CACHE).map((n) => caches.delete(n))))
    .then(() => self.clients.claim()));
});

self.addEventListener('fetch', (e) => {
  const { request: r } = e;
  const u = new URL(r.url);
  if (r.method !== 'GET' || u.origin !== location.origin || r.headers.has('authorization')) return;

  // Halaman: selalu dari jaringan; cadangan luring hanya bila jaringan gagal.
  if (r.mode === 'navigate') {
    e.respondWith(fetch(r).catch(() => caches.match('/offline.html')));
    return;
  }
  // Berkas berversi (nama ber-hash atau ?v=): dari cache dulu.
  if (u.pathname.startsWith('/assets/assets/') || u.pathname.startsWith('/fonts/') || u.pathname.startsWith('/images/pwa/')) {
    e.respondWith(caches.match(r).then((ada) => ada || fetch(r).then((jawab) => {
      if (jawab.ok) { const salin = jawab.clone(); caches.open(CACHE).then((c) => c.put(r, salin)); }
      return jawab;
    })));
  }
});
