<?php require 'includes/header.php';require_role(['customer','admin','staff']);
$s=$pdo->prepare('SELECT ref,total,status,created_at FROM orders WHERE user_id=? ORDER BY id DESC');$s->execute([user()['id']]); ?>
<h1>My Account</h1><p>Welcome, <?=e(user()['name'])?></p><h2>My Orders</h2><?php foreach($s as $o): ?><p><?=e($o['ref'])?> · <?=price($o['total'])?> · <?=e($o['status'])?> · <?=e($o['created_at'])?></p><?php endforeach; ?>
<?php require 'includes/footer.php'; ?>
