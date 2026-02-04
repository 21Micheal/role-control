<?php

class PermissionMiddleware
{
    public static function handle(array $permissions): void
    {
        if (!Auth::check()) {
            redirect('/login');
            exit;
        }

        foreach ($permissions as $permission) {
            if (Permission::userHas($permission)) {
                return; // at least one permission allowed
            }
        }

        // Unauthorized
        http_response_code(403);
        view('errors/403');
        exit;
    }
}
