<?php $title='Cart — KINET'; require 'includes/header.php';$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();
 if(isset($_POST['coupon'])){$c=strtoupper(trim($_POST['coupon']));$s=$pdo->prepare('SELECT COUNT(*) FROM coupons WHERE code=? AND active=1 AND (expires IS NULL OR expires>=CURDATE())');$s->execute([$c]);if($s->fetchColumn())$_SESSION['coupon']=$c;else $_SESSION['cmsg']='Invalid or expired coupon.';}
 else{$k=$_POST['key']??'';if(isset($_POST['remove']))unset($_SESSION['cart'][$k]);elseif(isset($_SESSION['cart'][$k]))$_SESSION['cart'][$k]=max(1,(int)$_POST['qty']);}
 header('Location: cart.php');exit;}
$msg=$_SESSION['cmsg']??'';unset($_SESSION['cmsg']);$items=cart_items();[$sub,$fee,$tot,$disc]=cart_totals($items); ?>
<h1>Your Cart</h1><?php foreach($items as $i): ?><form method="post" class="row"><?=csrf()?><input type="hidden" name="key" value="<?=e($i['key'])?>"><span><?=e($i['name'])?> · Size <?=e($i['size'])?> · <?=e($i['color'])?></span><input type="number" name="qty" value="<?=$i['qty']?>" min="1" max="<?=$i['stock']?>"><span><?=price($i['unit']*$i['qty'])?></span><button class="btn">Update</button><button name="remove" value="1" class="btn dark">Remove</button></form><?php endforeach; ?>
<?php if($items): ?><form method="post" class="row"><?=csrf()?><input name="coupon" placeholder="Coupon code"><button class="btn">Apply</button><?=e($msg)?></form>
<p>Subtotal: <?=price($sub)?></p><p>Discount: -<?=price($disc)?></p><p>Delivery: <?=price($fee)?></p><p><strong>Total: <?=price($tot)?></strong></p><a class="btn" href="checkout.php">Proceed to Checkout</a><?php else: ?><p>Your cart is empty.</p><?php endif; ?>
<?php require 'includes/footer.php'; ?>
