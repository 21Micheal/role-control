<?php

class Permission
{
    public static function userHas(string $permission): bool
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        // Cached permissions (recommended)
        if (isset($user['permissions'])) {
            return in_array($permission, $user['permissions'], true);
        }

        // Fallback to DB lookup
        return self::checkDatabase($user['id'], $permission);
    }

    protected static function checkDatabase(int $userId, string $permission): bool
    {
        $pdo = DB::pdo();

        $stmt = $pdo->prepare("
            SELECT 1
            FROM permissions p
            JOIN role_permission rp ON rp.permission_id = p.id
            JOIN user_role ur ON ur.role_id = rp.role_id
            WHERE ur.user_id = ? AND p.name = ?
            LIMIT 1
        ");

        $stmt->execute([$userId, $permission]);

        return (bool) $stmt->fetchColumn();
    }
}

