<?php
header('Content-Type: application/json');

$con = new mysqli('db','root','passku','db_pegawai');
if($con->connect_error) die(json_encode(['isSuccess'=>false,'message'=>'DB connect error']));

$fullname = trim($_POST['fullname'] ?? '');
$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$confirm_password = trim($_POST['confirm_password'] ?? '');

if($fullname=='' || $username=='' || $email=='' || $password=='' || $confirm_password==''){
    echo json_encode(['isSuccess'=>false,'message'=>'Semua field wajib diisi']);
    exit;
}

if($password !== $confirm_password){
    echo json_encode(['isSuccess'=>false,'message'=>'Password dan konfirmasi password tidak sama']);
    exit;
}

$u = $con->real_escape_string($username);
$e = $con->real_escape_string($email);
$f = $con->real_escape_string($fullname);
$p = $con->real_escape_string($password);

$res = $con->query("SELECT id FROM users WHERE username='$u' OR email='$e' LIMIT 1");
if($res && $res->num_rows>0){
    echo json_encode(['isSuccess'=>false,'message'=>'Username atau email sudah digunakan']);
    exit;
}

$sql = "INSERT INTO users (fullname, username, password, email) VALUES ('$f','$u','$p','$e')";
if($con->query($sql)){
    echo json_encode(['isSuccess'=>true,'message'=>'Register berhasil']);
} else {
    echo json_encode(['isSuccess'=>false,'message'=>'Gagal register']);
}
?>
