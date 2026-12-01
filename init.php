<?php ob_start(); // buffer so redirects work after output
require_once __DIR__.'/config.php'; require_once __DIR__.'/functions.php'; session_start();
$public=in_array(basename($_SERVER['PHP_SELF']),['login.php','register.php']);
if(!$public&&empty($_SESSION['user'])){header('Location: login.php');exit;}
$u=$_SESSION['user']??null; $isAdmin=$u&&$u['role']==='Admin'; $isStaff=$u&&in_array($u['role'],['Admin','Lecturer'],true); ?>

