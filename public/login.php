<?php

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';

$controller = new AuthController();
$controller->login();
