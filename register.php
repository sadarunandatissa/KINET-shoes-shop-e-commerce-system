<?php $title='Register'; require 'includes/header.php';$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$n=trim($_POST['name']);$em=trim($_POST['email']);$pw=$_POST['password'];
 if(!$n||!filter_var($em,FILTER_VALIDATE_EMAIL)||strlen($pw)<8||!preg_match('/[A-Z]/',$pw)||!preg_match('/\d/',$pw))$err='Valid details and a password of 8+ chars with a capital letter and number required.';
 else{try{$pdo->prepare('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)')->execute([$n,$em,password_hash($pw,PASSWORD_DEFAULT)]);header('Location: login.php');exit;}catch(PDOException $x){$err='Could not register with those details.';}}} ?>
<h1>Create account</h1><?php if($err) echo '<p class="err">'.e($err).'</p>'; ?><form method="post" class="form"><?=csrf()?><input name="name" placeholder="Name" required><input name="email" type="email" placeholder="Email" required><input name="password" type="password" placeholder="Password" required><button class="btn">Register</button></form>
<?php require 'includes/footer.php'; ?>
