</main>
<link rel="stylesheet" href="<?=BASE_URL?>/assets/css/footer.css">
<footer class="site-footer">
  <div class="sf-inner">
    <div class="sf-brand">
      <a class="sf-logo" href="<?=BASE_URL?>/index.php">KINET</a>
      <p class="sf-tag">Comfort in motion.</p>
      <p class="sf-contact"><?=e(setting('store_address'))?><br><?=e(setting('store_phone'))?></p>
      <div class="sf-social">
        <a href="#" aria-label="Instagram">Instagram</a>
        <a href="#" aria-label="Facebook">Facebook</a>
        <a href="#" aria-label="TikTok">TikTok</a>
      </div>
    </div>
    <nav class="sf-col" aria-label="Shop">
      <h4>Shop</h4>
      <a href="<?=BASE_URL?>/shop.php?gender=men">Men</a>
      <a href="<?=BASE_URL?>/shop.php?gender=women">Women</a>
      <a href="<?=BASE_URL?>/shop.php?gender=kids">Kids</a>
      <a href="<?=BASE_URL?>/new-arrivals.php">New Arrivals</a>
      <a href="<?=BASE_URL?>/best-sellers.php">Best Sellers</a>
      <a href="<?=BASE_URL?>/sale.php">Sale</a>
    </nav>
    <nav class="sf-col" aria-label="Help">
      <h4>Help</h4>
      <a href="<?=BASE_URL?>/track.php">Track Order</a>
      <a href="<?=BASE_URL?>/page.php?p=size-guide">Size Guide</a>
      <a href="<?=BASE_URL?>/page.php?p=shipping">Shipping</a>
      <a href="<?=BASE_URL?>/page.php?p=returns">Returns</a>
      <a href="<?=BASE_URL?>/page.php?p=faq">FAQ</a>
    </nav>
    <nav class="sf-col" aria-label="Company">
      <h4>Company</h4>
      <a href="<?=BASE_URL?>/about.php">About Us</a>
      <a href="<?=BASE_URL?>/contact.php">Contact</a>
      <a href="<?=BASE_URL?>/page.php?p=privacy">Privacy Policy</a>
      <a href="<?=BASE_URL?>/page.php?p=terms">Terms &amp; Conditions</a>
    </nav>
  </div>
  <div class="sf-bottom">
    <span>&copy; <?=date('Y')?> KINET. All rights reserved.</span>
    <span>Developed by <strong>Bytecraft Solutions</strong></span>
  </div>
</footer>
<script src="<?=BASE_URL?>/assets/js/app.js"></script>
</body></html>