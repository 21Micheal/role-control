<?php

class TenderPolicy extends BasePolicy
{
    public static function approve(array $user, array $tender): bool
    {
        // Must have permission
        if (!Permission::userHas('approve_tender')) {
            return false;
        }

        // Cannot approve own tender
        if ($tender['created_by'] === $user['id']) {
            return false;
        }

        return true;
    }

    public static function view(array $user, array $tender): bool
    {
        return self::allow();
    }

    public static function delete(array $user, array $tender): bool
    {
        return Permission::userHas('delete_tender');
    }
}
