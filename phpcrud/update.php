<?php 
include('koneksi.php');

//saat menggunakan POST
//$data = json_decode(file_get_contents('php://input'), true);


$query="UPDATE user SET username=?, password=?, nama=? WHERE userId=?";

$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
    $username='123';
    $password='123';
    $nama='123';
    $userId='2';

    mysqli_stmt_bind_param($stmt,'ssss',$username, $password, $nama, $userId);

    if (mysqli_stmt_execute($stmt)) {
          echo json_encode(['STATUS'=>'BERHASIL', 'PESAN'=>'DATA PENGGUNA BERHASIL DIUPDATE','DATA'=>[]]);
    } else {
          echo json_encode(['STATUS'=>'GAGAL', 'PESAN'=>'DATA PENGGUNA GAGAL DIUPDATE','DATA'=>[]]);
    }
    
} else {
      echo json_encode(['STATUS'=>'GAGAL', 'PESAN'=>'MASALAH KONEKSI','DATA'=>[]]);
}


?>