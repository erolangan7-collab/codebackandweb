<?php 
include('koneksi.php');

//saat menggunakan POST
$data = json_decode(file_get_contents('php://input'), true);

$query ="INSERT INTO pengguna (username, password, nama, status, del) VALUES (?,?,?,'admin',0)";

$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
   $username=$data['username'];
   $password=$data['password'];
   $nama=$data['nama'];

   mysqli_stmt_bind_param($stmt,'sss',$username,$password,$nama);

   if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['STATUS'=>'BERHASIL', 'PESAN'=>'DATA PENGGUNA BERHASIL DISIMPAN','DATA'=>[]]);
   }else{
        echo json_encode(['STATUS'=>'GAGAL', 'PESAN'=>'DATA PENGGUNA GAGAL DISIMPAN','DATA'=>[]]);
   }
}else{
    echo json_encode(['STATUS'=>'GAGAL', 'PESAN'=>'MASALAH KONEKSI','DATA'=>[]]);
}

?>