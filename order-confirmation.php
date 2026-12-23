<?php require_once 'includes/config.php';
$s=$pdo->prepare('SELECT * FROM orders WHERE ref=? AND email=?');$s->execute([$_GET['ref']??'',$_GET['email']??'']);$o=$s->fetch();
$title='Order confirmed — KINET';$css='confirmation.css';
if(!$o){http_response_code(404);require 'includes/header.php';echo '<div class="oc"><div class="oc-box"><h1>Order not found</h1><p class="oc-lead">We couldn\'t find an order with those details.</p><a class="oc-btn" href="track.php">Track an order</a></div></div>';require 'includes/footer.php';exit;}
$i=$pdo->prepare('SELECT oi.*,p.image FROM order_items oi LEFT JOIN products p ON p.id=oi.product_id WHERE oi.order_id=?');$i->execute([$o['id']]);$items=$i->fetchAll();
$t=strtotime($o['created_at']);$eta=date('j M',strtotime('+3 days',$t)).' – '.date('j M Y',strtotime('+5 days',$t));
$cod=$o['payment_method']==='Cash on Delivery';$paid=$o['payment_status']==='paid';
$first=explode(' ',trim($o['name']))[0];
require 'includes/header.php'; ?>
<div class="oc">
  <header class="oc-head">
    <span class="oc-check" aria-hidden="true"></span>
    <p class="oc-eyebrow">Order confirmed</p>
    <h1>Thank you, <?=e($first)?>.</h1>
    <p class="oc-lead">Your order has been placed. We've sent the details to <strong><?=e($o['email'])?></strong>.</p>
    <p class="oc-ref">Order reference <strong><?=e($o['ref'])?></strong></p>
  </header>

  <div class="oc-grid">
    <section class="oc-items" aria-label="Ordered products">
      <h2>Your items</h2>
      <?php foreach($items as $it): ?>
      <div class="oc-item">
        <div class="oc-thumb"><?php if(!empty($it['image'])): ?><img src="<?=BASE_URL?>/uploads/<?=e($it['image'])?>" alt=""><?php else: ?><span>K</span><?php endif; ?></div>
        <div class="oc-name"><strong><?=e($it['name'])?></strong><span>Size <?=e($it['size'])?> · Qty <?=(int)$it['qty']?></span></div>
        <div class="oc-amt"><?=price($it['price']*$it['qty'])?></div>
      </div>
      <?php endforeach; ?>
      <dl class="oc-totals">
        <div><dt>Subtotal</dt><dd><?=price($o['subtotal'])?></dd></div>
        <?php if($o['discount']>0): ?><div><dt>Discount<?=$o['coupon_code']?' ('.e($o['coupon_code']).')':''?></dt><dd>−<?=price($o['discount'])?></dd></div><?php endif; ?>
        <div><dt>Delivery</dt><dd><?=$o['delivery_fee']>0?price($o['delivery_fee']):'Free'?></dd></div>
        <div class="oc-total"><dt>Total</dt><dd><?=price($o['total'])?></dd></div>
      </dl>
    </section>

    <aside class="oc-side">
      <div><h3>Estimated delivery</h3><p><?=e($eta)?></p><small>3–5 working days</small></div>
      <div><h3>Delivery address</h3><p><?=nl2br(e($o['address']))?></p><small><?=e($o['name'])?> · <?=e($o['phone'])?></small></div>
      <div><h3>Payment</h3><p><?=e($o['payment_method'])?></p>
        <small class="<?=$paid?'ok':''?>"><?=$paid?'Payment received':($cod?'Pay on delivery':'Payment confirmation pending')?></small></div>
    </aside>
  </div>

  <div class="oc-actions"><a class="oc-btn" href="track.php">Track order</a><a class="oc-btn ghost" href="shop.php">Continue shopping</a></div>
</div>
<?php require 'includes/footer.php'; ?>