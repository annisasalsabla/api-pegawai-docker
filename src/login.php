<?php
header('Content-Type: application/json');

$con = new mysqli('db','root','passku','db_pegawai');
if($con->connect_error) die(json_encode(['isSuccess'=>false,'message'=>'DB connect error']));

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if($username=='' || $password==''){
  echo json_encode(['isSuccess'=>false,'message'=>'username & password required']);
  exit;
}

$u = $con->real_escape_string($username);
$p = $con->real_escape_string($password);

$sql = "SELECT id,username,email FROM users WHERE (username='$u' OR email='$u') AND password='$p' LIMIT 1";
$res = $con->query($sql);

if($res && $res->num_rows>0){
  $row = $res->fetch_assoc();
  echo json_encode(['isSuccess'=>true,'message'=>'Login sukses','data'=>$row]);
} else {
  echo json_encode(['isSuccess'=>false,'message'=>'Login gagal']);
}
?>
