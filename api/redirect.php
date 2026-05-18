<?php require __DIR__.'/../includes/bootstrap.php'; rate_limit('redirect'.($_SERVER['REMOTE_ADDR']??''),200,60);
$code=$_GET['code']??''; $s=$db->prepare('SELECT l.*,u.id user_id FROM links l JOIN users u ON u.id=l.user_id WHERE slug=?');$s->execute([$code]);$l=$s->fetch(); if(!$l){http_response_code(404);exit('Link not found');}
$ua=$_SERVER['HTTP_USER_AGENT']??'';$ref=$_SERVER['HTTP_REFERER']??'';
$ins=$db->prepare('INSERT INTO clicks(link_id,user_id,referrer,utm_source,utm_medium,utm_campaign,browser,device,ip,country) VALUES(?,?,?,?,?,?,?,?,?,?)');
$ins->execute([$l['id'],$l['user_id'],$ref,$_GET['utm_source']??null,$_GET['utm_medium']??null,$_GET['utm_campaign']??null,$ua,detect_device($ua),$_SERVER['REMOTE_ADDR']??'',geo_country($_SERVER['REMOTE_ADDR']??'')]);
header('Location: '.$l['target_url']);
