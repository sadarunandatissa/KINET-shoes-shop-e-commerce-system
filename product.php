<?php require 'includes/header.php';
$s=$pdo->prepare('SELECT * FROM products WHERE id=? AND is_published=1');$s->execute([(int)($_GET['id']??0)]);$p=$s->fetch();
if(!$p){http_response_code(404);exit('Not found');}
$z=$pdo->prepare('SELECT size,stock FROM product_sizes WHERE product_id=? ORDER BY size');$z->execute([$p['id']]);$sizes=$z->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$size=$_POST['size']??'';$qty=max(1,(int)($_POST['qty']??1));
 $c=$pdo->prepare('SELECT stock FROM product_sizes WHERE product_id=? AND size=?');$c->execute([$p['id'],$size]);$st=$c->fetchColumn();
 if($st===false||$st<1)$err='Select an available size.';else{$k=$p['id'].':'.$size;$_SESSION['cart'][$k]=min($st,($_SESSION['cart'][$k]??0)+$qty);header('Location: '.(isset($_POST['buy'])?'checkout.php':'cart.php'));exit;}}
?><div class="product"><div class="img big"></div><div><h1><?=e($p['name'])?></h1><p class="price"><?=price($p['sale_price']??$p['price'])?></p><p><?=e($p['description'])?></p><p>Color: <?=e($p['color'])?></p>
<?php if(!empty($err)) echo '<p class="err">'.e($err).'</p>'; ?>
<form method="post"><?=csrf()?><div class="sizes"><?php foreach($sizes as $z): ?><label class="<?=$z['stock']<1?'off':''?>"><input type="radio" name="size" value="<?=e($z['size'])?>" <?=$z['stock']<1?'disabled':''?>><?=e($z['size'])?></label><?php endforeach; ?></div>
<input type="number" name="qty" value="1" min="1" max="10"><button class="btn">Add to Cart</button><button class="btn dark" name="buy" value="1">Buy Now</button></form></div></div>
<?php require 'includes/footer.php'; ?>
