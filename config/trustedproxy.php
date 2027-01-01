<?php

return [
    // Who may set X-Forwarded-* (client IP, https). "*" is right only when the app is
    // reachable solely through our own proxy, as in docker-compose.prod.yml.
    'proxies' => env('TRUSTED_PROXIES'),
];
