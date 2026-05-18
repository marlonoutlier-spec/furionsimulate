<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
function csrf_token(): string { if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32)); return $_SESSION['csrf_token']; }
function check_csrf(): void { if ($_SERVER['REQUEST_METHOD']==='POST' && (!hash_equals($_SESSION['csrf_token']??'', $_POST['csrf_token']??''))) { http_response_code(403); exit('CSRF inválido'); } }
function h(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
function client_ip(): string { return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'; }
function suspicious(string $v): bool { return (bool)preg_match('/(union\s+select|<script|onerror=|onload=|drop\s+table)/i', $v); }
function password_ok(string $s): bool { return (bool)preg_match('/^(?=.*[A-Z])(?=.*\d).{8,}$/', $s); }
