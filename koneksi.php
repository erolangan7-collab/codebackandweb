<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


$host='localhost';
$user='root';
$pass='';
$db='latihanuasweb';
$port='3306'; //ubah menjadi port 3307

$conn = mysqli_connect($host,$user,$pass,$db,$port);

if (mysqli_connect_errno()) {
    echo 'ada error'. mysqli_connect_error();
}else{
    //echo 'berhasil';
}
?>