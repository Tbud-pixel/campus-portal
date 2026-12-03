<?php require 'header.php'; $msg='';
if(isset($_POST['buy'])){$h=db_one($conn,"SELECT * FROM handouts WHERE handout_id=?",'i',[(int)$_POST['buy']]);
 if($h&&$h['file_path']&&!db_one($conn,"SELECT 1 FROM purchases WHERE user_id=? AND handout_id=? AND status IN('Paid','Pending')",'ii',[$u['user_id'],$h['handout_id']])){
  // Pending until the admin confirms the MoMo payment (reference = student's index number).
  db_run($conn,"INSERT INTO purchases(user_id,handout_id,amount,status) VALUES(?,?,?,'Pending')",'iid',[$u['user_id'],$h['handout_id'],$h['price']]);
  $ins=pay_instructions($h['price'],$cfg['momo_number'],$u['index_no'],$h['title']);
  send_sms($conn,$cfg,$u['phone'],'CampusHub: '.$ins); $msg='Request received. '.$ins;}}
$q='%'.($_GET['q']??'').'%';
$rows=db_all($conn,"SELECT h.*,c.code,(SELECT status FROM purchases p WHERE p.handout_id=h.handout_id AND p.user_id=? ORDER BY p.purchase_id DESC LIMIT 1) pst FROM handouts h JOIN courses c USING(course_id) WHERE h.title LIKE ? OR c.code LIKE ?",'iss',[$u['user_id'],$q,$q]);
?><h2>Handouts</h2><?php if($msg)echo '<p class="ok">'.e($msg).'</p>'; ?><form><input name="q" placeholder="Search title or course code" value="<?=e($_GET['q']??'')?>"> <button>Search</button></form>
<table><tr><th>Course</th><th>Title</th><th>Price</th><th></th></tr><?php foreach($rows as $r){ ?><tr><td><?=e($r['code'])?></td><td><?=e($r['title'])?></td><td>GHS <?=number_format($r['price'],2)?></td><td><?php if($r['pst']==='Paid'){ ?><a class="btn" href="download.php?id=<?=$r['handout_id']?>">Download</a><?php }elseif(!$r['file_path']){ ?>Coming soon<?php }elseif($r['pst']==='Pending'){ ?><span class="ok">Pending confirmation</span><br><small>MoMo GHS <?=number_format($r['price'],2)?> to <?=e($cfg['momo_number'])?>, ref <?=e($u['index_no'])?></small><?php }else{ ?><form method="post"><button name="buy" value="<?=$r['handout_id']?>">Buy</button></form><?php } ?></td></tr><?php } ?></table></main></body></html>
