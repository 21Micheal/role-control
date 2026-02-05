<?php

function login(PDO $pdo, string $email, string $password): ?array
{
    $stmt = $pdo->prepare(
        "SELECT id, email, role, password FROM users WHERE email = ?"
    );
    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if (!$user) {
        return null;
    }

    if (!password_verify($password, $user['password'])) {
        return null;
    }

    return $user;
}

