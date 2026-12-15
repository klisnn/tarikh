<?php
require_once '../config/database.php';
header('Content-Type: application/json; charset=utf-8');
$q=trim($_GET['q']??''); if($q===''){echo json_encode(['success'=>true,'data'=>[]],JSON_UNESCAPED_UNICODE);exit;}
$like='%'.$q.'%';$out=[];
foreach(['khans'=>'Хан','battles'=>'Шайқас','historical_figures'=>'Тұлға','tribes'=>'Ру'] as $table=>$type){$s=$pdo->prepare("SELECT id,name FROM `$table` WHERE name LIKE ? LIMIT 20");$s->execute([$like]);foreach($s->fetchAll() as $r)$out[]=['type'=>$type]+$r;}
echo json_encode(['success'=>true,'data'=>$out],JSON_UNESCAPED_UNICODE);
?>