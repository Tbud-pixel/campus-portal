<?php require 'header.php'; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){$r=db_one($conn,"SELECT * FROM users WHERE index_no=?",'s',[trim($_POST['index_no'])]);
 if($r&&password_verify($_POST['password'],$r['password_hash'])){session_regenerate_id(true);unset($r['password_hash']);$_SESSION['user']=$r;header('Location: index.php');exit;} $err='Wrong index number or password.';}
?><h2>Login</h2><?php if($err)echo "<p class=bad>$err</p>"; ?><form method="post"><input name="index_no" placeholder="Index number" required><br><input type="password" name="password" placeholder="Password" required><br><button>Login</button></form><p>New student? <a href="register.php">Register</a></p></main></body></html>
