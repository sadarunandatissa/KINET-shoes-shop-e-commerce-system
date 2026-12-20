<?php // Server-to-server webhook. Never trust the browser return page.
require 'includes/config.php';$p=$_POST;foreach(['merchant_id','order_id','payhere_amount','payhere_currency','status_code','md5sig','payment_id'] as $k)if(!isset($p[$k])){http_response_code(400);exit;}
$local=strtoupper(md5($p['merchant_id'].$p['order_id'].$p['payhere_amount'].$p['payhere_currency'].$p['status_code'].strtoupper(md5(PAYHERE_SECRET))));
if(!hash_equals($local,strtoupper($p['md5sig']))||$p['merchant_id']!==PAYHERE_ID){http_response_code(403);exit;}
$s=$pdo->prepare('SELECT * FROM orders WHERE ref=?');$s->execute([$p['order_id']]);$o=$s->fetch();if(!$o){http_response_code(404);exit;}
if($p['payhere_currency']!=='LKR'||number_format($o['total'],2,'.','')!==number_format((float)$p['payhere_amount'],2,'.','')){http_response_code(400);exit;}
if((int)$p['status_code']===2){try{$pdo->beginTransaction();$pdo->prepare('INSERT INTO payments(order_id,gateway_payment_id,amount,status) VALUES(?,?,?,?)')->execute([$o['id'],$p['payment_id'],$o['total'],'success']);
 $pdo->prepare("UPDATE orders SET payment_status='paid',status='processing' WHERE id=? AND payment_status='unpaid'")->execute([$o['id']]);$pdo->commit();}catch(PDOException $x){$pdo->rollBack();/* duplicate notification ignored */}}
echo 'OK';
