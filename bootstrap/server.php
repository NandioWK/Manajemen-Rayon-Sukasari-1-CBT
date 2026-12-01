<?php

/**
 * Router cepat untuk PHP built-in server (Windows/Lokal):
 * - Memberi Cache-Control & ETag pada aset /build/ dan /storage/ agar browser tidak mengunduh ulang setiap klik.
 * - Meneruskan seluruh request dinamis ke public/index.php.
 */

$publicPath = __DIR__ . '/../public';
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/');
$filePath = $publicPath . $uri;

if ($uri !== '/' && is_file($filePath)) {
    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    $mimeMap = [
        'css'   => 'text/css; charset=utf-8',
        'js'    => 'application/javascript; charset=utf-8',
        'mjs'   => 'application/javascript; charset=utf-8',
        'json'  => 'application/json; charset=utf-8',
        'svg'   => 'image/svg+xml',
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'webp'  => 'image/webp',
        'gif'   => 'image/gif',
        'ico'   => 'image/x-icon',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'pdf'   => 'application/pdf',
    ];

    if (isset($mimeMap[$ext])) {
        $mtime = filemtime($filePath) ?: 0;
        $size = filesize($filePath) ?: 0;
        $etag = '"' . md5($filePath . '|' . $mtime . '|' . $size) . '"';

        header('Content-Type: ' . $mimeMap[$ext]);
        header('ETag: ' . $etag);

        if (str_starts_with($uri, '/build/assets/')) {
            header('Cache-Control: public, max-age=31536000, immutable');
        } else {
            header('Cache-Control: public, max-age=3600');
        }

        if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH']) === $etag) {
            http_response_code(304);
            exit;
        }

        header('Content-Length: ' . $size);
        readfile($filePath);
        return true;
    }

    return false;
}

require_once $publicPath . '/index.php';
