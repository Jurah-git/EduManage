"use strict";

const CACHE_NAME = "edumanage-public-v1";
const OFFLINE_URL = "/offline.html";

const PUBLIC_ASSET_PREFIXES = ["/pwa-icons/", "/build/"];

const PUBLIC_ASSET_FILES = ["/favicon.svg"];

self.addEventListener("install", (event) => {
    event.waitUntil(
        caches
            .open(CACHE_NAME)
            .then((cache) => cache.add(OFFLINE_URL))
            .then(() => self.skipWaiting()),
    );
});

self.addEventListener("activate", (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((keys) =>
                Promise.all(
                    keys
                        .filter(
                            (key) =>
                                key.startsWith("edumanage-public-") &&
                                key !== CACHE_NAME,
                        )
                        .map((key) => caches.delete(key)),
                ),
            )
            .then(() => self.clients.claim()),
    );
});

function isPublicAsset(url) {
    return (
        PUBLIC_ASSET_FILES.includes(url.pathname) ||
        PUBLIC_ASSET_PREFIXES.some((prefix) => url.pathname.startsWith(prefix))
    );
}

function isSafePublicResponse(response) {
    if (!response || !response.ok || response.type !== "basic") {
        return false;
    }

    const cacheControl = response.headers.get("Cache-Control") || "";

    if (/\b(private|no-store)\b/i.test(cacheControl)) {
        return false;
    }

    return true;
}

self.addEventListener("fetch", (event) => {
    const request = event.request;

    if (request.method !== "GET") {
        return;
    }

    const url = new URL(request.url);

    if (url.origin !== self.location.origin) {
        return;
    }

    // Les pages HTML ne sont jamais mises en cache.
    if (request.mode === "navigate") {
        event.respondWith(
            fetch(request).catch(() => caches.match(OFFLINE_URL)),
        );
        return;
    }

    // Les API, données privées et fichiers personnels sont ignorés.
    if (!isPublicAsset(url)) {
        return;
    }

    event.respondWith(
        caches.open(CACHE_NAME).then(async (cache) => {
            try {
                const response = await fetch(request);

                if (isSafePublicResponse(response)) {
                    await cache.put(request, response.clone());
                }

                return response;
            } catch (error) {
                const cached = await cache.match(request);

                if (cached) {
                    return cached;
                }

                return Response.error();
            }
        }),
    );
});

self.addEventListener("push", (event) => {
    let data = {};

    try {
        data = event.data ? event.data.json() : {};
    } catch (error) {
        data = {
            title: "EduManage",
            body: event.data ? event.data.text() : "Nouvelle notification.",
        };
    }

    const title = data.title || "EduManage";

    const options = {
        body: data.body || "Vous avez une nouvelle notification.",
        icon: data.icon || "/pwa-icons/icon-192x192.png",
        badge: data.badge || "/pwa-icons/icon-192x192.png",
        tag: data.tag || "edumanage-notification",
        data: {
            url: data.url || "/",
        },
        vibrate: [200, 100, 200],
        renotify: true,
    };

    event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener("notificationclick", (event) => {
    event.notification.close();

    const targetUrl = new URL(
        event.notification.data?.url || "/",
        self.location.origin,
    ).href;

    event.waitUntil(
        (async () => {
            const windows = await self.clients.matchAll({
                type: "window",
                includeUncontrolled: true,
            });

            const existingWindow = windows.find(
                (client) => new URL(client.url).origin === self.location.origin,
            );

            if (existingWindow) {
                try {
                    await existingWindow.focus();
                    await existingWindow.navigate(targetUrl);
                    return;
                } catch (error) {
                    console.error("Erreur ouverture fenêtre :", error);
                }
            }

            return self.clients.openWindow(targetUrl);
        })(),
    );
});
