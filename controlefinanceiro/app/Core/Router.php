<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    /** @var array<string, array<string, callable>> */
    private array $routes = [];

    public function get(string $uri, callable $action): void
    {
        $this->addRoute('GET', $uri, $action);
    }

    public function post(string $uri, callable $action): void
    {
        $this->addRoute('POST', $uri, $action);
    }

    public function addRoute(string $method, string $uri, callable $action): void
    {
        $uri = '/' . trim($uri, '/');
        $this->routes[$method][$uri] = $action;
    }

    public function dispatch(string $method, string $uri): void
    {
        $uri = '/' . trim($uri, '/');
        $method = strtoupper($method);

        $action = $this->routes[$method][$uri] ?? null;
        if (!$action) {
            http_response_code(404);
            echo View::render('errors/404');
            return;
        }

        $response = call_user_func($action);
        if ($response !== null) {
            echo $response;
        }
    }
}
