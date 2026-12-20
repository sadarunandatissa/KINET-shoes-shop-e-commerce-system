<?php require 'includes/header.php';require_role(['customer','admin','staff']);$uid=user()['id'];$tab=$_GET['tab']??'overview';$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$a=$_POST['act']??'';
 if($a==='profile'){$pdo->prepare('UPDATE users SET name=?,phone=? WHERE id=?')->execute([trim($_POST['name']),trim($_POST['phone']),$uid]);$_SESSION['user']['name']=trim($_POST['name']);$msg='Profile updated.';}
 if($a==='address'){$pdo->prepare('UPDATE users SET address=? WHERE id=?')->execute([trim($_POST['address']),$uid]);$msg='Address saved.';}
 if($a==='password'){$h=$pdo->prepare('SELECT password_hash FROM users WHERE id=?');$h->execute([$uid]);if(!password_verify($_POST['current'],$h->fetchColumn()))$msg='Current password is wrong.';elseif(!strong_pw($_POST['new']))$msg='Weak new password.';else{$pdo->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([password_hash($_POST['new'],PASSWORD_DEFAULT),$uid]);session_regenerate_id(true);$msg='Password changed.';}}
 if($a==='delete'){$pdo->prepare('UPDATE users SET delete_requested=1 WHERE id=?')->execute([$uid]);log_act('delete_request');$msg='Deletion request sent to our team.';}}
$u=$pdo->prepare('SELECT * FROM users WHERE id=?');$u->execute([$uid]);$u=$u->fetch();
$o=$pdo->prepare('SELECT ref,total,status,created_at FROM orders WHERE user_id=? ORDER BY id DESC');$o->execute([$uid]);$o=$o->fetchAll(); ?>
<h1>My Account</h1><p><a href="?tab=overview">Overview</a> · <a href="?tab=profile">Profile</a> · <a href="?tab=orders">Orders</a> · <a href="track.php">Track</a> · <a href="wishlist.php">Wishlist</a> · <a href="?tab=address">Addresses</a> · <a href="?tab=password">Password</a> · <a href="logout.php">Logout</a></p><?php if($msg) echo '<p class="ok">'.e($msg).'</p>'; ?>
<?php if($tab==='overview'): ?><p>Welcome, <?=e($u['name'])?> · <?=count($o)?> orders</p>
<?php elseif($tab==='profile'): ?><form method="post" class="form"><?=csrf()?><input type="hidden" name="act" value="profile"><input name="name" value="<?=e($u['name'])?>" required><input name="phone" value="<?=e($u['phone'])?>" placeholder="Phone"><button class="btn">Save</button></form>
<form method="post" class="form" onsubmit="return confirm('Request account deletion?')"><?=csrf()?><input type="hidden" name="act" value="delete"><button class="btn dark">Request account deletion</button></form>
<?php elseif($tab==='orders'): foreach($o as $r): ?><p><?=e($r['ref'])?> · <?=price($r['total'])?> · <?=e($r['status'])?> · <?=e($r['created_at'])?></p><?php endforeach;
elseif($tab==='address'): ?><form method="post" class="form"><?=csrf()?><input type="hidden" name="act" value="address"><textarea name="address"><?=e($u['address'])?></textarea><button class="btn">Save</button></form>
<?php else: ?><form method="post" class="form"><?=csrf()?><input type="hidden" name="act" value="password"><input type="password" name="current" placeholder="Current password" required><input type="password" name="new" placeholder="New password" required><button class="btn">Change</button></form><?php endif; ?>
<?php require 'includes/footer.php'; ?>
