<?php
declare(strict_types=1);
require_once __DIR__.'/db.php';
require_once __DIR__.'/seguranca.php';
function now(): string { return date('Y-m-d H:i:s'); }
function random_token(int $bytes=16): string { return bin2hex(random_bytes($bytes)); }
function log_acesso(?int $uid,string $rota,int $status,int $sus=0): void { global $pdo; $st=$pdo->prepare('INSERT INTO logs_acesso (usuario_id,ip,user_agent,rota,metodo,status_resposta,suspeito) VALUES (?,?,?,?,?,?,?)'); $st->execute([$uid,client_ip(),$_SERVER['HTTP_USER_AGENT']??'', $rota, $_SERVER['REQUEST_METHOD']??'CLI',$status,$sus]); }
function plano_limite_links(?int $planoId, string $tipo): int { if($tipo==='admin_master') return PHP_INT_MAX; if(!$planoId) return 1; global $pdo; $s=$pdo->prepare('SELECT limite_links FROM planos WHERE id=?'); $s->execute([$planoId]); return (int)($s->fetchColumn()?:1);} 
