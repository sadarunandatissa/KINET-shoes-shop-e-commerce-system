<?php $title='Cart — KINET'; require 'includes/header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$k=$_POST['key']??'';
 if(isset($_POST['remove']))unset($_SESSION['cart'][$k]);elseif(isset($_SESSION['cart'][$k]))$_SESSION['cart'][$k]=max(1,(int)$_POST['qty']);
 header('Location: cart.php');exit;}
$items=cart_items();[$sub,$fee,$tot]=cart_totals($items); ?>
<h1>Your Cart</h1><?php foreach($items as $i): ?><form method="post" class="row"><?=csrf()?><input type="hidden" name="key" value="<?=e($i['key'])?>"><span><?=e($i['name'])?> · Size <?=e($i['size'])?> · <?=e($i['color'])?></span><input type="number" name="qty" value="<?=$i['qty']?>" min="1" max="<?=$i['stock']?>"><span><?=price($i['unit']*$i['qty'])?></span><button class="btn">Update</button><button name="remove" value="1" class="btn dark">Remove</button></form><?php endforeach; ?>
<?php if($items): ?><p>Subtotal: <?=price($sub)?></p><p>Delivery: <?=price($fee)?></p><p><strong>Total: <?=price($tot)?></strong></p><a class="btn" href="checkout.php">Proceed to Checkout</a><?php else: ?><p>Your cart is empty.</p><?php endif; ?>
<?php require 'includes/footer.php'; ?>
