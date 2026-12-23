<?php $css='home.css'; require 'includes/header.php';
$new=$pdo->query('SELECT * FROM products WHERE is_published=1 ORDER BY created_at DESC LIMIT 4')->fetchAll();
$best=$pdo->query("SELECT * FROM products WHERE is_published=1 AND badge='Bestseller' LIMIT 4")->fetchAll();
$cats=$pdo->query('SELECT * FROM categories LIMIT 6')->fetchAll();
$rev=$pdo->query("SELECT r.rating,r.comment,u.name FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.status='approved' ORDER BY r.id DESC LIMIT 3")->fetchAll(); ?>
<div class="home">

<section class="hero full">
  <p class="eyebrow">The new collection</p>
  <h1><?=e(setting('hero_title','Comfort in motion'))?></h1>
  <p class="lead"><?=e(setting('hero_text','Modern minimalist footwear, made to move.'))?></p>
  <div class="hero-cta"><a class="btn-ghost" href="shop.php">Shop the collection</a><a class="link" href="new-arrivals.php">New arrivals →</a></div>
</section>

<section class="section reveal">
  <header class="sec-head"><span class="eyebrow">Browse</span><h2>Shop by Category</h2></header>
  <div class="cats"><?php foreach($cats as $i=>$c): ?>
    <a class="cat" href="category.php?slug=<?=e($c['slug'])?>"><span class="num"><?=str_pad($i+1,2,'0',STR_PAD_LEFT)?></span><span class="name"><?=e($c['name'])?></span><span class="arrow">→</span></a>
  <?php endforeach; ?></div>
</section>

<section class="section reveal">
  <header class="sec-head"><span class="eyebrow">Just landed</span><h2>New Arrivals</h2><a class="link" href="new-arrivals.php">View all</a></header>
  <div class="grid"><?php foreach($new as $p) include 'includes/card.php'; ?></div>
</section>

<section class="promo full reveal">
  <span class="eyebrow">Limited time</span>
  <h2><?=e(setting('promo_text'))?></h2>
  <a class="btn-ghost dark" href="sale.php">Shop the sale</a>
</section>

<section class="section reveal">
  <header class="sec-head"><span class="eyebrow">Most loved</span><h2>Best Sellers</h2><a class="link" href="best-sellers.php">View all</a></header>
  <div class="grid"><?php foreach($best as $p) include 'includes/card.php'; ?></div>
</section>

<section class="why full reveal">
  <header class="sec-head center"><span class="eyebrow">Why KINET</span><h2>Designed around the way you move</h2></header>
  <div class="pillars">
    <div><h3>Comfort</h3><p>Cushioned, considered, and wearable from morning to night.</p></div>
    <div><h3>Quality</h3><p>Premium materials, inspected by hand before they reach you.</p></div>
    <div><h3>Durability</h3><p>Built to last through seasons, not just a single one.</p></div>
    <div><h3>Style</h3><p>Quiet, timeless lines that work with everything you own.</p></div>
  </div>
</section>

<?php if($rev): ?><section class="section reveal">
  <header class="sec-head center"><span class="eyebrow">Testimonials</span><h2>Customer Reviews</h2></header>
  <div class="quotes"><?php foreach($rev as $r): ?>
    <figure><span class="stars"><?=str_repeat('★',(int)$r['rating'])?></span><blockquote><?=e($r['comment'])?></blockquote><figcaption>— <?=e($r['name'])?></figcaption></figure>
  <?php endforeach; ?></div>
</section><?php endif; ?>

<section class="news full reveal">
  <h2>Join the KINET list</h2><p>Early access to new collections and private offers.</p>
  <form id="newsletter"><input type="email" placeholder="Your email address" required aria-label="Email"><button>Subscribe</button></form>
  <p id="news-msg" class="news-msg" hidden>Thank you — you're on the list.</p>
</section>

</div>
<?php require 'includes/footer.php'; ?>