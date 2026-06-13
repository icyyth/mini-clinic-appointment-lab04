<?php
namespace App\Core;

class Router {
    private array $routes = [];

    public function get($path, $handler) { $this->routes['GET'][$path] = $handler; }
    public function post($path, $handler) { $this->routes['POST'][$path] = $handler; }

    public function dispatch($method, $uri) {
        if (!isset($this->routes['GET'][$uri]) && !isset($this->routes['POST'][$uri])) {
            http_response_code(404);
            return view('errors/404');
        }
        if (!isset($this->routes[$method][$uri])) {
            http_response_code(405);
            return view('errors/405');
        }
        [$controller, $action] = $this->routes[$method][$uri];
        (new $controller)->$action();
    }
}