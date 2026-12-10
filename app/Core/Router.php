<?php
declare(strict_types=1);

namespace App\Core;

class Router
{
    /** @var array<int, array{string,string,array}> */
    private array $routes = [];

    public function add(string $method, string $pattern, array $handler): void
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';
        $this->routes[] = [$method, $regex, $handler];
    }

    public function dispatch(string $method, string $path): void
    {
        foreach ($this->routes as [$m, $regex, $handler]) {
            if ($m === $method && preg_match($regex, $path, $matches)) {
                $params = array_values(array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY));
                [$class, $action] = $handler;
                (new $class())->$action(...$params);
                return;
            }
        }
        http_response_code(404);
        (new Controller())->render('errors/404', ['title' => 'Page not found']);
    }
}
