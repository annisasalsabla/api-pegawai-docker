<?php
header('Content-Type: application/json');

$con = new mysqli('db','root','passku','db_pegawai');
if($con->connect_error) die(json_encode(['isSuccess'=>false,'message'=>'DB connect error']));

$id = $_POST['id'] ?? null;
if(!$id){ echo json_encode(['isSuccess'=>false,'message'=>'id required']); exit; }

$fullname = $_POST['fullname'] ?? '';
$email = $_POST['email'] ?? '';
$no_hp = $_POST['no_hp'] ?? '';
$alamat = $_POST['alamat'] ?? '';
$tgl_lahir = $_POST['tgl_lahir'] ?? null;
$jabatan = $_POST['jabatan'] ?? '';

$gambar_name = null;
if(isset($_FILES['gambar']) && $_FILES['gambar']['error']==UPLOAD_ERR_OK){
    $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
    $gambar_name = uniqid('img_').'.'.$ext;
    $target = __DIR__.'/uploads/'.$gambar_name;
    if(!move_uploaded_file($_FILES['gambar']['tmp_name'],$target)){
        echo json_encode(['isSuccess'=>false,'message'=>'Gagal upload gambar']); exit;
    }
}

if($gambar_name){
    $stmt = $con->prepare("UPDATE pegawai SET fullname=?,email=?,no_hp=?,alamat=?,tgl_lahir=?,jabatan=?,gambar=? WHERE id=?");
    $stmt->bind_param("sssssssi",$fullname,$email,$no_hp,$alamat,$tgl_lahir,$jabatan,$gambar_name,$id);
}else{
    $stmt = $con->prepare("UPDATE pegawai SET fullname=?,email=?,no_hp=?,alamat=?,tgl_lahir=?,jabatan=? WHERE id=?");
    $stmt->bind_param("ssssssi",$fullname,$email,$no_hp,$alamat,$tgl_lahir,$jabatan,$id);
}

if($stmt->execute()) echo json_encode(['isSuccess'=>true,'message'=>'Pegawai diupdate']);
else echo json_encode(['isSuccess'=>false,'message'=>'Gagal update']);
?>
