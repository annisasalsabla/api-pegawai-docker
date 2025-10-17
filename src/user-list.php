<?php
header('Content-Type: application/json');

$con = new mysqli('db','root','passku','db_pegawai');
if($con->connect_error) die(json_encode(['isSuccess'=>false,'message'=>'DB connect error']));

$res = $con->query("SELECT id, fullname, username, email, created_at FROM users ORDER BY id ASC");
$data = [];
while($row = $res->fetch_assoc()) $data[] = $row;

echo json_encode(['isSuccess'=>true,'message'=>'OK','data'=>$data]);
?>
