<?php

class MiddlewareRegistry
{
    protected static array $map = [
        'auth'  => AuthMiddleware::class,
        'guest' => GuestMiddleware::class,
        'csrf'  => CsrfMiddleware::class,
        'role'  => RoleMiddleware::class,
        'permission' => PermissionMiddleware::class,
        'can'   => CanMiddleware::class,
    ];

    protected static array $groups = [
        'web' => ['csrf'],
        'auth' => ['auth', 'csrf'],
        'guest' => ['guest', 'csrf'],

    ];

    public static function resolve(string $name): MiddlewareInterface
    {
        if (!isset(self::$map[$name])) {
            throw new Exception("Middleware [$name] not registered");
        }

        return new self::$map[$name];
    }

    public static function getGroup(string $group): array
    {
        if (!isset(self::$groups[$group])) {
            throw new Exception("Middleware group [$group] not defined");
        }

        return self::$groups[$group];
    }
}
