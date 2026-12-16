<?php
class Router {
    private array $routes=[];
    public function add(string $method,string $path, callable $handler): void { $this->routes[strtoupper($method)][$path]=$handler; }
    public function dispatch(string $method,string $path): void {
        $handler=$this->routes[strtoupper($method)][$path] ?? null;
        if (!$handler) { http_response_code(404); echo '404 - Page not found';return; }
        $handler();
    }
}
