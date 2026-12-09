<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, callable|array $handler, array $middlewares = []): void
    {
        $this->routes['GET'][$path] = ['handler' => $handler, 'middlewares' => $middlewares];
    }

    public function post(string $path, callable|array $handler, array $middlewares = []): void
    {
        $this->routes['POST'][$path] = ['handler' => $handler, 'middlewares' => $middlewares];
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $path = $request->path();

        $route = $this->routes[$method][$path] ?? null;
        if (!$route) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/errors/404.php';
            return;
        }

        foreach ($route['middlewares'] as $middleware) {
            $middleware->handle($request);
        }

        $handler = $route['handler'];
        if (is_array($handler)) {
            [$class, $action] = $handler;
            $controller = new $class();
            $controller->$action($request);
        } else {
            $handler($request);
        }
    }
}
