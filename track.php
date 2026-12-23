<?php $title='Track Order — KINET'; $css='track.css'; require 'includes/header.php';$o=null;$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$s=$pdo->prepare('SELECT ref,status,created_at FROM orders WHERE ref=? AND (email=? OR phone=?)');$s->execute([trim($_POST['ref']),trim($_POST['contact']),trim($_POST['contact'])]);$o=$s->fetch();$msg=$o?'':'No matching order.';}
$steps=['pending'=>['Order placed','We\'ve received your order.'],'processing'=>['Processing','Your order is being prepared.'],'shipped'=>['Shipped','Your order is on its way.'],'completed'=>['Delivered','Your order has been completed.']];
$cur=$o?array_search($o['status'],array_keys($steps)):false; ?>
<div class="tk">
  <header class="tk-head">
    <p class="tk-eyebrow">Order tracking</p>
    <h1>Where is my order?</h1>
    <p class="tk-lead">Enter your order ID and the email or phone number you used at checkout.</p>
  </header>

  <form method="post" class="tk-form"><?=csrf()?>
    <div><label for="tk-ref">Order ID</label><input id="tk-ref" name="ref" placeholder="e.g. KN1A2B3C4D" value="<?=e($_POST['ref']??'')?>" required autofocus></div>
    <div><label for="tk-contact">Email or phone</label><input id="tk-contact" name="contact" value="<?=e($_POST['contact']??'')?>" required></div>
    <button class="tk-btn">Track order</button>
  </form>

  <?php if($msg): ?><p class="tk-err" role="alert"><?=e($msg)?> Please check your details and try again.</p><?php endif; ?>

  <?php if($o): ?>
  <section class="tk-result" aria-live="polite">
    <div class="tk-top">
      <div><p class="tk-eyebrow">Order</p><h2><?=e($o['ref'])?></h2></div>
      <div><p class="tk-eyebrow">Placed on</p><p class="tk-date"><?=e(date('j F Y',strtotime($o['created_at'])))?></p></div>
      <div><p class="tk-eyebrow">Status</p><p class="tk-status <?=e($o['status'])?>"><?=e(ucfirst($o['status']))?></p></div>
    </div>
    <?php if($o['status']==='cancelled'): ?>
      <p class="tk-cancel">This order has been cancelled. If you think this is a mistake, please <a href="contact.php">contact us</a>.</p>
    <?php else: ?>
      <ol class="tk-steps">
        <?php $n=0;foreach($steps as $k=>[$t,$d]): $cls=$n<$cur?'done':($n===$cur?'now':''); ?>
          <li class="<?=$cls?>"><span class="tk-dot"></span><div><strong><?=e($t)?></strong><p><?=e($d)?></p></div></li>
        <?php $n++;endforeach; ?>
      </ol>
    <?php endif; ?>
    <p class="tk-help">Need help? <a href="contact.php">Contact us</a> or read our <a href="page.php?p=shipping">shipping policy</a>.</p>
  </section>
  <?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>