<?php require 'includes/config.php';$s=$pdo->prepare('SELECT * FROM categories WHERE slug=?');$s->execute([$_GET['slug']??'']);$c=$s->fetch();if(!$c){http_response_code(404);exit('Not found');}
$_GET['cat']=$c['id'];$banner=$c['name'];$bdesc='Explore our '.$c['name'].' collection.';$cats=$pdo->query('SELECT * FROM categories')->fetchAll();$title=$c['name'].' — KINET';include 'shop.php';
