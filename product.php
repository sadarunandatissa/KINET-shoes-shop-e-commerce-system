<?php require_once 'includes/config.php';
$pid=(int)($_GET['id']??0);
$q=$pdo->prepare('SELECT * FROM products WHERE id=? AND is_published=1');$q->execute([$pid]);$P=$q->fetch();if(!$P){http_response_code(404);exit('Not found');}
$q=$pdo->prepare('SELECT path FROM product_images WHERE product_id=? ORDER BY id');$q->execute([$pid]);$imgs=$q->fetchAll(PDO::FETCH_COLUMN);
$q=$pdo->prepare('SELECT size,stock FROM product_sizes WHERE product_id=? ORDER BY size');$q->execute([$pid]);$sizes=$q->fetchAll();$msg='';$ok=false;
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$act=$_POST['act']??'cart';
 if($act==='wish'){require_role(['customer','admin','staff']);$d=$pdo->prepare('DELETE FROM wishlist WHERE user_id=? AND product_id=?');$d->execute([user()['id'],$pid]);if(!$d->rowCount())$pdo->prepare('INSERT INTO wishlist VALUES(?,?)')->execute([user()['id'],$pid]);header("Location: product.php?id=$pid");exit;}
 elseif($act==='review'){require_role(['customer','admin','staff']);$r=(int)$_POST['rating'];if($r>=1&&$r<=5){$pdo->prepare('INSERT INTO reviews(product_id,user_id,rating,comment) VALUES(?,?,?,?)')->execute([$pid,user()['id'],$r,mb_substr(trim($_POST['comment']),0,1000)]);$msg='Thanks! Your review awaits approval.';$ok=true;}}
 else{$size=$_POST['size']??'';$qty=max(1,min(10,(int)($_POST['qty']??1)));$c=$pdo->prepare('SELECT stock FROM product_sizes WHERE product_id=? AND size=?');$c->execute([$pid,$size]);$st=$c->fetchColumn();
  if($st===false||$st<1)$msg='Please select an available size.';else{$k=$pid.':'.$size;$_SESSION['cart'][$k]=min($st,($_SESSION['cart'][$k]??0)+$qty);header('Location: '.(isset($_POST['buy'])?'checkout.php':'cart.php'));exit;}}}
$rv=array_values(array_diff($_SESSION['rv']??[],[$pid]));$_SESSION['rv']=array_slice(array_merge([$pid],$rv),0,6);
$q=$pdo->prepare("SELECT AVG(rating),COUNT(*) FROM reviews WHERE product_id=? AND status='approved'");$q->execute([$pid]);[$avg,$cnt]=$q->fetch(PDO::FETCH_NUM);
$q=$pdo->prepare("SELECT r.*,u.name FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.product_id=? AND r.status='approved' ORDER BY r.id DESC");$q->execute([$pid]);$revs=$q->fetchAll();
$q=$pdo->prepare('SELECT * FROM products WHERE category_id=? AND id<>? AND is_published=1 LIMIT 4');$q->execute([$P['category_id'],$pid]);$rel=$q->fetchAll();
$rvp=$rv?$pdo->query('SELECT * FROM products WHERE is_published=1 AND id IN ('.implode(',',array_map('intval',array_slice($rv,0,4))).')')->fetchAll():[];
$q=$pdo->prepare('SELECT name,slug FROM categories WHERE id=?');$q->execute([$P['category_id']]);$cat=$q->fetch();
$inwl=false;if(user()){$q=$pdo->prepare('SELECT 1 FROM wishlist WHERE user_id=? AND product_id=?');$q->execute([user()['id'],$pid]);$inwl=(bool)$q->fetchColumn();}
$gal=$imgs?:(!empty($P['image'])?[$P['image']]:[]);$tot=array_sum(array_column($sizes,'stock'));
$sale=!empty($P['sale_price'])&&$P['price']>0;$off=$sale?round((1-$P['sale_price']/$P['price'])*100):0;
$title=$P['name'].' — KINET';$css='product.css';require 'includes/header.php'; ?>
<div class="pd">
  <nav class="pd-crumbs"><a href="shop.php">Shop</a><?php if($cat): ?> / <a href="category.php?slug=<?=e($cat['slug'])?>"><?=e($cat['name'])?></a><?php endif; ?> / <span><?=e($P['name'])?></span></nav>

  <div class="pd-main">
    <div class="pd-gallery">
      <div class="pd-stage">
        <?php if($gal): ?><img id="pd-img" src="<?=BASE_URL?>/uploads/<?=e($gal[0])?>" alt="<?=e($P['name'])?>"><?php else: ?><span class="pd-mono">K</span><?php endif; ?>
        <?php if(!empty($P['badge'])): ?><span class="pd-badge"><?=e($P['badge'])?></span><?php endif; ?>
      </div>
      <?php if(count($gal)>1): ?><div class="pd-thumbs"><?php foreach($gal as $i=>$im): ?><button type="button" class="<?=$i?'':'on'?>" aria-label="Image <?=$i+1?>" onclick="document.getElementById('pd-img').src=this.querySelector('img').src;document.querySelectorAll('.pd-thumbs button').forEach(function(b){b.classList.remove('on')});this.classList.add('on')"><img src="<?=BASE_URL?>/uploads/<?=e($im)?>" alt=""></button><?php endforeach; ?></div><?php endif; ?>
    </div>

    <div class="pd-info">
      <p class="pd-eyebrow"><?=$cat?e($cat['name']):'Footwear'?></p>
      <h1><?=e($P['name'])?></h1>
      <p class="pd-rating"><?php if($cnt): ?><span class="pd-stars"><?=str_repeat('★',(int)round($avg)).str_repeat('☆',5-(int)round($avg))?></span> <a href="#reviews"><?=(int)$cnt?> review<?=$cnt==1?'':'s'?></a><?php else: ?><a href="#reviews">Be the first to review</a><?php endif; ?></p>
      <p class="pd-price"><span class="pd-now"><?=price($P['sale_price']??$P['price'])?></span><?php if($sale): ?><s><?=price($P['price'])?></s><span class="pd-off">−<?=$off?>%</span><?php endif; ?></p>
      <?php if($P['description']): ?><p class="pd-desc"><?=nl2br(e($P['description']))?></p><?php endif; ?>
      <?php if(!empty($P['color'])): ?><p class="pd-color"><span>Colour</span><?=e($P['color'])?></p><?php endif; ?>

      <?php if($msg&&!$ok): ?><p class="pd-err" role="alert"><?=e($msg)?></p><?php endif; ?>
      <form method="post" class="pd-buy"><?=csrf()?>
        <div class="pd-label"><span>Select size</span><a href="page.php?p=size-guide">Size guide</a></div>
        <div class="pd-sizes"><?php $first=true;foreach($sizes as $z): $out=$z['stock']<1; ?><label class="<?=$out?'off':''?>"><input type="radio" name="size" value="<?=e($z['size'])?>" <?=$out?'disabled':''?> <?=(!$out&&$first)?'required':''?>><span><?=e($z['size'])?></span></label><?php if(!$out)$first=false; endforeach; ?></div>
        <p class="pd-stock <?=$tot==0?'out':($tot<=5?'low':'')?>"><?=$tot==0?'Out of stock':($tot<=5?'Only '.$tot.' pairs left':'In stock — ready to ship')?></p>
        <div class="pd-qty-row">
          <div class="pd-qty"><button type="button" aria-label="Decrease" onclick="this.form.qty.stepDown()">−</button><input type="number" name="qty" value="1" min="1" max="10" aria-label="Quantity"><button type="button" aria-label="Increase" onclick="this.form.qty.stepUp()">+</button></div>
          <button class="pd-btn" <?=$tot==0?'disabled':''?>>Add to cart</button>
        </div>
        <button class="pd-btn ghost" name="buy" value="1" <?=$tot==0?'disabled':''?>>Buy now</button>
      </form>
      <form method="post"><?=csrf()?><input type="hidden" name="act" value="wish"><button class="pd-wish"><?=$inwl?'♥ Saved to wishlist':'♡ Add to wishlist'?></button></form>

      <div class="pd-acc">
        <details open><summary>Specifications</summary><p>Category: <?=e($cat['name']??'—')?><br>For: <?=e(ucfirst($P['gender']))?><br>Colour: <?=e($P['color']?:'—')?></p></details>
        <details><summary>Material &amp; care</summary><p>Material: <?=e($P['material']?:'Premium materials')?>.<br>Care: wipe clean with a damp cloth and air dry away from direct heat.</p></details>
        <details><summary>Shipping</summary><p>Delivery in 3–5 working days island-wide. Free shipping over LKR 25,000. See our <a href="page.php?p=shipping">shipping policy</a> and <a href="page.php?p=returns">returns</a>.</p></details>
      </div>
    </div>
  </div>

  <section class="pd-reviews" id="reviews">
    <header class="pd-sec"><p class="pd-eyebrow">Reviews</p><h2>What customers say</h2></header>
    <div class="pd-rev-grid">
      <div class="pd-rev-sum"><?php if($cnt): ?><p class="pd-avg"><?=number_format((float)$avg,1)?></p><p class="pd-stars"><?=str_repeat('★',(int)round($avg)).str_repeat('☆',5-(int)round($avg))?></p><p class="pd-small">Based on <?=(int)$cnt?> review<?=$cnt==1?'':'s'?></p><?php else: ?><p class="pd-small">No reviews yet.</p><?php endif; ?></div>
      <div>
        <?php foreach($revs as $r): ?><article class="pd-rev"><span class="pd-stars"><?=str_repeat('★',(int)$r['rating'])?></span><p><?=e($r['comment'])?></p><small>— <?=e($r['name'])?></small></article><?php endforeach; ?>
        <?php if($ok) echo '<p class="pd-ok">'.e($msg).'</p>'; ?>
        <?php if(user()): ?>
        <form method="post" class="pd-rev-form"><?=csrf()?><input type="hidden" name="act" value="review"><h3>Write a review</h3>
          <div class="pd-rate"><?php for($i=5;$i>=1;$i--): ?><input type="radio" id="r<?=$i?>" name="rating" value="<?=$i?>" <?=$i==5?'required':''?>><label for="r<?=$i?>" title="<?=$i?> star<?=$i>1?'s':''?>">★</label><?php endfor; ?></div>
          <textarea name="comment" rows="4" maxlength="1000" placeholder="Share your experience"></textarea><button class="pd-btn">Submit review</button>
        </form>
        <?php else: ?><p class="pd-small"><a href="login.php">Log in</a> to write a review.</p><?php endif; ?>
      </div>
    </div>
  </section>

  <?php if($rel): ?><section class="pd-more"><header class="pd-sec"><p class="pd-eyebrow">You may also like</p><h2>Related products</h2></header><div class="pd-grid"><?php foreach($rel as $p) include 'includes/card.php'; ?></div></section><?php endif; ?>
  <?php if($rvp): ?><section class="pd-more"><header class="pd-sec"><p class="pd-eyebrow">Your history</p><h2>Recently viewed</h2></header><div class="pd-grid"><?php foreach($rvp as $p) include 'includes/card.php'; ?></div></section><?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>