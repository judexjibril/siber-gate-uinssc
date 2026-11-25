/**
 * Service Worker: Sistem Parkir QR Kampus UINSSC
 * Strategi:
 *  - Network-First tanpa menyimpan cache untuk seluruh halaman HTML, API (/api/*),
 *    dan rute dinamis (/login, /security/*, /admin/*, /civitas/*, /portal-civitas, dll)
 *    guna mencegah token @csrf kedaluwarsa (419 Page Expired) & data kuota/gerbang usang.
 *  - Network-First dengan fallback cache untuk aset statis (ikon, hero-gate-bg.png, manifest, JS).
 */

const CACHE_NAME = 'siber-gate-pwa-v3';

// Base path resolver otomatis mengikuti scope registrasi Service Worker
const SW_SCOPE = new URL('./', self.location).pathname;

// Hanya aset statis murni yang di-precache (bukan HTML dinamis bertoken CSRF)
const STATIC_ASSETS = [
    SW_SCOPE + 'manifest.json',
    SW_SCOPE + 'favicon.svg',
    SW_SCOPE + 'images/icon-192x192.png',
    SW_SCOPE + 'images/icon-512x512.png',
    SW_SCOPE + 'images/apple-touch-icon.png',
    SW_SCOPE + 'images/hero-gate-bg.png',
    SW_SCOPE + 'js/html5-qrcode.min.js'
];

// Cek apakah request merupakan halaman HTML / rute dinamis / API yang tidak boleh tersangkut di cache
function isDynamicOrApiRequest(request) {
    const url = new URL(request.url);
    let relPath = url.pathname;
    if (relPath.startsWith(SW_SCOPE)) {
        relPath = '/' + relPath.slice(SW_SCOPE.length);
    }

    if (request.mode === 'navigate') {
        return true;
    }

    const accept = request.headers.get('Accept') || '';
    if (accept.includes('text/html') || accept.includes('application/json')) {
        return true;
    }

    const noCachePrefixes = [
        '/api/',
        '/login',
        '/logout',
        '/check-civitas',
        '/security',
        '/admin',
        '/civitas',
        '/portal-civitas',
        '/dashboard',
        '/vehicles',
        '/logs',
        '/daftar-kendaraan',
        '/register-vehicle',
        '/slots'
    ];

    if (relPath === '/' || relPath === '') {
        return true;
    }

    return noCachePrefixes.some((prefix) => relPath === prefix || relPath.startsWith(prefix + '/'));
}

// Event: Install (Pre-cache aset statis dasar & langsung aktifkan versi baru)
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return Promise.allSettled(
                STATIC_ASSETS.map((url) => cache.add(url))
            );
        }).then(() => self.skipWaiting())
    );
});

// Event: Activate (Hapus seluruh cache versi lama & claim clients)
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((name) => {
                    if (name !== CACHE_NAME) {
                        return caches.delete(name);
                    }
                })
            );
        }).then(() => self.clients.claim())
    );
});

// Event: Fetch (Network-First ketat untuk HTML & API; Network-First + fallback cache untuk aset statis)
self.addEventListener('fetch', (event) => {
    if (event.request.method !== 'GET') {
        return;
    }

    if (event.request.cache === 'only-if-cached' && event.request.mode !== 'same-origin') {
        return;
    }

    if (!event.request.url.startsWith('http://') && !event.request.url.startsWith('https://')) {
        return;
    }

    // 1. Halaman HTML & Endpoint API -> Network-First murni tanpa Cache Storage agar UI, kuota, & @csrf selalu segar
    if (isDynamicOrApiRequest(event.request)) {
        event.respondWith(
            fetch(event.request, { cache: 'no-store' }).catch(() => {
                const accept = event.request.headers.get('Accept') || '';
                if (accept.includes('application/json') || event.request.url.includes('/api/')) {
                    return new Response(
                        JSON.stringify({ status: 'offline', message: 'Koneksi ke server terputus.' }),
                        { status: 503, headers: { 'Content-Type': 'application/json' } }
                    );
                }

                return new Response(
                    '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Offline - SIBER-GATE</title><style>body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#0b0f19;color:#f8fafc;font-family:system-ui,sans-serif;text-align:center;padding:24px}.box{max-width:420px;background:#131a2a;border:1px solid rgba(148,163,184,.2);border-radius:18px;padding:28px}h2{margin:0 0 10px}p{color:#cbd5e1;font-size:14px;line-height:1.6}button{margin-top:14px;padding:10px 20px;border:none;border-radius:999px;background:linear-gradient(135deg,#6366f1,#06b6d4);color:#fff;font-weight:700;cursor:pointer}</style></head><body><div class="box"><h2>Koneksi Terputus</h2><p>SIBER-GATE membutuhkan koneksi ke server kampus untuk memuat halaman dan token keamanan sesi terbaru.</p><button onclick="window.location.reload()">Muat Ulang</button></div></body></html>',
                    { status: 503, headers: { 'Content-Type': 'text/html; charset=utf-8' } }
                );
            })
        );
        return;
    }

    // 2. Aset Statis (Gambar, Ikon, Manifest, JS Lokal) -> Network-First dengan fallback cache
    event.respondWith(
        fetch(event.request)
            .then((networkResponse) => {
                if (networkResponse && networkResponse.status === 200 && networkResponse.type === 'basic') {
                    const responseClone = networkResponse.clone();
                    caches.open(CACHE_NAME).then((cache) => {
                        cache.put(event.request, responseClone);
                    });
                }
                return networkResponse;
            })
            .catch(() => {
                return caches.match(event.request).then((cachedResponse) => {
                    return cachedResponse || Response.error();
                });
            })
    );
});
