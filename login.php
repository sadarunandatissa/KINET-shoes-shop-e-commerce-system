<?php $title='Login'; require 'includes/header.php';$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$s=$pdo->prepare('SELECT * FROM users WHERE email=?');$s->execute([trim($_POST['email'])]);$u=$s->fetch();
 if($u&&$u['locked_until']&&strtotime($u['locked_until'])>time())$err='Account temporarily locked. Try later.';
 elseif($u&&$u['status']==='active'&&password_verify($_POST['password'],$u['password_hash'])){session_regenerate_id(true);$pdo->prepare('UPDATE users SET failed_attempts=0,locked_until=NULL WHERE id=?')->execute([$u['id']]);$_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'role'=>$u['role']];log_act('login');header('Location: '.($u['role']==='customer'?'account.php':'admin/index.php'));exit;}
 else{if($u){$f=$u['failed_attempts']+1;$pdo->prepare('UPDATE users SET failed_attempts=?,locked_until=? WHERE id=?')->execute([$f,$f>=5?date('Y-m-d H:i:s',time()+900):null,$u['id']]);}log_act('login_failed',substr($_POST['email'],0,100));$err='Invalid email or password.';}} ?>
<h1>Login</h1><?php if($err) echo '<p class="err">'.e($err).'</p>'; ?><form method="post" class="form"><?=csrf()?><input name="email" type="email" placeholder="Email" required><input name="password" type="password" placeholder="Password" required><button class="btn">Login</button><a href="register.php">Create account</a></form>
<?php require 'includes/footer.php'; ?>
