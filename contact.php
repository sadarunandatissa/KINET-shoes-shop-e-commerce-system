<?php $title='Contact — KINET'; $css='contact.css'; require 'includes/header.php';$ok=false;$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();
 if(empty($_POST['website'])&&filter_var($_POST['email'],FILTER_VALIDATE_EMAIL)&&trim($_POST['message'])){$pdo->prepare('INSERT INTO contact_messages(name,email,message) VALUES(?,?,?)')->execute([mb_substr($_POST['name'],0,100),$_POST['email'],mb_substr($_POST['message'],0,3000)]);$ok=true;}
 else $err='Please enter a valid email address and a message.';} ?>
<div class="cn">
  <header class="cn-head">
    <p class="cn-eyebrow">Contact</p>
    <h1>We'd love to hear from you.</h1>
    <p class="cn-lead">Questions about an order, sizing or our collection? Send us a message and we'll reply as soon as we can.</p>
  </header>

  <div class="cn-grid">
    <aside class="cn-info">
      <div><h3>Email</h3><a href="mailto:info@kinet.lk">info@kinet.lk</a></div>
      <div><h3>Telephone</h3><a href="tel:<?=e(preg_replace('/[^0-9+]/','',setting('store_phone')))?>"><?=e(setting('store_phone'))?></a></div>
      <div><h3>Address</h3><p><?=e(setting('store_address'))?></p></div>
      <div><h3>Follow</h3><p class="cn-social"><a href="#">Instagram</a><a href="#">Facebook</a><a href="#">TikTok</a></p></div>
      <div><h3>Quick help</h3><p><a href="page.php?p=faq">Frequently asked questions →</a></p><p><a href="track.php">Track your order →</a></p></div>
    </aside>

    <section class="cn-form-wrap">
      <?php if($ok): ?>
        <div class="cn-done"><p class="cn-eyebrow">Message sent</p><h2>Thank you.</h2><p>We've received your message and will get back to you shortly.</p><a class="cn-btn" href="shop.php">Continue shopping</a></div>
      <?php else: ?>
        <?php if($err) echo '<p class="cn-err" role="alert">'.e($err).'</p>'; ?>
        <form method="post" class="cn-form"><?=csrf()?>
          <input name="website" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">
          <label for="cn-name">Name</label>
          <input id="cn-name" name="name" autocomplete="name" value="<?=e($_POST['name']??'')?>" required>
          <label for="cn-email">Email address</label>
          <input id="cn-email" name="email" type="email" autocomplete="email" value="<?=e($_POST['email']??'')?>" required>
          <label for="cn-msg">Message</label>
          <textarea id="cn-msg" name="message" rows="6" maxlength="3000" required><?=e($_POST['message']??'')?></textarea>
          <button class="cn-btn">Send message</button>
        </form>
      <?php endif; ?>
    </section>
  </div>
</div>
<?php require 'includes/footer.php'; ?>