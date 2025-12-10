<?php
// Quick login and redirect
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';
$_SESSION['user_role'] = 'admin';
$_SESSION['full_name'] = 'Admin User';
$_SESSION['login_time'] = time();

header('Location: /dashboard');
exit;
