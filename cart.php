<?php $title='Cart — KINET'; $css='cart.css'; require 'includes/header.php';$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();
 if(isset($_POST['coupon'])){$c=strtoupper(trim($_POST['coupon']));$s=$pdo->prepare('SELECT COUNT(*) FROM coupons WHERE code=? AND active=1 AND (expires IS NULL OR expires>=CURDATE())');$s->execute([$c]);if($s->fetchColumn())$_SESSION['coupon']=$c;else $_SESSION['cmsg']='Invalid or expired coupon.';}
 else{$k=$_POST['key']??'';if(isset($_POST['remove']))unset($_SESSION['cart'][$k]);elseif(isset($_SESSION['cart'][$k]))$_SESSION['cart'][$k]=max(1,(int)$_POST['qty']);}
 header('Location: cart.php');exit;}
$msg=$_SESSION['cmsg']??'';unset($_SESSION['cmsg']);$items=cart_items();[$sub,$fee,$tot,$disc]=cart_totals($items);
$left=max(0,FREE_SHIP_OVER-($sub-$disc));$pct=min(100,round(($sub-$disc)/FREE_SHIP_OVER*100)); ?>
<div class="ct">
<header class="ct-head"><p class="ct-eyebrow">Shopping bag</p><h1>Your Cart</h1></header>

<?php if(!$items): ?>
<div class="ct-empty"><h2>Your cart is empty.</h2><p>Discover something made to move with you.</p><a class="ct-btn" href="shop.php">Continue shopping</a></div>
<?php else: ?>
<div class="ct-grid">
  <section class="ct-items" aria-label="Cart items">
  <?php foreach($items as $i): ?>
    <article class="ct-item">
      <a class="ct-thumb" href="product.php?id=<?=(int)$i['id']?>"><?php if(!empty($i['image'])): ?><img src="<?=BASE_URL?>/uploads/<?=e($i['image'])?>" alt="<?=e($i['name'])?>"><?php else: ?><span>K</span><?php endif; ?></a>
      <div class="ct-info">
        <h3><a href="product.php?id=<?=(int)$i['id']?>"><?=e($i['name'])?></a></h3>
        <p class="ct-meta">Size <?=e($i['size'])?><?php if(!empty($i['color'])): ?> · <?=e($i['color'])?><?php endif; ?></p>
        <p class="ct-unit"><?=price($i['unit'])?></p>
        <?php if($i['stock']<=3): ?><p class="ct-low">Only <?=(int)$i['stock']?> left</p><?php endif; ?>
        <div class="ct-actions">
          <form method="post" class="ct-qty"><?=csrf()?><input type="hidden" name="key" value="<?=e($i['key'])?>">
            <button type="button" aria-label="Decrease" onclick="this.form.qty.stepDown();this.form.submit()">−</button>
            <input type="number" name="qty" value="<?=(int)$i['qty']?>" min="1" max="<?=(int)$i['stock']?>" aria-label="Quantity">
            <button type="button" aria-label="Increase" onclick="this.form.qty.stepUp();this.form.submit()">+</button>
            <button class="ct-hide">Update</button>
          </form>
          <form method="post"><?=csrf()?><input type="hidden" name="key" value="<?=e($i['key'])?>"><button class="ct-remove" name="remove" value="1">Remove</button></form>
        </div>
      </div>
      <p class="ct-line"><?=price($i['unit']*$i['qty'])?></p>
    </article>
  <?php endforeach; ?>
  <a class="ct-continue" href="shop.php">← Continue shopping</a>
  </section>

  <aside class="ct-summary">
    <h2>Order summary</h2>
    <div class="ct-ship">
      <p><?=$left>0?'Add <strong>'.price($left).'</strong> more for free delivery':'You qualify for <strong>free delivery</strong>'?></p>
      <div class="ct-bar"><span style="width:<?=$pct?>%"></span></div>
    </div>
    <form method="post" class="ct-coupon"><?=csrf()?><input name="coupon" placeholder="Coupon code" aria-label="Coupon code"><button>Apply</button></form>
    <?php if($msg): ?><p class="ct-err"><?=e($msg)?></p><?php elseif($disc>0&&!empty($_SESSION['coupon'])): ?><p class="ct-ok">Coupon <?=e($_SESSION['coupon'])?> applied</p><?php endif; ?>
    <dl>
      <div><dt>Subtotal</dt><dd><?=price($sub)?></dd></div>
      <?php if($disc>0): ?><div><dt>Discount</dt><dd>−<?=price($disc)?></dd></div><?php endif; ?>
      <div><dt>Delivery</dt><dd><?=$fee>0?price($fee):'Free'?></dd></div>
      <div class="ct-total"><dt>Total</dt><dd><?=price($tot)?></dd></div>
    </dl>
    <a class="ct-btn" href="checkout.php">Proceed to checkout</a>
    <p class="ct-note">Secure checkout · Cash on delivery or card</p>
  </aside>
</div>
<?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>