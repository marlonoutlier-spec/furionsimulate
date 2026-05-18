<?php require_once __DIR__.'/../includes/auth.php'; $u=require_login(); check_csrf();
$slug=substr(bin2hex(random_bytes(4)),0,8);
$pdo->prepare('INSERT INTO links (usuario_id,nome,url_destino,slug,plataforma) VALUES (?,?,?,?,?)')->execute([$u['usuario_id'],trim($_POST['nome']??''),trim($_POST['url_destino']??''),$slug,$_POST['plataforma']??'direto']);
header('Location:/links.php?ok=1');
