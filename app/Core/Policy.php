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
            throw new Exception("Policy method [$ability] not defined.");
        }

        return $policyClass::$ability($user, $resource);
    }

    protected static function resolvePolicy(array $resource): string
    {
        if (!isset($resource['_policy'])) {
            throw new Exception('Resource policy not defined.');
        }

        return $resource['_policy'];
    }
}
