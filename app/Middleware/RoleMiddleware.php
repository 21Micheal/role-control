<?php

class RoleMiddleware implements MiddlewareInterface
{
    public function handle(array $roles = []): void
    {
        if (!Auth::check()) {
            redirect('/login');
        }

        $user = Auth::user();

        if (!$user || !in_array($user['role'], $roles, true)) {
            http_response_code(403);
            die('403 Forbidden: insufficient permissions');
        }
    }
}
