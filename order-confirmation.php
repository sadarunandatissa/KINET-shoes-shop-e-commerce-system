<?php require 'includes/header.php';
$s=$pdo->prepare('SELECT * FROM orders WHERE ref=? AND email=?');$s->execute([$_GET['ref']??'',$_GET['email']??'']);$o=$s->fetch();
if(!$o)exit('Order not found');$i=$pdo->prepare('SELECT * FROM order_items WHERE order_id=?');$i->execute([$o['id']]); ?>
<h1>Thank you, order placed!</h1><p>Reference: <strong><?=e($o['ref'])?></strong></p><?php foreach($i as $it): ?><p><?=e($it['name'])?> · <?=e($it['size'])?> × <?=$it['qty']?></p><?php endforeach; ?>
<p>Deliver to: <?=e($o['address'])?></p><p>Payment: <?=e($o['payment_method'])?> · Total: <?=price($o['total'])?></p><p>Estimated delivery: 3–5 working days.</p><a class="btn" href="track.php">Track Order</a> <a class="btn dark" href="shop.php">Continue Shopping</a>
<?php require 'includes/footer.php'; ?>
