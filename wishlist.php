<?php require_once 'includes/config.php';require_role(['customer','admin','staff']);$uid=user()['id'];
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$pdo->prepare('DELETE FROM wishlist WHERE user_id=? AND product_id=?')->execute([$uid,(int)$_POST['pid']]);header('Location: wishlist.php');exit;}
$q=$pdo->prepare('SELECT p.*,(SELECT GROUP_CONCAT(size ORDER BY size SEPARATOR ",") FROM product_sizes WHERE product_id=p.id AND stock>0) AS avail FROM wishlist w JOIN products p ON p.id=w.product_id WHERE w.user_id=? AND p.is_published=1');$q->execute([$uid]);$items=$q->fetchAll();
$title='Wishlist — KINET';$css='wishlist.css';require 'includes/header.php'; ?>
<div class="wl">
  <header class="wl-head">
    <p class="wl-eyebrow">Saved for later</p>
    <h1>Your Wishlist</h1>
    <?php if($items): ?><p class="wl-count"><?=count($items)?> item<?=count($items)==1?'':'s'?></p><?php endif; ?>
  </header>

  <?php if(!$items): ?>
  <div class="wl-empty"><h2>Nothing saved yet.</h2><p>Tap the heart on any product to keep it here for later.</p><a class="wl-btn" href="shop.php">Discover the collection</a></div>
  <?php else: ?>
  <div class="wl-grid">
    <?php foreach($items as $p): $sizes=$p['avail']?explode(',',$p['avail']):[];$sale=!empty($p['sale_price']); ?>
    <article class="wl-card">
      <form method="post" class="wl-x"><?=csrf()?><input type="hidden" name="pid" value="<?=(int)$p['id']?>"><button aria-label="Remove <?=e($p['name'])?> from wishlist" title="Remove">×</button></form>
      <a class="wl-img" href="product.php?id=<?=(int)$p['id']?>"><?php if(!empty($p['image'])): ?><img src="<?=BASE_URL?>/uploads/<?=e($p['image'])?>" alt="<?=e($p['name'])?>" loading="lazy"><?php else: ?><span>K</span><?php endif; ?><?php if(!$sizes): ?><em class="wl-sold">Sold out</em><?php elseif(!empty($p['badge'])): ?><em class="wl-badge"><?=e($p['badge'])?></em><?php endif; ?></a>
      <div class="wl-info">
        <h3><a href="product.php?id=<?=(int)$p['id']?>"><?=e($p['name'])?></a></h3>
        <p class="wl-price"><?=price($p['sale_price']??$p['price'])?><?php if($sale): ?><s><?=price($p['price'])?></s><?php endif; ?></p>
        <?php if($sizes): ?><p class="wl-sizes"><span>Sizes</span><?php foreach($sizes as $s) echo '<b>'.e($s).'</b>'; ?></p><?php endif; ?>
        <a class="wl-btn" href="product.php?id=<?=(int)$p['id']?>"><?=$sizes?'Choose size &amp; add':'View product'?></a>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
  <a class="wl-link" href="shop.php">← Continue shopping</a>
  <?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>