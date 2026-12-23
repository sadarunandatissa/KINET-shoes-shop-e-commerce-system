<?php require_once __DIR__.'/config.php'; $cc=array_sum($_SESSION['cart']??[]); $q=e($_GET['q']??''); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title??'KINET — Comfort in motion')?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Inter:wght@300;400;500&display=swap">
<link rel="stylesheet" href="<?=BASE_URL?>/assets/css/style.css">
<link rel="stylesheet" href="<?=BASE_URL?>/assets/css/header.css"><?php if(!empty($css)) echo '<link rel="stylesheet" href="'.BASE_URL.'/assets/css/'.e($css).'">'; ?></head><body>
<div class="sh-announce"><?=e(setting('announce','Free shipping over LKR 25,000'))?></div>
<header class="site-header"><div class="sh-bar">
  <input type="checkbox" id="sh-toggle" class="sh-toggle" aria-hidden="true">
  <label for="sh-toggle" class="sh-burger" aria-label="Toggle menu"><span></span></label>

  <nav class="sh-links" aria-label="Main">
    <a href="<?=BASE_URL?>/shop.php?gender=men">Men</a>
    <a href="<?=BASE_URL?>/shop.php?gender=women">Women</a>
    <a href="<?=BASE_URL?>/shop.php?gender=kids">Kids</a>
    <a href="<?=BASE_URL?>/shop.php?gender=unisex">Unisex</a>
    <a href="<?=BASE_URL?>/new-arrivals.php">New</a>
    <a href="<?=BASE_URL?>/sale.php" class="sh-sale">Sale</a>
    <div class="sh-mobile">
      <form action="<?=BASE_URL?>/shop.php" class="sh-search-m"><input name="q" placeholder="Search shoes" value="<?=$q?>" aria-label="Search"></form>
      <?php if(user()): ?><a href="<?=BASE_URL?>/account.php">My Account</a><a href="<?=BASE_URL?>/logout.php">Logout</a><?php else: ?><a href="<?=BASE_URL?>/login.php">Login / Register</a><?php endif; ?>
      <a href="<?=BASE_URL?>/wishlist.php">Wishlist</a><a href="<?=BASE_URL?>/track.php">Track Order</a>
    </div>
  </nav>

  <a class="sh-logo" href="<?=BASE_URL?>/index.php">KINET</a>

  <div class="sh-icons">
    <form action="<?=BASE_URL?>/shop.php" class="sh-search"><input name="q" placeholder="Search" value="<?=$q?>" aria-label="Search shoes"></form>
    <?php if(user()): ?><a class="sh-hide-m" href="<?=BASE_URL?>/account.php">Account</a><?php else: ?><a class="sh-hide-m" href="<?=BASE_URL?>/login.php">Login</a><?php endif; ?>
    <a class="sh-hide-m" href="<?=BASE_URL?>/wishlist.php">Wishlist</a>
    <a class="sh-cart" href="<?=BASE_URL?>/cart.php">Cart<?php if($cc>0): ?><span class="sh-count"><?=$cc?></span><?php endif; ?></a>
  </div>
</div></header><main>