<?php require 'header.php'; if(!$isAdmin){http_response_code(403);exit('Admins only');}
ensure_sms_table($conn); $rows=db_all($conn,"SELECT * FROM sms_log ORDER BY sms_id DESC LIMIT 100");
?><h2>SMS Log</h2><p>Last 100 messages. Mode: <b><?=e($cfg['sms'])?></b> (<?=$cfg['sms']==='arkesel'?'real SMS':'demo: saved only, not sent'?>)</p>
<table><tr><th>Time</th><th>Phone</th><th>Message</th><th>Mode</th></tr><?php foreach($rows as $r){ ?><tr><td><?=e($r['sent_at'])?></td><td><?=e($r['phone'])?></td><td><?=e($r['message'])?></td><td><?=e($r['provider'])?></td></tr><?php } if(!$rows)echo '<tr><td colspan=4>No messages yet. Buy a handout to generate one.</td></tr>'; ?></table></main></body></html>
