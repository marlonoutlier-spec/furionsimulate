<?php
declare(strict_types=1);
function current_user(PDO $db): ?array {
    if (empty($_SESSION['user_id'])) return null;
    $s=$db->prepare('SELECT * FROM users WHERE id=?');$s->execute([$_SESSION['user_id']]);
    return $s->fetch() ?: null;
}
function token(int $len=32): string { return bin2hex(random_bytes($len)); }
function short_code(): string { return substr(str_shuffle('abcdefghijklmnopqrstuvwxyz0123456789'),0,6); }
function detect_device(string $ua): string { return preg_match('/mobile|android|iphone/i',$ua)?'mobile':'desktop'; }
function geo_country(string $ip): string { return 'Unknown'; }
