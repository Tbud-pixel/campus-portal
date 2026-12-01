<?php
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function normalize_gh_phone($raw){$d=preg_replace('/\D+/','',(string)$raw);
 if(strpos($d,'233')===0&&strlen($d)===12)return $d; if(strpos($d,'0')===0&&strlen($d)===10)return '233'.substr($d,1);
 if(strlen($d)===9)return '233'.$d; return null;}
function db_all($c,$sql,$t='',array $p=[]){$s=mysqli_prepare($c,$sql);if($t!=='')mysqli_stmt_bind_param($s,$t,...$p);mysqli_stmt_execute($s);$r=mysqli_fetch_all(mysqli_stmt_get_result($s),MYSQLI_ASSOC);mysqli_stmt_close($s);return $r;}
function db_one($c,$sql,$t='',array $p=[]){$r=db_all($c,$sql,$t,$p);return $r?$r[0]:null;}
function db_run($c,$sql,$t='',array $p=[]){$s=mysqli_prepare($c,$sql);if($t!=='')mysqli_stmt_bind_param($s,$t,...$p);mysqli_stmt_execute($s);$n=mysqli_stmt_affected_rows($s);mysqli_stmt_close($s);return $n;}
// SMS service lives in sms.php (optional module: the app still boots without it)
if(is_file(__DIR__.'/sms.php'))require_once __DIR__.'/sms.php';
