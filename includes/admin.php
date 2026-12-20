<?php require_once __DIR__.'/config.php'; require_once __DIR__.'/totp.php';
function admin_guard($perm=''){require_role(['admin','staff']);if(empty($_SESSION['mfa_ok'])){header('Location: '.BASE_URL.'/admin/mfa.php');exit;}if($perm&&!can($perm)){http_response_code(403);exit('Forbidden');}}
function admin_head($title){$n=['index.php'=>['Dashboard',''],'products.php'=>['Products','products'],'categories.php'=>['Categories','products'],'brands.php'=>['Brands','products'],'inventory.php'=>['Inventory','inventory'],'orders.php'=>['Orders','orders'],'customers.php'=>['Customers','customers'],'staff.php'=>['Staff','admin'],'reviews.php'=>['Reviews','reviews'],'coupons.php'=>['Coupons','coupons'],'homepage.php'=>['Homepage','admin'],'payments.php'=>['Payments','admin'],'reports.php'=>['Reports','reports'],'settings.php'=>['Settings','admin'],'logs.php'=>['Logs','admin'],'profile.php'=>['Profile','']];
echo '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' — KINET Admin</title><link rel="stylesheet" href="'.BASE_URL.'/assets/css/style.css"></head><body><nav class="nav admin">';
foreach($n as $f=>[$l,$p])if(!$p||can($p))echo '<a href="'.$f.'">'.$l.'</a>';
echo '<a href="../logout.php">Logout</a></nav><main><h1>'.e($title).'</h1>';
if(!empty($_SESSION['flash'])){echo '<p class="ok">'.e($_SESSION['flash']).'</p>';unset($_SESSION['flash']);}}
function admin_page($perm,$title){admin_guard($perm);admin_head($title);}
function admin_end(){echo '</main></body></html>';}
function confirm_pw(){global $pdo;$s=$pdo->prepare('SELECT password_hash FROM users WHERE id=?');$s->execute([user()['id']]);return password_verify($_POST['confirm_pw']??'',(string)$s->fetchColumn());}
function flash($m,$to=''){$_SESSION['flash']=$m;header('Location: '.($to?:basename($_SERVER['PHP_SELF'])));exit;}
