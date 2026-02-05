<?php

class Policy
{
    public static function check(string $ability, array $resource): bool
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        $policyClass = self::resolvePolicy($resource);

        if (!method_exists($policyClass, $ability)) {
            throw new Exception(
                "Policy [$policyClass] does not define [$ability]"
            );
        }

        return $policyClass::$ability($user, $resource);
    }

    protected static function resolvePolicy(array $resource): string
    {
        if (!isset($resource['_type'])) {
            throw new Exception(
                'Cannot resolve policy: resource type missing'
            );
        }

        $policyClass = $resource['_type'] . 'Policy';
        $path = __DIR__ . "/../Policies/{$policyClass}.php";

        if (!file_exists($path)) {
            throw new Exception(
                "Policy file not found for {$resource['_type']}"
            );
        }

        require_once $path;

        return $policyClass;
    }
}
