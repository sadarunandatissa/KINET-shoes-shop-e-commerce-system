<?php
const DB_HOST='localhost',DB_NAME='kinet',DB_USER='root',DB_PASS='';
const BASE_URL='/kinet'; const DELIVERY_FEE=450; const FREE_SHIP_OVER=25000;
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
function cart_totals($items){$sub=array_sum(array_map(fn($i)=>$i['unit']*$i['qty'],$items));$fee=($sub==0||$sub>=FREE_SHIP_OVER)?0:DELIVERY_FEE;return [$sub,$fee,$sub+$fee];}
