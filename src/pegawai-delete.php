<?php
header('Content-Type: application/json');

$con = new mysqli('db','root','passku','db_pegawai');
if($con->connect_error) die(json_encode(['isSuccess'=>false,'message'=>'DB connect error']));

$id = $_POST['id'] ?? null;
if(!$id){ echo json_encode(['isSuccess'=>false,'message'=>'id required']); exit; }

$r = $con->query("SELECT gambar FROM pegawai WHERE id=".(int)$id);
if($r){
    $row = $r->fetch_assoc();
    if(!empty($row['gambar']) && file_exists(__DIR__.'/uploads/'.$row['gambar'])){
        @unlink(__DIR__.'/uploads/'.$row['gambar']);
    }
}

$stmt = $con->prepare("DELETE FROM pegawai WHERE id=?");
$stmt->bind_param("i",$id);

if($stmt->execute()) echo json_encode(['isSuccess'=>true,'message'=>'Pegawai dihapus']);
else echo json_encode(['isSuccess'=>false,'message'=>'Gagal hapus']);
?>
