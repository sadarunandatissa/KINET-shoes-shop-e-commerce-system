<?php require '../includes/admin.php';admin_page('admin','Activity logs & login history');
foreach($pdo->query('SELECT a.*,u.name FROM activity_logs a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.id DESC LIMIT 150') as $r) echo '<p>'.e($r['created_at']).' · '.e($r['name']).' · '.e($r['action']).' '.e($r['detail']).' · '.e($r['ip']).'</p>';
echo '<h2>Login history</h2>';foreach($pdo->query('SELECT * FROM login_history ORDER BY id DESC LIMIT 100') as $r) echo '<p>'.e($r['created_at']).' · '.e($r['email']).' · '.e($r['ip']).' · '.($r['success']?'OK':'<b>FAILED</b>').'</p>'; admin_end(); ?>
