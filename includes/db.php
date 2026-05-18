<?php
declare(strict_types=1);
$cfgFile = dirname(__DIR__) . '/config.php';
if (!file_exists($cfgFile)) {
    define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
    define('DB_NAME', getenv('DB_NAME') ?: 'organictrack');
    define('DB_USER', getenv('DB_USER') ?: 'root');
    define('DB_PASS', getenv('DB_PASS') ?: '');
    define('APP_URL', getenv('APP_URL') ?: 'http://localhost');
    define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.hostinger.com');
    define('SMTP_PORT', (int)(getenv('SMTP_PORT') ?: 587));
    define('SMTP_USER', getenv('SMTP_USER') ?: '');
    define('SMTP_PASS', getenv('SMTP_PASS') ?: '');
    define('SMTP_FROM', getenv('SMTP_FROM') ?: 'noreply@localhost');
    define('SMTP_FROM_NAME', 'OrgânicTrack AI');
} else {
    require $cfgFile;
}
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_TIMEOUT => 30,
]);
