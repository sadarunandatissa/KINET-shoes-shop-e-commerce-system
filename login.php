<?php $title='Login'; require 'includes/header.php';$err='';$ip=$_SERVER['REMOTE_ADDR']??'';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$em=trim($_POST['email']);$s=$pdo->prepare('SELECT * FROM users WHERE email=?');$s->execute([$em]);$u=$s->fetch();$ok=false;
 if($u&&$u['locked_until']&&strtotime($u['locked_until'])>time())$err='Account temporarily locked. Try later.';
 elseif($u&&$u['status']==='active'&&password_verify($_POST['password'],$u['password_hash'])){
  if($u['role']==='customer'&&!$u['email_verified'])$err='Please verify your email first.';
  else{$ok=true;session_regenerate_id(true);$pdo->prepare('UPDATE users SET failed_attempts=0,locked_until=NULL WHERE id=?')->execute([$u['id']]);$_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'role'=>$u['role'],'perms'=>$u['permissions']];$_SESSION['mfa_ok']=false;log_act('login');
   $pdo->prepare('INSERT INTO login_history(user_id,email,ip,success) VALUES(?,?,?,1)')->execute([$u['id'],$em,$ip]);header('Location: '.($u['role']==='customer'?'account.php':'admin/mfa.php'));exit;}}
 else{if($u){$f=$u['failed_attempts']+1;$lock=$f>=5;$pdo->prepare('UPDATE users SET failed_attempts=?,locked_until=? WHERE id=?')->execute([$f,$lock?date('Y-m-d H:i:s',time()+900):null,$u['id']]);if($lock){log_act('suspicious_login',$em);send_mail(setting('admin_email'),'Suspicious login activity',"Account $em locked after repeated failures from $ip");}}$err='Invalid email or password.';}
 if(!$ok)$pdo->prepare('INSERT INTO login_history(user_id,email,ip,success) VALUES(?,?,?,0)')->execute([$u['id']??null,substr($em,0,150),$ip]);} ?>
<h1>Login</h1><?php if($err) echo '<p class="err">'.e($err).'</p>'; ?><form method="post" class="form"><?=csrf()?><input name="email" type="email" placeholder="Email" required><input name="password" type="password" placeholder="Password" required><button class="btn">Login</button><a href="forgot.php">Forgot password?</a><a href="register.php">Create account</a></form>
<?php require 'includes/footer.php'; ?>
