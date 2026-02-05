<?php

class Permission
{
    public static function userHas(string $permission): bool
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        return in_array($permission, $user['permissions'] ?? [], true);
    }
}



