<?php require 'init.php'; $id=(int)($_GET['id']??0);
$ok=db_one($conn,"SELECT h.file_path,h.title FROM purchases p JOIN handouts h USING(handout_id) WHERE p.user_id=? AND p.handout_id=? AND p.status='Paid'",'ii',[$u['user_id'],$id]);
if(!$ok||!$ok['file_path']||!is_file(__DIR__.'/uploads/handouts/'.basename($ok['file_path']))){http_response_code(403);exit('Not available: pay first or file not uploaded yet.');}
while(ob_get_level())ob_end_clean();
header('Content-Type: application/pdf');header('Content-Disposition: attachment; filename="'.basename($ok['file_path']).'"');readfile(__DIR__.'/uploads/handouts/'.basename($ok['file_path']));
