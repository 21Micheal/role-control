<?php
function greet(string $name): string
{
    return "Hello, $name!";
}

function sanitizeInput(string $input): string
{
    return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
}

function validateRequired(array $fields, array $data): array
{
    $errors = [];

    foreach ($fields as $field) {
        if (empty($data[$field])) {
            $errors[$field] = ucfirst($field) . " is required";
        }
    }

    return $errors;
}

function requireAuth(): void
{
    if (!isset($_SESSION['user'])) {
        redirect('/login.php');
    }
}

function requireRole(string $role): void
{
    requireAuth();

    if ($_SESSION['user']['role'] !== $role) {
        die("Access denied");
    }
}


function redirect(string $path): void
{
    header("Location: $path");
    exit;
}

// function view(string $template, array $data = []): void
// {
//     extract($data);
//     require __DIR__ . "/../views/$template.php";
// }

function abort(int $code, string $message = ''): void
{
    http_response_code($code);
    if ($message) {
        echo htmlspecialchars($message);
    }
    exit;
}



function dd($data): void
{
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    die();
}
