<?php
// 1. Load the Session Class and Start it
require_once __DIR__ . '/app/Core/Session.php';
Session::start();

// 2. Load Helpers IMMEDIATELY so functions like session() are available globally
foreach (glob(__DIR__ . '/app/Helpers/*.php') as $file) {
    require_once $file;
}

// 3. Load Vendor/Composer
require_once __DIR__ . '/vendor/autoload.php';

/**
 * Simple autoloader for app classes
 */
spl_autoload_register(function (string $class): void {
    $baseDir = __DIR__ . '/app/';
    $paths = [
        'Core',
        'Controllers',
        'Models',
        'Policies',
        'Repositories',
        'Services',
        'Middleware',
    ];

    foreach ($paths as $path) {
        $file = $baseDir . $path . '/' . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

/**
 * Core Classes
 */
require_once __DIR__ . '/config/database.php'; // This file creates $pdo or $connection


/**
 * Initialize DB
 * IMPORTANT: Ensure config/database.php defines $pdo. 
 * If it defines $connection, change this to $connection.
 */
DB::init($pdo);