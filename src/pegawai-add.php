<?php
header('Content-Type: application/json');

$con = new mysqli('db','root','passku','db_pegawai');
if($con->connect_error) die(json_encode(['isSuccess'=>false,'message'=>'DB connect error']));

$fullname = $_POST['fullname'] ?? '';
$email = $_POST['email'] ?? '';
$no_hp = $_POST['no_hp'] ?? '';
$alamat = $_POST['alamat'] ?? '';
$tgl_lahir = $_POST['tgl_lahir'] ?? null;
$jabatan = $_POST['jabatan'] ?? '';

$gambar_name = '';
if(isset($_FILES['gambar']) && $_FILES['gambar']['error']==UPLOAD_ERR_OK){
    $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
    $gambar_name = uniqid('img_').'.'.$ext;
    $target = __DIR__.'/uploads/'.$gambar_name;
    if(!move_uploaded_file($_FILES['gambar']['tmp_name'],$target)){
        echo json_encode(['isSuccess'=>false,'message'=>'Gagal upload gambar']); exit;
    }
}

$stmt = $con->prepare("INSERT INTO pegawai (fullname,email,no_hp,alamat,tgl_lahir,jabatan,gambar) VALUES (?,?,?,?,?,?,?)");
$stmt->bind_param("sssssss",$fullname,$email,$no_hp,$alamat,$tgl_lahir,$jabatan,$gambar_name);

if($stmt->execute()) echo json_encode(['isSuccess'=>true,'message'=>'Pegawai ditambahkan']);
else echo json_encode(['isSuccess'=>false,'message'=>'Gagal menambah pegawai']);
?>
