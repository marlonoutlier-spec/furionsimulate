<?php
declare(strict_types=1);
function secure_session_start(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>!empty($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Lax']);
    ini_set('session.use_strict_mode', '1');
    session_start();
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    $token = $_POST['_csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $token)) { http_response_code(419); exit('CSRF validation failed'); }
}
function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
function require_auth(): void { if (empty($_SESSION['user_id'])) { header('Location: /auth/login'); exit; }}
function require_admin(PDO $db): void {
    require_auth();
    $s=$db->prepare('SELECT role FROM users WHERE id=?');$s->execute([$_SESSION['user_id']]);
    if (($s->fetch()['role'] ?? 'user') !== 'admin') { http_response_code(403); exit('Forbidden'); }
}
function rate_limit(string $key, int $max=60, int $seconds=60): void {
    $file=sys_get_temp_dir().'/ot_rl_'.sha1($key);$now=time();$hits=[];
    if(file_exists($file)) $hits=array_filter(array_map('intval',explode("\n",(string)file_get_contents($file))),fn($t)=>$t>$now-$seconds);
    $hits[]=$now; file_put_contents($file,implode("\n",$hits));
    if(count($hits)>$max){ http_response_code(429); exit('Too many requests'); }
}
