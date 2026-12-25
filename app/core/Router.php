<?php
class Router
{
    private array $routes = [];

    public function get(string $path, array $action): void
    {
        $this->routes['GET'][$this->normalizePath($path)] = $action;
    }

    public function post(string $path, array $action): void
    {
        $this->routes['POST'][$this->normalizePath($path)] = $action;
    }

    // Supports parameters such as /san-pham/{id}
    public function dispatch(string $method, string $path): void
    {
        if ($method === 'HEAD') $method = 'GET';
        $normalized = $this->normalizePath($path);

        // Fixed routes win over {param} routes, regardless of declaration order
        if (isset($this->routes[$method][$normalized])) {
            $this->invoke($this->routes[$method][$normalized]);
            return;
        }
        foreach ($this->routes[$method] ?? [] as $route => $action) {
            if (!str_contains($route, '{')) continue;
            if (preg_match($this->compilePattern($route), $normalized, $matches)) {
                $this->invoke($action, array_slice($matches, 1));
                return;
            }
        }

        http_response_code(404);
        if (is_ajax()) {
            (new Controller())->json(['ok' => false, 'message' => 'Không tìm thấy đường dẫn yêu cầu.'], 404);
        }
        (new Controller())->view('404', ['title' => 'Không tìm thấy trang']);
    }

    private function normalizePath(string $path): string
    {
        $trimmed = trim($path, '/');
        return $trimmed === '' ? '/' : '/' . $trimmed;
    }

    private function compilePattern(string $route): string
    {
        $parts = preg_split('/(\{\w+\})/', $route, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$route];
        $regex = '';
        foreach ($parts as $part) {
            $regex .= preg_match('/^\{\w+\}$/', $part)
                ? '([^/]+)'
                : preg_quote($part, '#');
        }
        return '#^' . $regex . '$#u';
    }

    private function invoke(array $action, array $params = []): void
    {
        [$class, $function] = $action;
        if (!class_exists($class) || !method_exists($class, $function)) {
            throw new RuntimeException("Không tìm thấy handler {$class}::{$function}");
        }
        (new $class())->$function(...$params);
    }
}
