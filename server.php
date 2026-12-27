<?php

/**
 * Router of the local "php artisan serve" server. Besides sending requests to
 * Laravel, it lets the browser cache static files: PHP's own server never does,
 * so every page would download all CSS and JavaScript again.
 */
$publicPath = getcwd();
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');
$file = $uri === '/' ? false : realpath($publicPath.$uri);

if ($file !== false && file_exists($publicPath.$uri)) {
    $types = [
        'css' => 'text/css; charset=UTF-8', 'js' => 'text/javascript; charset=UTF-8',
        'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif',
        'svg' => 'image/svg+xml', 'webp' => 'image/webp', 'ico' => 'image/x-icon',
        'woff' => 'font/woff', 'woff2' => 'font/woff2', 'ttf' => 'font/ttf',
    ];
    $type = $types[strtolower(pathinfo($file, PATHINFO_EXTENSION))] ?? null;

    if ($type === null || ! is_file($file) || ! str_starts_with($file, realpath($publicPath).DIRECTORY_SEPARATOR)) {
        return false;
    }

    $etag = '"'.filemtime($file).'-'.filesize($file).'"';
    header('Content-Type: '.$type);
    header('ETag: '.$etag);
    header('Cache-Control: '.(isset($_GET['v']) ? 'public, max-age=31536000, immutable' : 'no-cache'));

    if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
        http_response_code(304);

        return true;
    }

    header('Content-Length: '.filesize($file));
    readfile($file);

    return true;
}

file_put_contents('php://stdout', sprintf(
    "[%s] %s:%s [%s] URI: %s\n",
    date('D M j H:i:s Y'),
    $_SERVER['REMOTE_ADDR'],
    $_SERVER['REMOTE_PORT'],
    $_SERVER['REQUEST_METHOD'],
    $uri
));

require_once $publicPath.'/index.php';
