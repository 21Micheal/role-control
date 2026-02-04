<?php

class Router
{
    protected static array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public static function get(string $uri, $action): RouteDefinition
    {
        return self::addRoute('GET', $uri, $action);
    }

    public static function post(string $uri, $action): RouteDefinition
    {
        return self::addRoute('POST', $uri, $action);
    }

    protected static function addRoute(string $method, string $uri, $action): RouteDefinition
    {
        self::$routes[$method][$uri] = [
            'uri' => $uri,
            'pattern' => self::compileRoute($uri),
            'action' => self::normalizeAction($action),
            'middleware' => [],
        ];

        return new RouteDefinition(self::$routes[$method][$uri]);
    }

    protected static function compileRoute(string $uri): string
    {
        $pattern = preg_replace('#\{[^/]+\}#', '([^/]+)', $uri);
        return '#^' . $pattern . '$#';
    }
    
    protected static function extractParams(string $uri, string $pattern): array
    {
        preg_match($pattern, $uri, $matches);
        array_shift($matches);
        return $matches;
    }

    protected static function normalizeAction(array|string $action): array
    {
        if (is_array($action)) {
            if (count($action) !== 2) {
                throw new InvalidArgumentException('Route action arrays must have exactly two values: [ControllerClass, method]');
            }

            return array_values($action);
        }

        if (!is_string($action) || !str_contains($action, '@')) {
            throw new InvalidArgumentException('Route action strings must be in the format "Controller@method"');
        }

        [$controller, $method] = explode('@', $action, 2);

        return [$controller, $method];
    }

    public static function appendMiddleware(string $httpMethod, string $uri, array $middlewares): void
    {
        if (!isset(self::$routes[$httpMethod][$uri])) {
            throw new LogicException("No route registered for {$httpMethod} {$uri}");
        }

        self::$routes[$httpMethod][$uri]['middleware'] = array_values(
            array_unique(
                array_merge(
                    self::$routes[$httpMethod][$uri]['middleware'],
                    $middlewares
                )
            )
        );
    }

    public static function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        foreach (self::$routes[$method] as $route) {

            if (!preg_match($route['pattern'], $uri)) {
                continue;
            }

            // Run middleware
            foreach ($route['middleware'] as $middleware) {
                $normalized = self::normalizeMiddlewareEntry($middleware);

                MiddlewareRegistry::resolve($normalized['name'])
                    ->handle($normalized['params']);
            }


            $params = self::extractParams($uri, $route['pattern']);
            self::runAction($route['action'], $params);
            return;
        }

        http_response_code(404);
        echo '404 Not Found';
    }

    protected static function runAction($action, array $params = []): void
    {
        if (is_array($action)) {
            [$controller, $method] = $action;

            require_once __DIR__ . "/../Controllers/{$controller}.php";
            $instance = new $controller();

            call_user_func_array([$instance, $method], $params);
            return;
        }

        if (is_callable($action)) {
            call_user_func_array($action, $params);
        }
    }

    protected static function normalizeMiddlewareEntry(array|string $middleware): array
    {
        if (is_array($middleware) && isset($middleware['name'], $middleware['params'])) {
            return $middleware;
        }

        if (!is_string($middleware)) {
            throw new InvalidArgumentException('Middleware must be a string name or an array with name/params.');
        }

        if (str_contains($middleware, ':')) {
            [$name, $params] = explode(':', $middleware, 2);
            $params = explode(',', $params);

            return [
                'name' => $name,
                'params' => $params,
            ];
        }

        return [
            'name' => $middleware,
            'params' => [],
        ];
    }
}

class RouteDefinition
{
    protected array $route;

    public function __construct(array &$route)
    {
        $this->route = &$route;
    }

    public function middleware(string $middleware)
    {
        if (str_contains($middleware, ':')) {
            [$name, $params] = explode(':', $middleware, 2);
            $params = explode(',', $params);

            $this->route['middleware'][] = [
                'name' => $name,
                'params' => $params,
            ];
        } else {
            $this->route['middleware'][] = [
                'name' => $middleware,
                'params' => [],
            ];
        }

        return $this;
    }

    public function middlewareGroup(string $group)
    {
        $middlewares = MiddlewareRegistry::getGroup($group);

        foreach ($middlewares as $middleware) {
            $this->middleware($middleware);
        }

        return $this;
    }
}


class Route
{
    public static function get(string $uri, array|string $action): RouteDefinition
    {
        return Router::get($uri, $action);
    }

    public static function post(string $uri, array|string $action): RouteDefinition
    {
        return Router::post($uri, $action);
    }
}
