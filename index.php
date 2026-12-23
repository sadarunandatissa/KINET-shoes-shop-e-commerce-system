<?php require 'includes/header.php';

$new=$pdo->query('SELECT * FROM products WHERE is_published=1 ORDER BY created_at DESC LIMIT 4')->fetchAll();
$best=$pdo->query("SELECT * FROM products WHERE is_published=1 AND badge='Bestseller' LIMIT 4")->fetchAll();
$cats=$pdo->query('SELECT * FROM categories LIMIT 6')->fetchAll();
$rev=$pdo->query("SELECT r.rating,r.comment,u.name FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.status='approved' ORDER BY r.id DESC LIMIT 3")->fetchAll(); ?>
<link rel="stylesheet" href="assets/css/style.css">
<section class="hero"><h1><?=e(setting('hero_title','Comfort in motion'))?></h1><p><?=e(setting('hero_text'))?></p><a class="btn" href="shop.php">Shop now</a></section>
// shop by category
<h2>Shop by Category</h2><div class="grid"><?php foreach($cats as $c): ?><a class="card" href="category.php?slug=<?=e($c['slug'])?>"><h3><?=e($c['name'])?></h3></a><?php endforeach; ?></div>
<h2>New Arrivals</h2><div class="grid"><?php foreach($new as $p) include 'includes/card.php'; ?></div>
<h2>Best Sellers</h2><div class="grid"><?php foreach($best as $p) include 'includes/card.php'; ?></div>
<section class="banner"><h2><?=e(setting('promo_text'))?></h2><a class="btn dark" href="sale.php">Shop Sale</a></section>
<section class="why"><h2>Why KINET</h2><p>Comfort · Quality · Durability · Style</p></section>
<?php if($rev): ?><h2>Customer Reviews</h2><div class="grid"><?php foreach($rev as $r): ?><div class="card"><span class="stars"><?=str_repeat('★',$r['rating'])?></span><p><?=e($r['comment'])?></p><small>— <?=e($r['name'])?></small></div><?php endforeach; ?></div><?php endif; ?>
<section class="why"><h2>Newsletter</h2><form><input type="email" placeholder="Your email" required><button class="btn">Subscribe</button></form></section>
<?php require 'includes/footer.php'; ?>
