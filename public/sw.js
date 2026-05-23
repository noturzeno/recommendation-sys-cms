/**
 * Service Worker for Performance Optimization
 * Caches static assets and API responses for better performance
 */

const CACHE_NAME = 'vo-keystone-v1';
const STATIC_CACHE = 'static-v1';
const DYNAMIC_CACHE = 'dynamic-v1';

// Assets to cache immediately
const STATIC_ASSETS = [
    '/',
    '/css/index.css',
    '/assets/admin/css/master.css',
    '/assets/admin/js/master.js',
    '/assets/admin/js/sidebar.js',
    '/assets/admin/js/performance.js',
    '/js/click-tracking.js',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/webfonts/fa-solid-900.woff2',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/webfonts/fa-regular-400.woff2'
];

// Install event - cache static assets
self.addEventListener('install', event => {
    console.log('Service Worker: Installing...');
    
    event.waitUntil(
        caches.open(STATIC_CACHE)
            .then(cache => {
                console.log('Service Worker: Caching static assets');
                // Cache assets individually to handle failures gracefully
                return Promise.allSettled(
                    STATIC_ASSETS.map(url => {
                        return fetch(url)
                            .then(response => {
                                if (response.ok) {
                                    return cache.put(url, response);
                                } else {
                                    console.warn('Service Worker: Failed to cache', url, response.status);
                                }
                            })
                            .catch(error => {
                                console.warn('Service Worker: Error caching', url, error);
                                // Don't throw - continue with other assets
                            });
                    })
                );
            })
            .then(() => {
                console.log('Service Worker: Static assets cached');
                return self.skipWaiting();
            })
            .catch(error => {
                console.error('Service Worker: Installation failed', error);
                // Still skip waiting to activate the service worker
                return self.skipWaiting();
            })
    );
});

// Activate event - clean up old caches
self.addEventListener('activate', event => {
    console.log('Service Worker: Activating...');
    
    event.waitUntil(
        caches.keys()
            .then(cacheNames => {
                return Promise.all(
                    cacheNames.map(cacheName => {
                        if (cacheName !== STATIC_CACHE && cacheName !== DYNAMIC_CACHE) {
                            console.log('Service Worker: Deleting old cache:', cacheName);
                            return caches.delete(cacheName);
                        }
                    })
                );
            })
            .then(() => {
                console.log('Service Worker: Activated');
                return self.clients.claim();
            })
    );
});

// Fetch event - serve from cache, fallback to network
self.addEventListener('fetch', event => {
    // Skip non-GET requests
    if (event.request.method !== 'GET') {
        return;
    }

    // Skip chrome-extension and other non-http requests
    if (!event.request.url.startsWith('http')) {
        return;
    }

    // Skip admin system AJAX requests (they have query parameters and should always fetch fresh)
    const isAdminSystemAjax = event.request.url.includes('/admin/system/admin') && 
                               (event.request.url.includes('?page=') || 
                                event.request.url.includes('?search=') || 
                                event.request.url.includes('?status=') ||
                                event.request.url.includes('&'));
    
    if (isAdminSystemAjax) {
        return;
    }

    // Skip DataTables AJAX requests (e.g. /admin/shops?draw=2&columns...) so they always hit the server
    const isDataTablesAjax = event.request.url.includes('/admin/shops') && event.request.url.includes('draw=');
    if (isDataTablesAjax) {
        return;
    }

    event.respondWith(
        caches.match(event.request)
            .then(cachedResponse => {
                // Don't serve cached responses for onboarding API
                if (event.request.url.includes('/api/onboarding/should-show')) {
                    return fetch(event.request);
                }
                
                // Return cached version if available
                if (cachedResponse) {
                    console.log('Service Worker: Serving from cache:', event.request.url);
                    return cachedResponse;
                }

                // Otherwise fetch from network
                return fetch(event.request)
                    .then(response => {
                        // Don't cache if not a valid response
                        if (!response || response.status !== 200 || response.type !== 'basic') {
                            return response;
                        }

                        // Clone the response
                        const responseToCache = response.clone();

                        // Cache dynamic content (exclude onboarding API and admin AJAX)
                        if ((event.request.url.includes('/api/') || 
                            event.request.url.includes('/admin/') ||
                            event.request.url.includes('.php')) &&
                            !event.request.url.includes('/api/onboarding/should-show') &&
                            !event.request.url.includes('/admin/system/admin')) {
                            
                            caches.open(DYNAMIC_CACHE)
                                .then(cache => {
                                    cache.put(event.request, responseToCache);
                                });
                        }

                        return response;
                    })
                    .catch(() => {
                        // event.respondWith() must receive a Response; never return undefined
                        if (event.request.mode === 'navigate') {
                            return caches.match('/').then(cached => {
                                return cached || new Response(
                                    '<!DOCTYPE html><html><body><h1>Offline</h1><p>Please check your connection and try again.</p></body></html>',
                                    { headers: { 'Content-Type': 'text/html' }, status: 503, statusText: 'Service Unavailable' }
                                );
                            });
                        }
                        return new Response(
                            JSON.stringify({ error: 'Offline', message: 'Network request failed.' }),
                            { headers: { 'Content-Type': 'application/json' }, status: 503, statusText: 'Service Unavailable' }
                        );
                    });
            })
    );
});

// Background sync for offline functionality
self.addEventListener('sync', event => {
    if (event.tag === 'background-sync') {
        console.log('Service Worker: Background sync triggered');
        // Handle background sync tasks here
    }
});

// Push notifications (if needed in the future)
self.addEventListener('push', event => {
    if (event.data) {
        const data = event.data.json();
        console.log('Service Worker: Push notification received:', data);
        
        const options = {
            body: data.body,
            icon: '/favicon.ico',
            badge: '/favicon.ico',
            tag: 'vo-keystone-notification'
        };

        event.waitUntil(
            self.registration.showNotification(data.title, options)
        );
    }
});

// Notification click handler
self.addEventListener('notificationclick', event => {
    event.notification.close();
    
    event.waitUntil(
        clients.openWindow('/')
    );
});
