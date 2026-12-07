<?php require 'header.php'; $q='%'.($_GET['q']??'').'%';
$rows=db_all($conn,"SELECT p.*,c.code,c.title FROM past_questions p JOIN courses c USING(course_id) WHERE c.code LIKE ? OR c.title LIKE ? ORDER BY exam_year DESC",'ss',[$q,$q]);
?><h2>Past Questions</h2><form><input name="q" placeholder="Search course" value="<?=e($_GET['q']??'')?>"> <button>Search</button></form>
<table><tr><th>Course</th><th>Year</th><th>Sem</th><th></th></tr><?php foreach($rows as $r){ ?><tr><td><?=e($r['code'].' '.$r['title'])?></td><td><?=$r['exam_year']?></td><td><?=$r['semester']?></td><td><?php if($r['file_path']){ ?><a class="btn" href="uploads/pq/<?=e(basename($r['file_path']))?>">Open</a><?php } ?></td></tr><?php } if(!$rows)echo '<tr><td colspan=4>None found.</td></tr>'; ?></table></main></body></html>
