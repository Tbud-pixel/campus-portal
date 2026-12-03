<?php require 'header.php'; if(!$isAdmin){http_response_code(403);exit('Admins only');} $msg=''; $act=$_POST['act']??''; $pid=(int)($_POST['pid']??0);
if($pid&&in_array($act,['confirm','reject'],true)){
 $p=db_one($conn,"SELECT p.*,u.full_name,u.phone,u.index_no,h.title FROM purchases p JOIN users u USING(user_id) JOIN handouts h USING(handout_id) WHERE p.purchase_id=? AND p.status='Pending'",'i',[$pid]);
 if($p&&$act==='confirm'){db_run($conn,"UPDATE purchases SET status='Paid',paid_at=NOW() WHERE purchase_id=? AND status='Pending'",'i',[$pid]);
  send_sms($conn,$cfg,$p['phone'],receipt_text($p['full_name'],$p['title'],$p['amount'],$p['index_no']));$msg='Payment confirmed. Receipt sent by SMS.';}
 elseif($p){db_run($conn,"DELETE FROM purchases WHERE purchase_id=? AND status='Pending'",'i',[$pid]);
  send_sms($conn,$cfg,$p['phone'],'CampusHub: your request for "'.$p['title'].'" was cancelled because no payment was found.');$msg='Request rejected.';}
 else $msg='Already handled.';}
$sel="SELECT p.*,u.full_name,u.index_no,h.title FROM purchases p JOIN users u USING(user_id) JOIN handouts h USING(handout_id)";
$pend=db_all($conn,"$sel WHERE p.status='Pending' ORDER BY p.purchase_id");
$paid=db_all($conn,"$sel WHERE p.status='Paid' ORDER BY p.paid_at DESC LIMIT 15");
?><h2>Payments</h2><?php if($msg)echo '<p class="ok">'.e($msg).'</p>'; ?>
<p>Students pay by MoMo to <b><?=e($cfg['momo_number'])?></b> using their <b>index number</b> as the reference. Check your MoMo history, then confirm.</p>
<h3>Pending</h3><table><tr><th>Index no.</th><th>Student</th><th>Handout</th><th>Amount</th><th></th></tr><?php foreach($pend as $p){ ?><tr><td><?=e($p['index_no'])?></td><td><?=e($p['full_name'])?></td><td><?=e($p['title'])?></td><td>GHS <?=number_format($p['amount'],2)?></td><td><form method="post"><input type="hidden" name="pid" value="<?=$p['purchase_id']?>"><button name="act" value="confirm">Confirm paid</button> <button name="act" value="reject" onclick="return confirm('Reject this request?')">Reject</button></form></td></tr><?php } if(!$pend)echo '<tr><td colspan=5>No pending payments.</td></tr>'; ?></table>
<h3>Recently confirmed</h3><table><tr><th>Index no.</th><th>Student</th><th>Handout</th><th>Amount</th><th>Paid at</th></tr><?php foreach($paid as $p){ ?><tr><td><?=e($p['index_no'])?></td><td><?=e($p['full_name'])?></td><td><?=e($p['title'])?></td><td>GHS <?=number_format($p['amount'],2)?></td><td><?=e($p['paid_at'])?></td></tr><?php } if(!$paid)echo '<tr><td colspan=5>None yet.</td></tr>'; ?></table></main></body></html>
