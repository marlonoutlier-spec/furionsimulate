<?php require_once __DIR__.'/../includes/db.php'; header('Content-Type: application/json'); $in=json_decode(file_get_contents('php://input'),true)?:[];
$pid=$in['pixel_token']??''; if(!$pid){http_response_code(400);echo json_encode(['ok'=>false]);exit;}
$s=$pdo->prepare('SELECT * FROM pixels WHERE pixel_token=? AND ativo=1');$s->execute([$pid]);$p=$s->fetch(); if(!$p){http_response_code(403);echo json_encode(['ok'=>false]);exit;}
$ipHash=hash('sha256',$_SERVER['REMOTE_ADDR']??'0.0.0.0');
$pdo->prepare('INSERT INTO eventos (usuario_id,pixel_id,tipo,plataforma_origem,utm_source,utm_medium,utm_campaign,tempo_pagina,scroll_percentual,url_pagina,ip_hash,user_agent,novo_visitante) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)')->execute([$p['usuario_id'],$pid,$in['tipo']??'page_view',$in['plataforma_origem']??'direto',$in['utm_source']??null,$in['utm_medium']??null,$in['utm_campaign']??null,(int)($in['tempo_pagina']??0),(int)($in['scroll_percentual']??0),$in['url_pagina']??'', $ipHash,$_SERVER['HTTP_USER_AGENT']??'',(int)($in['novo_visitante']??1)]);
echo json_encode(['ok'=>true]);
