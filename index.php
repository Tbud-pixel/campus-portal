<?php require 'header.php'; $n=db_one($conn,"SELECT COUNT(*) c FROM handouts")['c']; $a=db_one($conn,"SELECT COUNT(*) c FROM lecturers WHERE status='Available'")['c'];?>
<h2>Welcome, <?=e($u['full_name'])?></h2><div class="box">📚 <?=$n?> handouts on sale · 🧑‍🏫 <?=$a?> lecturer(s) available now</div>
<p><a class="btn" href="handouts.php">Buy handouts</a> <a class="btn" href="past_questions.php">Past questions</a> <a class="btn" href="lecturers.php">Find a lecturer</a></p></main></body></html>
