<?php

class CanMiddleware
{
    public static function handle(array $params): void
    {
        [$ability, $type] = $params;

        if (!Auth::check()) {
            redirect('/login');
            exit;
        }

        // Resolve resource from route parameters
        $resource = self::resolveResource($type);

        Gate::authorize($ability, $resource);
    }

    protected static function resolveResource(string $type): array
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
        $uri = trim($uri ?? '', '/');
        $segments = $uri === '' ? [] : explode('/', $uri);
        $resourceId = null;

        foreach ($segments as $segment) {
            if (ctype_digit($segment)) {
                $resourceId = (int) $segment;
                break;
            }
        }

        if ($resourceId === null) {
            throw new Exception("Cannot resolve resource ID for policy");
        }

        $repository = $type . 'Repository';

        if (!class_exists($repository)) {
            throw new Exception("Repository [$repository] not found");
        }

        $resource = $repository::find($resourceId);

        if (!$resource) {
            abort(404);
        }

        return $resource;
    }
}
