<?php
// Copy keys into config.local.php to override. sms: 'log' (demo) or 'arkesel' (real).
$cfg = (file_exists(__DIR__.'/config.local.php') ? require __DIR__.'/config.local.php' : []) + ['host'=>'localhost','user'=>'root','pass'=>'','db'=>'campus_portal','port'=>3306,'sms'=>'log','sms_key'=>'','sender'=>'CampusHub','momo_number'=>'0240000000','momo_name'=>'CampusHub Store'];
$conn = mysqli_connect($cfg['host'],$cfg['user'],$cfg['pass'],$cfg['db'],$cfg['port']) or die('Database connection failed');
try{if(!mysqli_set_charset($conn,'utf8mb4'))mysqli_set_charset($conn,'utf8');}catch(Throwable $e){mysqli_set_charset($conn,'utf8');}
