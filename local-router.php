<?php
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
if (preg_match('~(?:^|/)(?:core|install|\.[^/]*)(?:/|$)~i', $path) || str_contains($path, '..') || str_contains($path, "\0")) {
    http_response_code(404); exit;
}
if ($path === '/assets/templates/basic/css/color.php') {
    require __DIR__ . '/Files/assets/templates/basic/css/color.php';
    return;
}
$file = __DIR__ . '/Files' . $path;
if (str_starts_with($path, '/assets/') && is_file($file) && !preg_match('/\.(?:php\d*|phtml|phar|sql|env)$/i', $file)) {
    return false;
}
// The application resolves media paths relative to its public directory.
chdir(__DIR__ . '/Files');
require __DIR__ . '/Files/index.php';
