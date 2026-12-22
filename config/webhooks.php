<?php

return [

    // Largest body accepted, in bytes. Bigger requests get a 413 response.
    'max_body_bytes' => (int) env('WEBHOOK_MAX_BODY_BYTES', 1024 * 1024),

    // Header values that are never stored.
    'redacted_headers' => ['authorization', 'proxy-authorization', 'cookie', 'php-auth-user', 'php-auth-pw', 'x-api-key'],

];
