<?php

namespace App\Core;

class Router {
    private $routes = [];

    public function add($method, $route, $controllerAction) {
        // Convert dynamic parameters like {id} to regex pattern
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[a-zA-Z0-9_]+)', $route);
        $pattern = '#^' . trim($pattern, '/') . '$#';
        
        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $pattern,
            'controllerAction' => $controllerAction
        ];
    }

    public function get($route, $controllerAction) {
        $this->add('GET', $route, $controllerAction);
    }

    public function post($route, $controllerAction) {
        $this->add('POST', $route, $controllerAction);
    }

    public function dispatch() {
        $requestUri = $_SERVER['REQUEST_URI'];
        // strip query string
        $requestUri = explode('?', $requestUri)[0];
        $requestUri = trim($requestUri, '/');
        
        $requestMethod = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod && preg_match($route['pattern'], $requestUri, $matches)) {
                // Extract named parameters
                $params = [];
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $params[$key] = $value;
                    }
                }

                list($controllerClass, $action) = explode('@', $route['controllerAction']);
                $controllerClass = "App\\Controllers\\" . $controllerClass;

                if (class_exists($controllerClass)) {
                    $controller = new $controllerClass();
                    if (method_exists($controller, $action)) {
                        call_user_func_array([$controller, $action], $params);
                        return;
                    }
                }
                
                $this->sendNotFound();
                return;
            }
        }

        $this->sendNotFound();
    }

    private function sendNotFound() {
        http_response_code(404);
        // We will render a nice styled 404 page later or just redirect
        echo "<div style='text-align: center; margin-top: 100px; font-family: sans-serif;'>";
        echo "<h1 style='font-size: 48px; color: #dc3545;'>404</h1>";
        echo "<h3>Halaman Tidak Ditemukan</h3>";
        echo "<p><a href='/'>Kembali ke Dashboard</a></p>";
        echo "</div>";
        exit;
    }
}
