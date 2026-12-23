<?php require_once __DIR__.'/config.php'; $cc=array_sum($_SESSION['cart']??[]); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title??'KINET — Comfort in motion')?></title><link rel="stylesheet" href="<?=BASE_URL?>/assets/css/style.css"><?php if(!empty($css)) echo '<link rel="stylesheet" href="'.BASE_URL.'/assets/css/'.e($css).'">'; ?></head><body>
<div class="announce"><?=e(setting('announce','Free shipping over LKR 25,000'))?></div>
<nav class="nav"><a class="logo" href="<?=BASE_URL?>/index.php">KINET</a>
<div class="links"><a href="<?=BASE_URL?>/shop.php?gender=men">Men</a><a href="<?=BASE_URL?>/shop.php?gender=women">Women</a><a href="<?=BASE_URL?>/shop.php?gender=kids">Kids</a><a href="<?=BASE_URL?>/shop.php?gender=unisex">Unisex</a></div>
<form action="<?=BASE_URL?>/shop.php" class="search"><input name="q" placeholder="Search shoes" value="<?=e($_GET['q']??'')?>"></form>
<div class="icons"><?php if(user()): ?><a href="<?=BASE_URL?>/account.php">Account</a><a href="<?=BASE_URL?>/logout.php">Logout</a><?php else: ?><a href="<?=BASE_URL?>/login.php">Login</a><?php endif; ?><a href="<?=BASE_URL?>/wishlist.php">Wishlist</a><a href="<?=BASE_URL?>/cart.php">Cart (<?=$cc?>)</a></div></nav><main>