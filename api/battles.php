<?php
require_once '../config/database.php';
header('Content-Type: application/json; charset=utf-8');
$rows=$pdo->query("SELECT id,name,year_start,date_label,location,short_info,map_x,map_y FROM battles ORDER BY year_start")->fetchAll();
echo json_encode(['success'=>true,'data'=>$rows],JSON_UNESCAPED_UNICODE);
?>