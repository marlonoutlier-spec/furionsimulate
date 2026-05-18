<?php
declare(strict_types=1);
$configPath = __DIR__ . '/config.php';
if (!file_exists($configPath)) {
    if (!str_contains($_SERVER['REQUEST_URI'] ?? '', '/install')) {
        header('Location: /install');
        exit;
    }
}
$config = file_exists($configPath) ? require $configPath : require __DIR__ . '/config.sample.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/helpers.php';
secure_session_start();
$db = db($config);
