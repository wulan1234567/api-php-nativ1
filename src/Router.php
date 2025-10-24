<?php

namespace Src;

class Router {

    private array $routes = [];

    public function add(string $method, string $path, callable $handler) {
        $this->routes[] = compact('method', 'path', 'handler');
    }

    public function run() {
        // Mendapatkan URI dan Metode Permintaan
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];

        // Mencocokkan Route
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['path'] === $uri) {
                // Memanggil handler jika route cocok
                call_user_func($route['handler']);
                return;
            }
        }

        // Jika tidak ada route yang cocok, kirim respons 404
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => "Route not found"]);
    }
}