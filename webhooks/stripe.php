<?php require __DIR__.'/../includes/bootstrap.php'; $payload=file_get_contents('php://input'); $event=json_decode($payload,true); if(!$event){http_response_code(400);exit;}
if(($event['type']??'')==='customer.subscription.updated'){ $obj=$event['data']['object']; $s=$db->prepare('UPDATE subscriptions SET status=?,current_period_end=FROM_UNIXTIME(?) WHERE stripe_subscription_id=?');$s->execute([$obj['status'],$obj['current_period_end'],$obj['id']]); }
http_response_code(200); echo 'ok';
