<?php require 'includes/header.php';$pid=(int)($_GET['id']??0);
$q=$pdo->prepare('SELECT * FROM products WHERE id=? AND is_published=1');$q->execute([$pid]);$P=$q->fetch();if(!$P){http_response_code(404);exit('Not found');}
$q=$pdo->prepare('SELECT path FROM product_images WHERE product_id=? ORDER BY id');$q->execute([$pid]);$imgs=$q->fetchAll(PDO::FETCH_COLUMN);
$q=$pdo->prepare('SELECT size,stock FROM product_sizes WHERE product_id=? ORDER BY size');$q->execute([$pid]);$sizes=$q->fetchAll();$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$act=$_POST['act']??'cart';
 if($act==='wish'){require_role(['customer','admin','staff']);$d=$pdo->prepare('DELETE FROM wishlist WHERE user_id=? AND product_id=?');$d->execute([user()['id'],$pid]);if(!$d->rowCount())$pdo->prepare('INSERT INTO wishlist VALUES(?,?)')->execute([user()['id'],$pid]);header("Location: product.php?id=$pid");exit;}
 elseif($act==='review'){require_role(['customer','admin','staff']);$r=(int)$_POST['rating'];if($r>=1&&$r<=5){$pdo->prepare('INSERT INTO reviews(product_id,user_id,rating,comment) VALUES(?,?,?,?)')->execute([$pid,user()['id'],$r,mb_substr(trim($_POST['comment']),0,1000)]);$msg='Thanks! Your review awaits approval.';}}
 else{$size=$_POST['size']??'';$qty=max(1,min(10,(int)($_POST['qty']??1)));$c=$pdo->prepare('SELECT stock FROM product_sizes WHERE product_id=? AND size=?');$c->execute([$pid,$size]);$st=$c->fetchColumn();
  if($st===false||$st<1)$msg='Select an available size.';else{$k=$pid.':'.$size;$_SESSION['cart'][$k]=min($st,($_SESSION['cart'][$k]??0)+$qty);header('Location: '.(isset($_POST['buy'])?'checkout.php':'cart.php'));exit;}}}
$rv=array_values(array_diff($_SESSION['rv']??[],[$pid]));$_SESSION['rv']=array_slice(array_merge([$pid],$rv),0,6);
$q=$pdo->prepare("SELECT AVG(rating),COUNT(*) FROM reviews WHERE product_id=? AND status='approved'");$q->execute([$pid]);[$avg,$cnt]=$q->fetch(PDO::FETCH_NUM);
$q=$pdo->prepare("SELECT r.*,u.name FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.product_id=? AND r.status='approved' ORDER BY r.id DESC");$q->execute([$pid]);$revs=$q->fetchAll();
$q=$pdo->prepare('SELECT * FROM products WHERE category_id=? AND id<>? AND is_published=1 LIMIT 4');$q->execute([$P['category_id'],$pid]);$rel=$q->fetchAll();
$rvp=$rv?$pdo->query('SELECT * FROM products WHERE is_published=1 AND id IN ('.implode(',',array_map('intval',array_slice($rv,0,4))).')')->fetchAll():[];
$main=$imgs[0]??$P['image']; ?>
<div class="product"><div><div class="img big"><?php if($main): ?><img id="mainimg" src="<?=BASE_URL?>/uploads/<?=e($main)?>" alt=""><?php endif; ?></div><div class="gallery"><?php foreach($imgs as $im): ?><img src="<?=BASE_URL?>/uploads/<?=e($im)?>" alt="" onclick="document.getElementById('mainimg').src=this.src"><?php endforeach; ?></div></div>
<div><h1><?=e($P['name'])?></h1><p class="stars"><?=$cnt?str_repeat('★',(int)round($avg)).' ('.$cnt.')':'No reviews yet'?></p><p class="price"><?=price($P['sale_price']??$P['price'])?></p><p><?=e($P['description'])?></p><p>Color: <?=e($P['color'])?> · <a href="page.php?p=size-guide">Size guide</a></p>
<?php if($msg) echo '<p class="err">'.e($msg).'</p>'; $tot=array_sum(array_column($sizes,'stock')); echo '<p>'.($tot>0?'In stock':'Out of stock').'</p>'; ?>
<form method="post"><?=csrf()?><div class="sizes"><?php foreach($sizes as $z): ?><label class="<?=$z['stock']<1?'off':''?>"><input type="radio" name="size" value="<?=e($z['size'])?>" <?=$z['stock']<1?'disabled':''?>><?=e($z['size'])?></label><?php endforeach; ?></div>
<input type="number" name="qty" value="1" min="1" max="10"><button class="btn">Add to Cart</button><button class="btn dark" name="buy" value="1">Buy Now</button></form>
<form method="post"><?=csrf()?><input type="hidden" name="act" value="wish"><button class="btn dark">♡ Wishlist</button></form>
<h3>Specifications</h3><p>Material: <?=e($P['material']?:'Premium materials')?>. Care: wipe clean with a damp cloth, air dry away from direct heat.</p><h3>Shipping</h3><p>Delivery in 3–5 working days island-wide. See <a href="page.php?p=shipping">shipping policy</a>.</p></div></div>
<h2>Reviews</h2><?php foreach($revs as $r): ?><p><span class="stars"><?=str_repeat('★',$r['rating'])?></span> <?=e($r['comment'])?> — <?=e($r['name'])?></p><?php endforeach; ?>
<form method="post" class="form"><?=csrf()?><input type="hidden" name="act" value="review"><select name="rating"><?php for($i=5;$i>=1;$i--) echo "<option>$i</option>"; ?></select><textarea name="comment" placeholder="Your review"></textarea><button class="btn">Submit review</button></form>
<?php if($rel): ?><h2>Related products</h2><div class="grid"><?php foreach($rel as $p) include 'includes/card.php'; ?></div><?php endif; if($rvp): ?><h2>Recently viewed</h2><div class="grid"><?php foreach($rvp as $p) include 'includes/card.php'; ?></div><?php endif; ?>
<?php require 'includes/footer.php'; ?>
