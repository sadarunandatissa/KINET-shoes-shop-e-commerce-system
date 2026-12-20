<?php $title='Checkout — KINET'; require 'includes/header.php';
$items=cart_items();if(!$items){header('Location: cart.php');exit;}[$sub,$fee,$tot]=cart_totals($items);$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();
 $n=trim($_POST['name']??'');$em=trim($_POST['email']??'');$ph=trim($_POST['phone']??'');$ad=trim($_POST['address']??'');
 if(!$n||!filter_var($em,FILTER_VALIDATE_EMAIL)||!preg_match('/^[0-9+ ]{9,15}$/',$ph)||!$ad)$err='Please fill all fields correctly.';
 else{try{$pdo->beginTransaction();$ref='KN'.strtoupper(bin2hex(random_bytes(4)));
  $pdo->prepare('INSERT INTO orders(ref,user_id,name,email,phone,address,payment_method,subtotal,delivery_fee,total) VALUES(?,?,?,?,?,?,?,?,?,?)')->execute([$ref,user()['id']??null,$n,$em,$ph,$ad,'Cash on Delivery',$sub,$fee,$tot]);$oid=$pdo->lastInsertId();
  foreach($items as $i){$u=$pdo->prepare('UPDATE product_sizes SET stock=stock-? WHERE product_id=? AND size=? AND stock>=?');$u->execute([$i['qty'],$i['id'],$i['size'],$i['qty']]);if(!$u->rowCount())throw new Exception('Out of stock: '.$i['name']);
   $pdo->prepare('INSERT INTO order_items(order_id,product_id,name,size,qty,price) VALUES(?,?,?,?,?,?)')->execute([$oid,$i['id'],$i['name'],$i['size'],$i['qty'],$i['unit']]);}
  $pdo->commit();unset($_SESSION['cart']);header('Location: order-confirmation.php?ref='.$ref.'&email='.urlencode($em));exit;
 }catch(Exception $x){$pdo->rollBack();$err=$x->getMessage();}}}
?><h1>Checkout</h1><?php if($err) echo '<p class="err">'.e($err).'</p>'; ?>
<form method="post" class="form"><?=csrf()?><input name="name" placeholder="Full name" value="<?=e(user()['name']??'')?>" required><input name="email" type="email" placeholder="Email" required><input name="phone" placeholder="Phone" required><textarea name="address" placeholder="Delivery address" required></textarea>
<p>Payment: Cash on Delivery (card gateway: verify signature server-side before marking paid)</p><p><strong>Total: <?=price($tot)?></strong></p><button class="btn">Place Order</button></form>
<?php require 'includes/footer.php'; ?>
