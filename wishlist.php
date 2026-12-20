<?php require 'includes/header.php';require_role(['customer','admin','staff']);$uid=user()['id'];
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$pdo->prepare('DELETE FROM wishlist WHERE user_id=? AND product_id=?')->execute([$uid,(int)$_POST['pid']]);header('Location: wishlist.php');exit;}
$q=$pdo->prepare('SELECT p.* FROM wishlist w JOIN products p ON p.id=w.product_id WHERE w.user_id=? AND p.is_published=1');$q->execute([$uid]);$items=$q->fetchAll(); ?>
<h1>Wishlist</h1><?php foreach($items as $p): $z=$pdo->prepare('SELECT size FROM product_sizes WHERE product_id=? AND stock>0');$z->execute([$p['id']]); ?>
<form method="post" class="row"><?=csrf()?><input type="hidden" name="pid" value="<?=$p['id']?>"><?php if($p['image']): ?><img src="<?=BASE_URL?>/uploads/<?=e($p['image'])?>" width="60" alt=""><?php endif; ?><span><?=e($p['name'])?> · <?=price($p['sale_price']??$p['price'])?> · Sizes: <?=e(implode(', ',$z->fetchAll(PDO::FETCH_COLUMN)))?></span><a class="btn" href="product.php?id=<?=$p['id']?>">Add to cart</a><button class="btn dark">Remove</button></form><?php endforeach; if(!$items) echo '<p>No saved products.</p>'; ?>
<?php require 'includes/footer.php'; ?>
