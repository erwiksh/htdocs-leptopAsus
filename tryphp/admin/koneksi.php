<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tryphp";

$koneksi = mysqli_connect($host,$user,$pass,$db);

if(!$koneksi){
   echo "gagal:".mysqli_connect_error();
}
// else {
//     echo "berhasil";
// }