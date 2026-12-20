<?php require 'includes/config.php';log_act('logout');session_unset();session_destroy();header('Location: index.php');
