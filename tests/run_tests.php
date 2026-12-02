<?php require __DIR__.'/../functions.php'; $f=0;
function t($n,$ok){global $f;echo ($ok?'PASS ':'FAIL ').$n."\n";if(!$ok)$f++;}
t('phone 0244123456',normalize_gh_phone('0244123456')==='233244123456');
t('phone +233...',normalize_gh_phone('+233244123456')==='233244123456');
t('phone invalid',normalize_gh_phone('123')===null);
t('receipt text',strpos(receipt_text('Ama','SE Notes',10),'GHS 10.00')!==false);
t('escape html',e('<b>')==='&lt;b&gt;');
t('receipt has index ref',strpos(receipt_text('Ama','SE',10,'5240100673'),'Ref: 5240100673')!==false);
t('pay instructions',strpos(pay_instructions(10,'0240000000','5240100673','SE'),'0240000000')!==false);
exit($f?1:0);
