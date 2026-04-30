<?php
declare(strict_types=1);

namespace Foncier\Core;

/**
 * Routeur HTTP léger — FONCIER+
 * Supporte GET, POST, PUT, PATCH, DELETE
 * Supporte les paramètres de chemin : /ccfm/{id}/archiver
 */
class Router
{
    /** @var array<string, array<string, array{handler: callable, middleware: string[]}>> */
    private array $routes = [];

    public function __construct(private Container $container) {}

    public function get(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->addRoute('GET', $path, $handler, $middleware);
    }

    public function post(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->addRoute('POST', $path, $handler, $middleware);
    }

    public function put(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->addRoute('PUT', $path, $handler, $middleware);
    }

    public function patch(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->addRoute('PATCH', $path, $handler, $middleware);
    }

    public function delete(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->addRoute('DELETE', $path, $handler, $middleware);
    }

    private function addRoute(string $method, string $path, callable|array $handler, array $middleware): void
    {
        $this->routes[$method][$path] = [
            'handler'    => $handler,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $uri = '/' . ltrim(strtok($uri, '?') ?: '/', '/');

        foreach ($this->routes[$method] ?? [] as $pattern => $route) {
            $params = $this->matchRoute($pattern, $uri);
            if ($params !== null) {
                $this->runMiddleware($route['middleware'], function () use ($route, $params) {
                    $this->callHandler($route['handler'], $params);
                });
                return;
            }
        }

        // 404
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Route non trouvée', 'path' => $uri]);
    }

    /**
     * Tente de matcher un pattern de route avec l'URI.
     * Retourne les paramètres capturés ou null si pas de match.
     */
    private function matchRoute(string $pattern, string $uri): ?array
    {
        // Convertir {param} en groupe de capture regex
        $regex = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';

        if (preg_match($regex, $uri, $matches)) {
            return array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
        }
        return null;
    }

    private function callHandler(callable|array $handler, array $params): void
    {
        if (is_array($handler)) {
            [$controllerClass, $method] = $handler;
            $controller = $this->container->make($controllerClass);
            $controller->$method($params);
        } else {
            $handler($params);
        }
    }

    private function runMiddleware(array $middlewareList, callable $next): void
    {
        $chain = $next;
        foreach (array_reverse($middlewareList) as $middlewareClass) {
            $middleware = $this->container->make($middlewareClass);
            $inner = $chain;
            $chain = fn () => $middleware->handle($inner);
        }
        $chain();
    }
}
