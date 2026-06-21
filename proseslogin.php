<?php 
include('koneksi.php');

//saat menggunakan POST
$data = json_decode(file_get_contents('php://input'), true);


$query="SELECT * FROM pengguna WHERE username =? AND password=?";

$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
   $username=$data['username'];
   $password=$data['password'];

   mysqli_stmt_bind_param($stmt,'ss',$username,$password);

    if (mysqli_stmt_execute($stmt)) {
          
        $result = mysqli_stmt_get_result($stmt);

        $datas = array();

        if(mysqli_num_rows($result)>0){
            while($row = mysqli_fetch_assoc($result)){
                $datas[]=$row;
            }
            echo json_encode(['STATUS'=>'BERHASIL', 'PESAN'=>'','DATA'=>$datas]);
        }else{
            echo json_encode(['STATUS'=>'GAGAL', 'PESAN'=>'DATA KOSONG','DATA'=>[]]);
        }
    } else {
          echo 'error 2'. mysqli_stmt_error($stmt);
    }
    
} else {
     echo 'error 1'. mysqli_error($conn);
}


?>