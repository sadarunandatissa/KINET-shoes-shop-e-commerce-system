<?php $title=$title??'Shop — KINET'; $css='shop.css'; require 'includes/header.php';
$w=['p.is_published=1'];$a=[];
if(!empty($_GET['q'])){$w[]='p.name LIKE ?';$a[]='%'.$_GET['q'].'%';}
if(in_array($_GET['gender']??'',['men','women','kids','unisex'])){$w[]='p.gender=?';$a[]=$_GET['gender'];}
if(in_array($_GET['badge']??'',['New','Bestseller','Sale'])){$w[]='p.badge=?';$a[]=$_GET['badge'];}
if(!empty($_GET['cat'])){$w[]='p.category_id=?';$a[]=(int)$_GET['cat'];}
if(!empty($_GET['max'])){$w[]='COALESCE(p.sale_price,p.price)<=?';$a[]=(float)$_GET['max'];}
$ord=['new'=>'p.created_at DESC','low'=>'COALESCE(p.sale_price,p.price) ASC','high'=>'COALESCE(p.sale_price,p.price) DESC'][$_GET['sort']??'new']??'p.created_at DESC';
$s=$pdo->prepare('SELECT p.* FROM products p WHERE '.implode(' AND ',$w)." ORDER BY $ord");$s->execute($a);$rows=$s->fetchAll();
$cats=$pdo->query('SELECT * FROM categories')->fetchAll();
$gsel=in_array($_GET['gender']??'',['men','women','kids','unisex'])?$_GET['gender']:'';$csel=(int)($_GET['cat']??0);$sort=$_GET['sort']??'new';
$bsel=in_array($_GET['badge']??'',['New','Bestseller','Sale'])?$_GET['badge']:'';
parse_str($_SERVER['QUERY_STRING']??'',$qs);unset($qs['slug']);
$chips=[];foreach(['q'=>'Search','gender'=>'','cat'=>'','max'=>'Under','badge'=>''] as $k=>$lbl){if(!isset($qs[$k])||$qs[$k]==='')continue;$v=$qs[$k];
 if($k==='cat'){foreach($cats as $c)if($c['id']==$v)$v=$c['name'];}elseif($k==='max')$v='LKR '.number_format((float)$v);
 $chips[]=[ucfirst(trim($lbl.' '.$v)),'shop.php?'.http_build_query(array_diff_key($qs,[$k=>1]))];} ?>
<div class="sp">
  <header class="sp-head">
    <p class="sp-eyebrow">Collection</p>
    <h1><?=e($banner??'Shop all')?></h1>
    <?php if(!empty($bdesc)): ?><p class="sp-desc"><?=e($bdesc)?></p><?php endif; ?>
    <nav class="sp-pills" aria-label="Categories"><a href="shop.php" class="<?=!$csel?'on':''?>">All</a><?php foreach($cats as $c): ?><a href="category.php?slug=<?=e($c['slug'])?>" class="<?=$csel==$c['id']?'on':''?>"><?=e($c['name'])?></a><?php endforeach; ?></nav>
  </header>

  <input type="checkbox" id="sp-ft" class="sp-ft">
  <div class="sp-bar">
    <label for="sp-ft" class="sp-filter-btn">Filters</label>
    <span class="sp-count"><?=count($rows)?> product<?=count($rows)==1?'':'s'?></span>
    <label class="sp-sort">Sort by
      <select name="sort" form="sp-form" onchange="document.getElementById('sp-form').submit()">
        <option value="new" <?=$sort==='new'?'selected':''?>>Newest</option>
        <option value="low" <?=$sort==='low'?'selected':''?>>Price: low to high</option>
        <option value="high" <?=$sort==='high'?'selected':''?>>Price: high to low</option>
      </select>
    </label>
  </div>
  <?php if($chips): ?><div class="sp-chips"><?php foreach($chips as [$t,$u]): ?><a href="<?=e($u)?>"><?=e($t)?> ×</a><?php endforeach; ?><a class="sp-clear" href="shop.php">Clear all</a></div><?php endif; ?>

  <div class="sp-layout">
    <aside class="sp-side">
      <form id="sp-form" method="get" action="shop.php">
        <?php if($bsel): ?><input type="hidden" name="badge" value="<?=e($bsel)?>"><?php endif; ?>
        <div class="sp-group"><h3>Search</h3><input class="sp-input" name="q" placeholder="Search shoes" value="<?=e($_GET['q']??'')?>"></div>
        <div class="sp-group"><h3>Category</h3>
          <label class="sp-opt"><input type="radio" name="cat" value="" <?=!$csel?'checked':''?> onchange="this.form.submit()"><span>All categories</span></label>
          <?php foreach($cats as $c): ?><label class="sp-opt"><input type="radio" name="cat" value="<?=$c['id']?>" <?=$csel==$c['id']?'checked':''?> onchange="this.form.submit()"><span><?=e($c['name'])?></span></label><?php endforeach; ?>
        </div>
        <div class="sp-group"><h3>For</h3>
          <label class="sp-opt"><input type="radio" name="gender" value="" <?=!$gsel?'checked':''?> onchange="this.form.submit()"><span>Everyone</span></label>
          <?php foreach(['men','women','kids','unisex'] as $g): ?><label class="sp-opt"><input type="radio" name="gender" value="<?=$g?>" <?=$gsel===$g?'checked':''?> onchange="this.form.submit()"><span><?=ucfirst($g)?></span></label><?php endforeach; ?>
        </div>
        <div class="sp-group"><h3>Max price (LKR)</h3><input class="sp-input" name="max" type="number" min="0" placeholder="e.g. 20000" value="<?=e($_GET['max']??'')?>"></div>
        <button class="sp-apply">Apply filters</button>
      </form>
    </aside>

    <section class="sp-results">
      <?php if($rows): ?><div class="sp-grid"><?php foreach($rows as $p) include 'includes/card.php'; ?></div>
      <?php else: ?><div class="sp-empty"><h2>No products found.</h2><p>Try removing a filter or searching for something else.</p><a class="sp-apply" href="shop.php">Clear filters</a></div><?php endif; ?>
    </section>
  </div>
</div>
<?php require 'includes/footer.php'; ?>