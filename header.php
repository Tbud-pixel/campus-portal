<?php require_once __DIR__.'/init.php'; ?>
<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>CampusHub</title>
<style>:root{--g:#1b7a3d;--gd:#125a2c;--gl:#e8f5ec}*{box-sizing:border-box}body{margin:0;font-family:Arial,sans-serif;background:#fff;color:#1d2b22}
nav{background:var(--g);padding:10px 16px;display:flex;flex-wrap:wrap;gap:14px;align-items:center}nav b{color:#fff;margin-right:auto}nav a{color:#fff;text-decoration:none;font-size:14px}
main{max-width:900px;margin:0 auto;padding:16px}h2{color:var(--gd)}table{width:100%;border-collapse:collapse;margin:10px 0}th{background:var(--g);color:#fff;text-align:left}
th,td{padding:8px;border-bottom:1px solid #d5e6da;font-size:14px}input,select,textarea{padding:8px;margin:4px 0;width:100%;max-width:340px;border:1px solid #9cc9aa;border-radius:6px}
button,.btn{background:var(--g);color:#fff;border:0;padding:8px 14px;border-radius:6px;cursor:pointer;text-decoration:none;font-size:14px}.box{background:var(--gl);padding:12px;border-radius:8px;margin:10px 0}
.btn{display:inline-block;margin:4px 0}.ok{color:var(--g);font-weight:bold}.bad{color:#b3261e}</style></head><body>
<nav><b>🎓 CampusHub</b><?php if($u){ ?><a href="index.php">Home</a><a href="handouts.php">Handouts</a><a href="past_questions.php">Past Questions</a><a href="lecturers.php">Lecturers</a><?php if($isAdmin){ ?><a href="admin.php">Admin</a><a href="payments.php">Payments</a><a href="sms_log.php">SMS Log</a><?php } ?><a href="logout.php">Logout (<?=e($u['full_name'])?>)</a><?php } ?></nav><main>
