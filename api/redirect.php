<?php require_once __DIR__.'/../includes/db.php'; $slug=$_GET['slug']??''; $s=$pdo->prepare('SELECT * FROM links WHERE slug=? OR slug=SUBSTRING_INDEX(?,"-",1) LIMIT 1'); $s->execute([$slug,$slug]); $l=$s->fetch(); if(!$l){http_response_code(404);exit('Link não encontrado');}
header('Location: '.$l['url_destino'],true,301);
