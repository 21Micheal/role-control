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
 * Core Classes
 */
require_once __DIR__ . '/config/database.php'; // This file creates $pdo or $connection
require_once __DIR__ . '/app/Core/DB.php';
require_once __DIR__ . '/app/Core/Middleware.php';
require_once __DIR__ . '/app/Core/Request.php';
require_once __DIR__ . '/app/Core/Validator.php';
require_once __DIR__ . '/app/Core/Auth.php';


/**
 * Initialize DB
 * IMPORTANT: Ensure config/database.php defines $pdo. 
 * If it defines $connection, change this to $connection.
 */
DB::init($pdo);