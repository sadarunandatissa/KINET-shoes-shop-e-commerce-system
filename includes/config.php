<?php
const DB_HOST='localhost',DB_NAME='kinet',DB_USER='root',DB_PASS='';
$baseDir=str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME']??'/'));
if(basename($baseDir)==='admin')$baseDir=dirname($baseDir);
define('BASE_URL',rtrim($baseDir,'/'));
const PAYHERE_ID='1200000'; const PAYHERE_SECRET='CHANGE_ME'; const PAYHERE_URL='https://sandbox.payhere.lk/pay/checkout'; const DELIVERY_FEE=450; const FREE_SHIP_OVER=25000;
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
session_start();
if(isset($_SESSION['last'])&&time()-$_SESSION['last']>1800){session_unset();session_destroy();session_start();}
$_SESSION['last']=time();
$pdo=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function csrf(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';}
function check_csrf(){if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(403);exit('Invalid request');}}
function price($n){return 'LKR '.number_format($n,2);}
function user(){return $_SESSION['user']??null;}
function require_role(array $roles){if(!user()||!in_array(user()['role'],$roles)){header('Location: '.BASE_URL.'/login.php');exit;}}
function log_act($a,$d=''){global $pdo;$pdo->prepare('INSERT INTO activity_logs(user_id,action,detail,ip) VALUES(?,?,?,?)')->execute([user()['id']??null,$a,$d,$_SERVER['REMOTE_ADDR']??'']);}
function cart_items(){global $pdo;$out=[];foreach($_SESSION['cart']??[] as $k=>$qty){[$id,$size]=explode(':',$k);$s=$pdo->prepare('SELECT p.*,ps.stock FROM products p JOIN product_sizes ps ON ps.product_id=p.id AND ps.size=? WHERE p.id=? AND p.is_published=1');$s->execute([$size,$id]);if($p=$s->fetch()){$p['size']=$size;$p['qty']=min($qty,$p['stock']);$p['unit']=$p['sale_price']??$p['price'];$p['key']=$k;$out[]=$p;}}return $out;}

if(!empty($_SESSION['user'])){$q=$pdo->prepare('SELECT status,role,permissions FROM users WHERE id=?');$q->execute([$_SESSION['user']['id']]);$r=$q->fetch();if(!$r||$r['status']!=='active'){session_unset();session_destroy();session_start();}else{$_SESSION['user']['role']=$r['role'];$_SESSION['user']['perms']=$r['permissions'];}}
function can($p){$u=user();if(!$u)return false;if($u['role']==='admin')return true;return $u['role']==='staff'&&$p!=='admin'&&in_array($p,explode(',',$u['perms']??''));}
function strong_pw($p){return strlen($p)>=8&&preg_match('/[A-Z]/',$p)&&preg_match('/\d/',$p);}
function site_url($p){return (!empty($_SERVER['HTTPS'])?'https':'http').'://'.$_SERVER['HTTP_HOST'].BASE_URL.'/'.$p;}
function send_mail($to,$sub,$body){@mail($to,$sub,$body,'From: no-reply@kinet.lk');@file_put_contents(__DIR__.'/../storage/mail.log',date('c')."\nTO: $to\n$sub\n$body\n\n",FILE_APPEND);}
function setting($k,$d=''){global $pdo;static $c=null;if($c===null){try{$c=$pdo->query('SELECT k,v FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);}catch(Exception $x){$c=[];}}return $c[$k]??$d;}
function coupon_discount($sub){global $pdo;$c=$_SESSION['coupon']??null;if(!$c)return 0;$s=$pdo->prepare('SELECT * FROM coupons WHERE code=? AND active=1 AND (expires IS NULL OR expires>=CURDATE()) AND min_total<=?');$s->execute([$c,$sub]);$r=$s->fetch();if(!$r){unset($_SESSION['coupon']);return 0;}return min($sub,$r['type']==='percent'?round($sub*$r['value']/100,2):(float)$r['value']);}
function cart_totals($items){$sub=array_sum(array_map(fn($i)=>$i['unit']*$i['qty'],$items));$d=coupon_discount($sub);$net=$sub-$d;$fee=($sub==0||$net>=FREE_SHIP_OVER)?0:DELIVERY_FEE;return [$sub,$fee,$net+$fee,$d];}
function save_upload($f){if($f['error']!==UPLOAD_ERR_OK||$f['size']>2097152)return null;$m=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$m]??null;if(!$ext||!@getimagesize($f['tmp_name']))return null;$n=bin2hex(random_bytes(12)).'.'.$ext;move_uploaded_file($f['tmp_name'],__DIR__.'/../uploads/'.$n);return $n;}
function slugify($n){return strtolower(trim(preg_replace('/[^a-z0-9]+/i','-',$n),'-'));}
