<?php if(!defined('KC_CSS')){define('KC_CSS',1);echo '<link rel="stylesheet" href="'.BASE_URL.'/assets/css/card.css">';}
$kc_sale=!empty($p['sale_price'])&&$p['price']>0; $kc_off=$kc_sale?round((1-$p['sale_price']/$p['price'])*100):0; ?>
<a class="kc" href="<?=BASE_URL?>/product.php?id=<?=(int)$p['id']?>">
  <div class="kc-img">
    <?php if(!empty($p['image'])): ?><img src="<?=BASE_URL?>/uploads/<?=e($p['image'])?>" alt="<?=e($p['name'])?>" loading="lazy"><?php else: ?><span class="kc-mono">K</span><?php endif; ?>
    <?php if(!empty($p['badge'])): ?><span class="kc-badge"><?=e($p['badge'])?></span><?php endif; ?>
    <?php if($kc_off>0): ?><span class="kc-off">−<?=$kc_off?>%</span><?php endif; ?>
    <span class="kc-view">View product</span>
  </div>
  <div class="kc-info">
    <h3><?=e($p['name'])?></h3>
    <?php if(!empty($p['color'])): ?><span class="kc-color"><?=e($p['color'])?></span><?php endif; ?>
    <p class="kc-price"><?php if($kc_sale): ?><span class="kc-now"><?=price($p['sale_price'])?></span><s><?=price($p['price'])?></s><?php else: ?><span class="kc-now"><?=price($p['price'])?></span><?php endif; ?></p>
  </div>
</a>