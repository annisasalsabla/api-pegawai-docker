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
$remove_image = $_POST['remove_image'] ?? '0'; // Tambahkan parameter untuk hapus gambar

// Validasi required fields
if(empty($fullname) || empty($email)) {
    echo json_encode(['isSuccess'=>false,'message'=>'Nama dan email harus diisi']);
    exit;
}

try {
    $gambar_name = null;
    
    // Handle remove image request
    if($remove_image === '1') {
        // Hapus gambar lama dari server
        $result = $con->query("SELECT gambar FROM pegawai WHERE id = " . (int)$id);
        if($result && $row = $result->fetch_assoc()) {
            if(!empty($row['gambar']) && file_exists(__DIR__.'/uploads/'.$row['gambar'])) {
                unlink(__DIR__.'/uploads/'.$row['gambar']);
            }
        }
        $gambar_name = ''; // Set empty string for database
    } 
    // Handle new image upload
    else if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == UPLOAD_ERR_OK){
        // Hapus gambar lama terlebih dahulu
        $result = $con->query("SELECT gambar FROM pegawai WHERE id = " . (int)$id);
        if($result && $row = $result->fetch_assoc()) {
            if(!empty($row['gambar']) && file_exists(__DIR__.'/uploads/'.$row['gambar'])) {
                unlink(__DIR__.'/uploads/'.$row['gambar']);
            }
        }
        
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar_name = uniqid('img_').'.'.$ext;
        $target = __DIR__.'/uploads/'.$gambar_name;
        if(!move_uploaded_file($_FILES['gambar']['tmp_name'], $target)){
            echo json_encode(['isSuccess'=>false,'message'=>'Gagal upload gambar']); 
            exit;
        }
    }

    // Prepare update query based on image scenario
    if($gambar_name !== null) {
        // Jika ada perubahan gambar (baik hapus atau upload baru)
        $stmt = $con->prepare("UPDATE pegawai SET fullname=?, email=?, no_hp=?, alamat=?, tgl_lahir=?, jabatan=?, gambar=? WHERE id=?");
        $stmt->bind_param("sssssssi", $fullname, $email, $no_hp, $alamat, $tgl_lahir, $jabatan, $gambar_name, $id);
    } else {
        // Jika tidak ada perubahan gambar
        $stmt = $con->prepare("UPDATE pegawai SET fullname=?, email=?, no_hp=?, alamat=?, tgl_lahir=?, jabatan=? WHERE id=?");
        $stmt->bind_param("ssssssi", $fullname, $email, $no_hp, $alamat, $tgl_lahir, $jabatan, $id);
    }

    if($stmt->execute()) {
        echo json_encode(['isSuccess'=>true,'message'=>'Data pegawai berhasil diperbarui']);
    } else {
        echo json_encode(['isSuccess'=>false,'message'=>'Gagal update: ' . $stmt->error]);
    }
    
    $stmt->close();
    
} catch(Exception $e) {
    echo json_encode(['isSuccess'=>false,'message'=>'Error: ' . $e->getMessage()]);
}

$con->close();
?>