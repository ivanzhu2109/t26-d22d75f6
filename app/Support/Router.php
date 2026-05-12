<?php
declare(strict_types=1);

namespace App\Support;

final class Router
{
    /**
     * @var array<int, array{method:string,path:string,handler:callable}>
     */
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->routes[] = ['method' => 'GET', 'path' => $path, 'handler' => $handler];
    }

    public function post(string $path, callable $handler): void
    {
        $this->routes[] = ['method' => 'POST', 'path' => $path, 'handler' => $handler];
    }

    public function dispatch(Request $request): Response
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $request->method()) {
                continue;
            }

            if ($route['path'] !== $request->path()) {
                continue;
            }

            $result = ($route['handler'])($request);
            if ($result instanceof Response) {
                return $result;
            }

            if (is_string($result)) {
                return Response::html($result);
            }

            return Response::html('');
        }

        return Response::html('<h1>Not Found</h1>', 404);
    }
}

