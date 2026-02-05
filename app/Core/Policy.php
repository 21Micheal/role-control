<?php

class Policy
{
    public static function check(string $ability, array $resource): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        // GLOBAL policy (dashboards, system actions)
        if (count($resource) === 1 && isset($resource['_model'])) {
            $policy = $resource['_model'] . 'Policy';
            require_once __DIR__ . "/../Policies/{$policy}.php";

            return $policy::$ability($user);
        }

        // MODEL policy
        $policy = self::discoverPolicy($resource);

        return $policy::$ability($user, $resource);
    }

    protected static function discoverPolicy(array $resource): string
    {
        if (!isset($resource['id']) || !isset($resource['_model'])) {
            throw new InvalidArgumentException('Resource must have id and _model keys');
        }

        $policy = $resource['_model'] . 'Policy';
        require_once __DIR__ . "/../Policies/{$policy}.php";

        return $policy;
    }
}
