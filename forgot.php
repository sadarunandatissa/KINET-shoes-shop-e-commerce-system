<?php require 'includes/header.php';$sent=false;
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$em=trim($_POST['email']);$s=$pdo->prepare('SELECT id FROM users WHERE email=? AND status="active"');$s->execute([$em]);
 if($id=$s->fetchColumn()){$t=bin2hex(random_bytes(32));$pdo->prepare('UPDATE users SET reset_token=?,reset_expires=DATE_ADD(NOW(),INTERVAL 1 HOUR) WHERE id=?')->execute([hash('sha256',$t),$id]);send_mail($em,'Reset your KINET password','Reset (valid 1 hour): '.site_url('reset.php?t='.$t));}$sent=true;} ?>
<h1>Forgot password</h1><?php if($sent): ?><p>If that email exists, a reset link has been sent.</p><?php else: ?><form method="post" class="form"><?=csrf()?><input name="email" type="email" placeholder="Email" required><button class="btn">Send link</button></form><?php endif; ?>
<?php require 'includes/footer.php'; ?>
