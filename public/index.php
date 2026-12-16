<?php

declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\ApplicationController;
use App\Controllers\AuthController;
use App\Core\Auth;
use App\Core\Router;

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (PHP_SAPI === 'cli-server' && $path === '/css/bootstrap.min.css'
    && is_file(__DIR__ . $path)) {
    return false;
}

require_once __DIR__ . '/../vendor/autoload.php';

session_start([
    'use_strict_mode' => 1,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
header('Content-Type: text/html; charset=UTF-8');

$router = new Router();
$guest = static fn() => Auth::guestOnly();
$signedIn = static fn() => Auth::requireLogin();
$adminOnly = static fn() => Auth::requireRole(true);

$router->get('/', static function (): void {
    $user = Auth::user();
    $flash = $_SESSION['flash']['/'] ?? [];
    unset($_SESSION['flash']['/']);

    require __DIR__ . '/../App/Views/home.php';
});

$router->get('/register', [AuthController::class, 'showRegisterForm'], [$guest]);
$router->post('/register', [AuthController::class, 'register'], [$guest]);
$router->get('/login', [AuthController::class, 'showLoginForm'], [$guest]);
$router->post('/login', [AuthController::class, 'login'], [$guest]);
$router->post('/logout', [AuthController::class, 'logout'], [$signedIn]);

$router->get('/applications', [ApplicationController::class, 'index'], [$signedIn]);
$router->get('/applications/create', [ApplicationController::class, 'createForm'], [$signedIn]);
$router->post('/applications/create', [ApplicationController::class, 'store'], [$signedIn]);
$router->post('/applications/review', [ApplicationController::class, 'storeReview'], [$signedIn]);

$router->get('/admin', [AdminController::class, 'index'], [$adminOnly]);
$router->post('/admin/applications/status', [AdminController::class, 'changeStatus'], [$adminOnly]);

try {
    $router->dispatch();
} catch (RuntimeException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    echo 'Не удалось обработать запрос. Подробности в терминале.';
}
