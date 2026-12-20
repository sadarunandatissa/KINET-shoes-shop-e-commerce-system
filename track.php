<?php require 'includes/header.php';$o=null;
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$s=$pdo->prepare('SELECT ref,status,created_at FROM orders WHERE ref=? AND (email=? OR phone=?)');$s->execute([trim($_POST['ref']),trim($_POST['contact']),trim($_POST['contact'])]);$o=$s->fetch();$msg=$o?'':'No matching order.';} ?>
<h1>Track Order</h1><form method="post" class="form"><?=csrf()?><input name="ref" placeholder="Order ID" required><input name="contact" placeholder="Email or phone" required><button class="btn">Track</button></form>
<?php if($o) echo '<p>Status: <strong>'.e($o['status']).'</strong></p>'; elseif(!empty($msg)) echo '<p>'.e($msg).'</p>'; ?>
<?php require 'includes/footer.php'; ?>
