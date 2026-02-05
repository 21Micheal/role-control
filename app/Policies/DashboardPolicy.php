<?php

class DashboardPolicy
{
    public static function viewAdminDashboard(array $user): bool
    {
        return in_array('admin', $user['roles'] ?? []);
    }

    public static function viewOfficerDashboard(array $user): bool
    {
        return in_array('officer', $user['roles'] ?? []);
    }

    public static function viewVendorDashboard(array $user): bool
    {
        return in_array('vendor', $user['roles'] ?? []);
    }
}
