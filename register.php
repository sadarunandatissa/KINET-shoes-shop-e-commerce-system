<?php $title='Register'; require 'includes/header.php';$err='';$done=false;
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$n=trim($_POST['name']);$em=trim($_POST['email']);$pw=$_POST['password'];
 if(!$n||!filter_var($em,FILTER_VALIDATE_EMAIL)||!strong_pw($pw))$err='Valid details and a password of 8+ chars with a capital letter and number required.';
 else{$tok=bin2hex(random_bytes(32));try{$pdo->prepare('INSERT INTO users(name,email,password_hash,verify_token) VALUES(?,?,?,?)')->execute([$n,$em,password_hash($pw,PASSWORD_DEFAULT),hash('sha256',$tok)]);send_mail($em,'Verify your KINET account','Verify: '.site_url('verify.php?t='.$tok));}catch(PDOException $x){}$done=true;}} ?>
<h1>Create account</h1><?php if($done): ?><p>If the details are valid, we've sent a verification link to your email.</p><?php else: if($err) echo '<p class="err">'.e($err).'</p>'; ?><form method="post" class="form"><?=csrf()?><input name="name" placeholder="Name" required><input name="email" type="email" placeholder="Email" required><input name="password" type="password" placeholder="Password" required><button class="btn">Register</button></form><?php endif; ?>
<?php require 'includes/footer.php'; ?>
