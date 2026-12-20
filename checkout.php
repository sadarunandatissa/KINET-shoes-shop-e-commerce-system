<?php $title='Checkout — KINET'; require 'includes/header.php';
$items=cart_items();if(!$items){header('Location: cart.php');exit;}[$sub,$fee,$tot,$disc]=cart_totals($items);$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();
 $n=trim($_POST['name']??'');$em=trim($_POST['email']??'');$ph=trim($_POST['phone']??'');$ad=trim($_POST['address']??'');$pm=($_POST['pay']??'')==='card'?'Card (PayHere)':'Cash on Delivery';
 if(!$n||!filter_var($em,FILTER_VALIDATE_EMAIL)||!preg_match('/^[0-9+ ]{9,15}$/',$ph)||!$ad)$err='Please fill all fields correctly.';
 else{try{$pdo->beginTransaction();$ref='KN'.strtoupper(bin2hex(random_bytes(4)));
  $pdo->prepare('INSERT INTO orders(ref,user_id,name,email,phone,address,payment_method,subtotal,delivery_fee,total,coupon_code,discount) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)')->execute([$ref,user()['id']??null,$n,$em,$ph,$ad,$pm,$sub,$fee,$tot,$_SESSION['coupon']??null,$disc]);$oid=$pdo->lastInsertId();
  foreach($items as $i){$u=$pdo->prepare('UPDATE product_sizes SET stock=stock-? WHERE product_id=? AND size=? AND stock>=?');$u->execute([$i['qty'],$i['id'],$i['size'],$i['qty']]);if(!$u->rowCount())throw new Exception('Out of stock: '.$i['name']);
   $pdo->prepare('INSERT INTO order_items(order_id,product_id,name,size,qty,price) VALUES(?,?,?,?,?,?)')->execute([$oid,$i['id'],$i['name'],$i['size'],$i['qty'],$i['unit']]);}
  $pdo->commit();unset($_SESSION['cart'],$_SESSION['coupon']);$_SESSION['pay_ref']=$ref;
  header('Location: '.($pm==='Cash on Delivery'?'order-confirmation.php?ref='.$ref.'&email='.urlencode($em):'pay.php?ref='.$ref));exit;
 }catch(Exception $x){$pdo->rollBack();$err=$x->getMessage();}}}
$ud=user()?$pdo->query('SELECT * FROM users WHERE id='.(int)user()['id'])->fetch():[]; ?>
<h1>Checkout</h1><?php if($err) echo '<p class="err">'.e($err).'</p>'; ?>
<form method="post" class="form"><?=csrf()?><input name="name" placeholder="Full name" value="<?=e($ud['name']??'')?>" required><input name="email" type="email" placeholder="Email" value="<?=e($ud['email']??'')?>" required><input name="phone" placeholder="Phone" value="<?=e($ud['phone']??'')?>" required><textarea name="address" placeholder="Delivery address" required><?=e($ud['address']??'')?></textarea>
<label><input type="radio" name="pay" value="cod" checked> Cash on Delivery</label><label><input type="radio" name="pay" value="card"> Card / online (PayHere)</label>
<p>Subtotal <?=price($sub)?> · Discount -<?=price($disc)?> · Delivery <?=price($fee)?></p><p><strong>Total: <?=price($tot)?></strong></p><button class="btn">Place Order</button></form>
<?php require 'includes/footer.php'; ?>
