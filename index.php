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
$rfqRepository = new App\Models\RfqRepository($config['storage_path']);
$contentRepository = new App\Models\SiteContentRepository(
    $config['data_path'],
    $config['storage_path'],
    __DIR__ . '/config/default_content.php',
    $config['images_dir']
);
$mailer = new App\Services\RfqMailer($config['mail']);
$controller = new App\Controllers\PageController($rfqRepository, $mailer, $contentRepository);

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$scriptDirectory = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($scriptDirectory !== '' && $scriptDirectory !== '/' && str_starts_with($path, $scriptDirectory)) {
    $path = substr($path, strlen($scriptDirectory)) ?: '/';
}
$path = '/' . ltrim($path, '/');
$path = rtrim($path, '/') ?: '/';

if ($path === '/admin' || str_starts_with($path, '/admin/')) {
    $adminController = new App\Controllers\AdminController($rfqRepository, $contentRepository, $config);
    $adminController->handle($path);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $path === '/rfq') {
    $controller->submitRfq();
    exit;
}

$pages = [
    '/' => 'home',
    '/index.php' => 'home',
    '/fashion-wear.php' => 'fashion-wear',
    '/sports-wear.php' => 'sports-wear',
    '/street-wear.php' => 'street-wear',
    '/work-wear.php' => 'work-wear',
    '/category.php' => 'category',
    '/privacy-policy.php' => 'privacy-policy',
    '/terms-of-service.php' => 'terms-of-service',
];

if (isset($pages[$path])) {
    $controller->show($pages[$path]);
    exit;
}

if (str_ends_with($path, '.php')) {
    $slug = substr($path, 1, -4);
    if ($contentRepository->findCategory($slug) !== null) {
        $_GET['slug'] = $slug;
        $controller->show('category');
        exit;
    }
}

http_response_code(404);
echo 'Page not found.';
