<?php $title='Shop — KINET'; require 'includes/header.php';
$w=['p.is_published=1'];$a=[];
if(!empty($_GET['q'])){$w[]='p.name LIKE ?';$a[]='%'.$_GET['q'].'%';}
if(in_array($_GET['gender']??'',['men','women','kids','unisex'])){$w[]='p.gender=?';$a[]=$_GET['gender'];}
if(in_array($_GET['badge']??'',['New','Bestseller','Sale'])){$w[]='p.badge=?';$a[]=$_GET['badge'];}
if(!empty($_GET['cat'])){$w[]='p.category_id=?';$a[]=(int)$_GET['cat'];}
if(!empty($_GET['max'])){$w[]='COALESCE(p.sale_price,p.price)<=?';$a[]=(float)$_GET['max'];}
$ord=['new'=>'p.created_at DESC','low'=>'COALESCE(p.sale_price,p.price) ASC','high'=>'COALESCE(p.sale_price,p.price) DESC'][$_GET['sort']??'new']??'p.created_at DESC';
$s=$pdo->prepare('SELECT p.* FROM products p WHERE '.implode(' AND ',$w)." ORDER BY $ord");$s->execute($a);$rows=$s->fetchAll();
$cats=$pdo->query('SELECT * FROM categories')->fetchAll(); ?>
<?php if(!empty($banner)): ?><div class="banner"><h1><?=e($banner)?></h1><p><?=e($bdesc??'')?></p><?php foreach($cats as $c2) echo '<a href="category.php?slug='.e($c2['slug']).'">'.e($c2['name']).'</a> · '; ?></div><?php endif; ?>
<div class="shop"><form class="filters" method="get"><h3>Filters</h3><input name="q" placeholder="Search" value="<?=e($_GET['q']??'')?>">
<select name="cat"><option value="">All categories</option><?php foreach($cats as $c): ?><option value="<?=$c['id']?>" <?=($_GET['cat']??'')==$c['id']?'selected':''?>><?=e($c['name'])?></option><?php endforeach; ?></select>
<select name="gender"><option value="">All</option><?php foreach(['men','women','kids','unisex'] as $g): ?><option <?=($_GET['gender']??'')==$g?'selected':''?>><?=$g?></option><?php endforeach; ?></select>
<input name="max" type="number" placeholder="Max price" value="<?=e($_GET['max']??'')?>">
<select name="sort"><option value="new">Newest</option><option value="low">Price: low</option><option value="high">Price: high</option></select><button class="btn">Apply</button></form>
<div class="grid"><?php foreach($rows as $p) include 'includes/card.php'; if(!$rows) echo '<p>No products found.</p>'; ?></div></div>
<?php require 'includes/footer.php'; ?>
