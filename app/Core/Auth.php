<?php

class Auth
{
    public static function attempt(string $email, string $password): bool
    {
        $db = DB::connect();

        $stmt = $db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);

        $user = $stmt->fetch();

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        // Login successful
        Session::forget('_flash'); // optional safety
        Session::forget('errors');

        $_SESSION['user_id'] = $user['id'];

        // Store user data in session for role checks
        $user['roles'] = [$user['role']];
        $_SESSION['user'] = $user;

        return true;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        static $user = null;

        if ($user) {
            return $user;
        }

        // 1. Prefer session data if available (it already has 'roles')
        if (isset($_SESSION['user'])) {
            $user = $_SESSION['user'];
            return $user;
        }

        // 2. Fallback to DB fetch and hydrate roles
        $db = DB::connect();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => self::id()]);

        $fetched = $stmt->fetch();

        if ($fetched) {
            $fetched['roles'] = [$fetched['role']];
            $user = $fetched;
        }

        return $user ?: null;
    }

    public static function logout(): void
    {
        unset($_SESSION['user_id']);
        unset($_SESSION['user']);
        session_regenerate_id(true);
    }
}
