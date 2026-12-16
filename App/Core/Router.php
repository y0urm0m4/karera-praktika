<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];
    private readonly string $baseUrl;

    public function __construct(string $baseUrl = '')
    {
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    public function get(string $path, array|callable $handler, array $middlewares = []): void
    {
        $this->addRoute('GET', $path, $handler, $middlewares);
    }

    public function post(string $path, array|callable $handler, array $middlewares = []): void
    {
        $this->addRoute('POST', $path, $handler, $middlewares);
    }

    private function addRoute(string $method, string $path, array|callable $handler, array $middlewares): void
    {
        $this->routes[$path][$method] = [
            'handler' => $handler,
            'middlewares' => $middlewares,
        ];
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $path = $this->getCurrentPath();
        $available = $path === null ? [] : ($this->routes[$path] ?? []);

        if ($available === []) {
            http_response_code(404);
            require __DIR__ . '/../Views/404.php';
            return;
        }

        $lookupMethod = $method === 'HEAD' ? 'GET' : $method;
        if (!isset($available[$lookupMethod])) {
            $allowed = array_keys($available);
            if (isset($available['GET'])) {
                $allowed = array_merge(['GET', 'HEAD'], array_diff($allowed, ['GET']));
            }
            http_response_code(405);
            header('Allow: ' . implode(', ', $allowed));
            return;
        }

        $route = $available[$lookupMethod];
        foreach ($route['middlewares'] as $middleware) {
            $middleware();
        }

        $this->callHandler($route['handler']);
    }

    private function getCurrentPath(): ?string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        if (!is_string($path)) {
            return null;
        }

        if ($this->baseUrl !== '') {
            if ($path !== $this->baseUrl && !str_starts_with($path, $this->baseUrl . '/')) {
                return null;
            }
            $path = substr($path, strlen($this->baseUrl));
        }

        return rtrim($path, '/') ?: '/';
    }

    private function callHandler(array|callable $handler): void
    {
        if (is_callable($handler)) {
            $handler();
            return;
        }

        [$controllerClass, $action] = $handler;
        $controller = new $controllerClass();
        $controller->$action();
    }
}
