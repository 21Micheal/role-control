<?php

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../app/Core/Router.php';

/**
 * Load routes
 */
require_once __DIR__ . '/../routes/web.php';

/**
 * Dispatch request
 */
Router::dispatch();

Session::clearFlash();

