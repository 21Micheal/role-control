<?php

class Middleware
{
    protected static array $map = [
        'auth'  => AuthMiddleware::class,
        'guest' => GuestMiddleware::class,
        'csrf'  => CsrfMiddleware::class,
        'role'  => RoleMiddleware::class,
        
    ];

    public static function resolve(string $name): MiddlewareInterface
    {
        if (!isset(self::$map[$name])) {
            throw new Exception("Middleware [$name] not found");
        }

        return new self::$map[$name];
    }
    public static function run(array $middleware): void
    {
        foreach ($middleware as $name) {
            $middlewareInstance = self::resolve($name);
            $middlewareInstance->handle();
        }
    }
}
