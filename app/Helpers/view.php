<?php

if (!function_exists('view')) {
    function view(string $view, array $data = [])
    {
        extract($data);
        require __DIR__ . "/../../views/{$view}.php";
    }
}
