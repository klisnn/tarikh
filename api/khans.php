<?php
require_once '../config/database.php';
header('Content-Type: application/json; charset=utf-8');
$rows=$pdo->query("SELECT id,name,reign_period,short_info,biography,legacy FROM khans ORDER BY sort_order,id")->fetchAll();
echo json_encode(['success'=>true,'data'=>$rows],JSON_UNESCAPED_UNICODE);
?>