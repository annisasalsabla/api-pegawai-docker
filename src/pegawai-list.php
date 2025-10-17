<?php
header('Content-Type: application/json');

$con = new mysqli('db','root','passku','db_pegawai');
if($con->connect_error) die(json_encode(['isSuccess'=>false,'message'=>'DB connect error']));

$res = $con->query("SELECT * FROM pegawai ORDER BY id DESC");
$data = [];
while($r = $res->fetch_assoc()){
    $r['gambar_url'] = !empty($r['gambar']) ? 'http://'.($_SERVER['HTTP_HOST']??'localhost:8085').'/uploads/'.$r['gambar'] : null;
    $data[] = $r;
}

echo json_encode(['isSuccess'=>true,'message'=>'OK','data'=>$data]);
?>
