<?php require 'includes/header.php';
$new=$pdo->query('SELECT * FROM products WHERE is_published=1 ORDER BY created_at DESC LIMIT 4')->fetchAll();
$best=$pdo->query("SELECT * FROM products WHERE is_published=1 AND badge='Bestseller' LIMIT 4")->fetchAll(); ?>
<section class="hero"><h1>Comfort in motion</h1><p>Modern minimalist footwear, made to move.</p><a class="btn" href="shop.php">Shop now</a></section>
<h2>New Arrivals</h2><div class="grid"><?php foreach($new as $p) include 'includes/card.php'; ?></div>
<h2>Best Sellers</h2><div class="grid"><?php foreach($best as $p) include 'includes/card.php'; ?></div>
<section class="why"><h2>Why KINET</h2><p>Comfort · Quality · Durability · Style</p></section>
<section class="why"><h2>Newsletter</h2><form><input type="email" placeholder="Your email" required><button class="btn">Subscribe</button></form></section>
<?php require 'includes/footer.php'; ?>
