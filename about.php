<?php $title='About — KINET'; $css='about.css'; require 'includes/header.php';
$img=fn($f)=>file_exists(__DIR__.'/assets/img/'.$f)?BASE_URL.'/assets/img/'.$f:null;
$story=$img('about-story.jpg');$craft=$img('about-craft.jpg'); ?>
<div class="ab">

<section class="ab-hero full">
  <p class="ab-eyebrow">About us</p>
  <h1>Comfort,<br>in motion.</h1>
  <p class="ab-lead">Footwear designed with restraint — nothing extra, everything essential.</p>
</section>

<section class="ab-split reveal">
  <div class="ab-media"<?=$story?' style="background-image:url(\''.e($story).'\')"':''?>><?php if(!$story): ?><span>K</span><?php endif; ?></div>
  <div class="ab-text">
    <p class="ab-eyebrow">Our story</p>
    <h2>Great footwear should feel as good as it looks.</h2>
    <p>KINET began with a simple belief: the shoes you wear every day deserve the same care as the things you treasure most. We set out to build a brand where comfort is never traded for style, and style never shouts.</p>
    <p>Every pair is shaped by one question — will it feel effortless from the first step to the last of the day?</p>
  </div>
</section>

<section class="ab-quote full reveal">
  <p class="ab-eyebrow">Philosophy</p>
  <blockquote>Modern minimalist luxury — nothing extra, everything essential.</blockquote>
</section>

<section class="ab-mv reveal">
  <div><p class="ab-eyebrow">Mission</p><h3>Comfort in motion for every step.</h3><p>To make footwear that supports the way people really live — walking, working, running and resting — without compromise on craft or design.</p></div>
  <div><p class="ab-eyebrow">Vision</p><h3>Sri Lanka's most trusted premium footwear brand.</h3><p>A name people choose with confidence, season after season, because every pair keeps its promise.</p></div>
</section>

<section class="ab-split rev reveal">
  <div class="ab-text">
    <p class="ab-eyebrow">Our commitment</p>
    <h2>Comfort and quality, without exception.</h2>
    <ul class="ab-list">
      <li><strong>Premium materials</strong><span>Carefully sourced leathers, textiles and soles chosen for feel and longevity.</span></li>
      <li><strong>Rigorous quality checks</strong><span>Each pair is inspected before it leaves us.</span></li>
      <li><strong>Durable design</strong><span>Built to hold its shape and comfort long after the first wear.</span></li>
    </ul>
  </div>
  <div class="ab-media"<?=$craft?' style="background-image:url(\''.e($craft).'\')"':''?>><?php if(!$craft): ?><span>K</span><?php endif; ?></div>
</section>

<section class="ab-cta full reveal">
  <h2>Find your pair.</h2>
  <a class="ab-btn" href="shop.php">Shop the collection</a>
</section>

</div>
<?php require 'includes/footer.php'; ?>