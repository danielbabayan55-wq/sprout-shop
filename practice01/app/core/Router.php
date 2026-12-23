<?php

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler, bool $adminOnly = false): void
    {
        $this->routes['GET'][$path] = ['handler' => $handler, 'admin' => $adminOnly];
    }

    public function post(string $path, array $handler, bool $adminOnly = false): void
    {
        $this->routes['POST'][$path] = ['handler' => $handler, 'admin' => $adminOnly];
    }
    public function run()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = '/' . trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

        if ($method === 'POST') {
            Csrf::check();
        }

        $route = $this->routes[$method][$path] ?? null;

        if ($route === null) {
            http_response_code(404);
            echo '404 - Page not found';
            return;
        }
        if ($route['admin'] && (($_SESSION['user']['role'] ?? '') !== 'admin')) {

            header('Location: /login');
            exit;
        }

        [$controllerName, $controllerMethod] = $route['handler'];

        require_once __DIR__ . '/../controllers/' . $controllerName . '.php';

        $controller = new $controllerName();
        $controller->$controllerMethod();

    }
}