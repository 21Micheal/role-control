<?php
// app/Helpers/auth.php

if (!function_exists('require_auth')) {
    function require_auth()
    {
        if (!isset($_SESSION['user_id'])) {
            redirect('/login.php');
            exit;
        }
    }
}

if (!function_exists('require_role')) {
    function require_role(array $roles)
    {
        $userRole = $_SESSION['role'] ?? null;
        if (!in_array($userRole, $roles)) {
            abort(403, "Unauthorized");
        }
    }
}