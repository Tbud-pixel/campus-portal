<?php require 'header.php'; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){$ph=normalize_gh_phone($_POST['phone']);
 if(!$ph)$err='Invalid Ghana phone number.'; elseif(strlen($_POST['password'])<6)$err='Password needs 6+ characters.';
 elseif(db_one($conn,"SELECT 1 FROM users WHERE index_no=?",'s',[trim($_POST['index_no'])]))$err='Index number already registered.';
 else{$first=!db_one($conn,"SELECT 1 FROM users LIMIT 1"); // first account becomes Admin
  db_run($conn,"INSERT INTO users(full_name,index_no,phone,password_hash,role) VALUES(?,?,?,?,?)",'sssss',[trim($_POST['full_name']),trim($_POST['index_no']),$ph,password_hash($_POST['password'],PASSWORD_DEFAULT),$first?'Admin':'Student']);
  header('Location: login.php');exit;}}
?><h2>Register</h2><?php if($err)echo "<p class=bad>$err</p>"; ?><form method="post"><input name="full_name" placeholder="Full name" required><br><input name="index_no" placeholder="Index number" required><br><input name="phone" placeholder="Phone e.g. 0244123456" required><br><input type="password" name="password" placeholder="Password" required><br><button>Create account</button></form><p><a href="login.php">Back to login</a></p></main></body></html>
