<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

// Same-Domain Flutter Web / PWA (/app/) handling for local php artisan serve
if ($uri === '/app') {
    header('Location: /app/', true, 301);
    exit;
}

if (strpos($uri, '/app/') === 0) {
    $filePath = __DIR__.'/public'.$uri;
    if (is_file($filePath)) {
        return false;
    }

    if (preg_match('/\.[a-zA-Z0-9]{1,10}$/', $uri)) {
        http_response_code(404);
        exit;
    }

    $appIndex = __DIR__.'/public/app/index.html';
    if (is_file($appIndex)) {
        header('Content-Type: text/html; charset=UTF-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        readfile($appIndex);
        exit;
    }
}

// This file allows us to emulate Apache's "mod_rewrite" functionality from the
// built-in PHP web server. This provides a convenient way to test a Laravel
// application without having installed a "real" web server software here.
if ($uri !== '/' && file_exists(__DIR__.'/public'.$uri)) {
    return false;
}

require_once __DIR__.'/public/index.php';
