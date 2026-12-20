<?php require 'includes/header.php';$s=$pdo->prepare('UPDATE users SET email_verified=1,verify_token=NULL WHERE verify_token=?');$s->execute([hash('sha256',$_GET['t']??'x')]); ?>
<h1><?=$s->rowCount()?'Email verified. You can now log in.':'Invalid or used link.'?></h1><a class="btn" href="login.php">Login</a>
<?php require 'includes/footer.php'; ?>
