public static function permissions(int $userId): array
{
    $stmt = DB::pdo()->prepare("
        SELECT p.name
        FROM permissions p
        JOIN role_permission rp ON rp.permission_id = p.id
        JOIN user_role ur ON ur.role_id = rp.role_id
        WHERE ur.user_id = ?
    ");

    $stmt->execute([$userId]);

    return array_column($stmt->fetchAll(), 'name');
}
