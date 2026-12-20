<?php // CLI only: php create_admin.php "Name" email password
if(PHP_SAPI!=='cli')exit;require '../includes/config.php';
$pdo->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'admin')")->execute([$argv[1],$argv[2],password_hash($argv[3],PASSWORD_DEFAULT)]);echo "Admin created\n";
