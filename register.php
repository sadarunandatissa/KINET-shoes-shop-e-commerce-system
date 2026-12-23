<?php $title='Create account — KINET'; $css='auth.css'; require 'includes/header.php';$err='';$done=false;
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$n=trim($_POST['name']);$em=trim($_POST['email']);$pw=$_POST['password'];
 if(!$n||!filter_var($em,FILTER_VALIDATE_EMAIL)||!strong_pw($pw))$err='Valid details and a password of 8+ chars with a capital letter and number required.';
 else{$tok=bin2hex(random_bytes(32));try{$pdo->prepare('INSERT INTO users(name,email,password_hash,verify_token) VALUES(?,?,?,?)')->execute([$n,$em,password_hash($pw,PASSWORD_DEFAULT),hash('sha256',$tok)]);send_mail($em,'Verify your KINET account','Verify: '.site_url('verify.php?t='.$tok));}catch(PDOException $x){}$done=true;}} ?>
<section class="auth">
  <aside class="auth-side">
    <a class="auth-brand" href="<?=BASE_URL?>/index.php">KINET</a>
    <div><p class="auth-eyebrow">Join KINET</p><h2>Step into comfort.</h2><p class="auth-note">Create an account to track orders, save favourites to your wishlist and check out faster.</p></div>
    <p class="auth-foot">Comfort in motion</p>
  </aside>
  <div class="auth-main">
    <div class="auth-box">
    <?php if($done): ?>
      <p class="auth-eyebrow">Almost there</p>
      <h1>Check your email</h1>
      <div class="auth-done"><p>If the details are valid, we've sent a verification link to your email address. Open it to activate your account, then sign in.</p><p class="auth-small">Nothing in your inbox? Check your spam folder.</p></div>
      <a class="auth-btn auth-link" href="login.php">Go to login</a>
    <?php else: ?>
      <p class="auth-eyebrow">Register</p>
      <h1>Create your account</h1>
      <?php if($err) echo '<p class="auth-err" role="alert">'.e($err).'</p>'; ?>
      <form method="post" class="auth-form" autocomplete="on"><?=csrf()?>
        <label for="name">Full name</label>
        <input id="name" name="name" autocomplete="name" value="<?=e($_POST['name']??'')?>" required autofocus>
        <label for="email">Email address</label>
        <input id="email" name="email" type="email" autocomplete="email" value="<?=e($_POST['email']??'')?>" required>
        <label for="password">Password</label>
        <div class="auth-pw"><input id="password" name="password" type="password" autocomplete="new-password" required oninput="var v=this.value,r=document.querySelectorAll('#rules li');r[0].className=v.length>=8?'ok':'';r[1].className=/[A-Z]/.test(v)?'ok':'';r[2].className=/\d/.test(v)?'ok':''"><button type="button" class="auth-show" onclick="var i=document.getElementById('password');var h=i.type==='password';i.type=h?'text':'password';this.textContent=h?'Hide':'Show'">Show</button></div>
        <ul class="auth-rules" id="rules"><li>8+ characters</li><li>One capital letter</li><li>One number</li></ul>
        <button class="auth-btn">Create account</button>
      </form>
      <p class="auth-alt">Already have an account? <a href="login.php">Sign in</a></p>
    <?php endif; ?>
    </div>
  </div>
</section>
<?php require 'includes/footer.php'; ?>