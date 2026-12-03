<?php
declare(strict_types=1);

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['SERVER_PORT'] ?? null) === 443)
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $isHttps]);
session_start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $path = __DIR__ . '/app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        if (is_file($path)) {
            require $path;
        }
    }
});

$vendor = __DIR__ . '/vendor/autoload.php';
if (is_file($vendor)) {
    require $vendor;
}

$config = require __DIR__ . '/config/app.php';
$repository = new App\Models\RfqRepository($config['storage_path']);
$mailer = new App\Services\RfqMailer($config['mail']);
$controller = new App\Controllers\PageController($repository, $mailer);

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$scriptDirectory = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($scriptDirectory !== '' && $scriptDirectory !== '/' && str_starts_with($path, $scriptDirectory)) {
    $path = substr($path, strlen($scriptDirectory)) ?: '/';
}
$path = '/' . ltrim($path, '/');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $path === '/rfq') {
    $controller->submitRfq();
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $path === '/index.php') {
    header('Location: /', true, 301);
    exit;
}

$pages = [
    '/' => 'home',
    '/fashion-wear.php' => 'fashion-wear',
    '/sports-wear.php' => 'sports-wear',
    '/activewear-gymwear.php' => 'activewear-gymwear',
    '/fightwear-mma.php' => 'fightwear-mma',
    '/street-wear.php' => 'street-wear',
    '/work-wear.php' => 'work-wear',
    '/manufacturing-guide.php' => 'manufacturing-guide',
    '/de-hersteller.php' => 'de-hersteller',
    '/privacy-policy.php' => 'privacy-policy',
    '/terms-of-service.php' => 'terms-of-service',
];

if (isset($pages[$path])) {
    $controller->show($pages[$path]);
    exit;
}

http_response_code(404);
header('X-Robots-Tag: noindex, follow');
echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,follow"><title>Page Not Found | Hassh Wears</title><link rel="stylesheet" href="/index.css"></head><body><main class="section"><div class="container" style="text-align:center;padding:80px 20px;"><h1>404 &mdash; Page Not Found</h1><p style="margin:16px 0 24px;">The page you requested could not be found.</p><a href="/" class="btn btn-primary">Return to Hassh Wears Home</a></div></main></body></html>';
