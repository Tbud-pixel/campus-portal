<?php
// SMS service (external service: Arkesel) and message texts used by purchases/payments.
function receipt_text($name,$title,$amt,$ref=''){return "Hi $name, payment of GHS ".number_format((float)$amt,2)." received for \"$title\"".($ref!==''?" (Ref: $ref)":'').". You can now download it from CampusHub.";}
function pay_instructions($amt,$num,$ref,$title){return "Send GHS ".number_format((float)$amt,2)." by MoMo to $num with reference $ref for \"$title\". Your download unlocks once the admin confirms payment.";}
function ensure_sms_table($c){mysqli_query($c,"CREATE TABLE IF NOT EXISTS sms_log(sms_id INT AUTO_INCREMENT PRIMARY KEY, phone VARCHAR(15), message TEXT, provider VARCHAR(15), sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");}
/** External service: always logs; sends for real only when sms=arkesel. */
function send_sms($c,$cfg,$phone,$msg){
 try{ensure_sms_table($c);db_run($c,"INSERT INTO sms_log(phone,message,provider) VALUES(?,?,?)",'sss',[$phone,$msg,$cfg['sms']]);}catch(Throwable $e){}
 if($cfg['sms']!=='arkesel'||!function_exists('curl_init'))return true;
 $ch=curl_init('https://sms.arkesel.com/api/v2/sms/send');
 curl_setopt_array($ch,[CURLOPT_POST=>1,CURLOPT_RETURNTRANSFER=>1,CURLOPT_TIMEOUT=>8,CURLOPT_HTTPHEADER=>['api-key: '.$cfg['sms_key'],'Content-Type: application/json'],
  CURLOPT_POSTFIELDS=>json_encode(['sender'=>$cfg['sender'],'message'=>$msg,'recipients'=>[$phone]])]);
 $ok=curl_exec($ch)!==false;curl_close($ch);return $ok;}
