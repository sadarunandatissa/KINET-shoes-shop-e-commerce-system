<?php require '../includes/admin.php';admin_guard('products');
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$n=trim($_POST['name']??'');
 if(isset($_POST['add'])&&$n){try{$pdo->prepare('INSERT INTO categories(name,slug) VALUES(?,?)')->execute([$n,slugify($n)]);log_act('categories add',$n);}catch(PDOException $x){flash('Already exists.');}flash('Added.');}
 if(isset($_POST['rename'])&&$n){$pdo->prepare('UPDATE categories SET name=? WHERE id=?')->execute([$n,(int)$_POST['id']]);log_act('categories rename',$n);flash('Renamed.');}
 if(isset($_POST['del'])){$c=$pdo->prepare('SELECT COUNT(*) FROM products WHERE category_id=?');$c->execute([(int)$_POST['id']]);if($c->fetchColumn())flash('Cannot delete: products use it.');$pdo->prepare('DELETE FROM categories WHERE id=?')->execute([(int)$_POST['id']]);log_act('categories delete',$_POST['id']);flash('Deleted.');}}
admin_head(ucfirst('categories')); ?>
<form method="post" class="row"><?=csrf()?><input name="name" placeholder="New name" required><button name="add" value="1" class="btn">Add</button></form>
<?php foreach($pdo->query('SELECT * FROM categories ORDER BY name') as $r): ?><form method="post" class="row"><?=csrf()?><input type="hidden" name="id" value="<?=$r['id']?>"><input name="name" value="<?=e($r['name'])?>"><button name="rename" value="1" class="btn">Rename</button><button name="del" value="1" class="btn dark" onclick="return confirm('Delete?')">Delete</button></form><?php endforeach; admin_end(); ?>
