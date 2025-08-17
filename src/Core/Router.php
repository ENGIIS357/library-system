<?php
namespace LibrarySystem\Core;

final class Router {
    private array $routes = ['GET'=>[], 'POST'=>[]];

    public function get(string $path, array $handler): void { $this->routes['GET'][$path] = $handler; }
    public function post(string $path, array $handler): void { $this->routes['POST'][$path] = $handler; }

    public function dispatch(string $method, string $uri): void {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        if (!empty($this->routes[$method][$path])) {
            [$class, $func] = $this->routes[$method][$path];
            (new $class())->$func();
            return;
        }
        http_response_code(404);
        echo "404 Not Found";
    }
}
