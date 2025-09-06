<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "runorfly";

$connect =mysqli_connect($host,$user,$pass,$db);

if(!$connect){
    die("koneksi gagal");
}else{
    echo "connection succes";
}


?>