<?php 
include('koneksi.php');

//saat menggunakan POST
//$data = json_decode(file_get_contents('php://input'), true);


$query="DELETE FROM user WHERE userId=?";

$stmt = mysqli_prepare($conn, $query);

if ($stmt) {

    $userId='3';

    mysqli_stmt_bind_param($stmt,'s', $userId);

    if (mysqli_stmt_execute($stmt)) {
          echo 'berhasil hapus';
    } else {
          echo 'error 2'. mysqli_stmt_error($stmt);
    }
    
} else {
     echo 'error 1'. mysqli_error($conn);
}


?>