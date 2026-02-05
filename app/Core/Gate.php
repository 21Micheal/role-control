<?php

class Gate
{
    public static function allows(string $ability, array $resource): bool
    {
        return Policy::check($ability, $resource);
    }

    public static function denies(string $ability, array $resource): bool
    {
        return !self::allows($ability, $resource);
    }

    public static function authorize(string $ability, array $resource): void
    {
        if (self::denies($ability, $resource)) {
            http_response_code(403);
            view('errors/403');
            exit;
        }
    }
}
