<?php

$server="localhost";
$username="root";
$password="";
$db="perpus";
$koneksi=mysqli_connect($server,$username,$password,$db);

//Perintah dibawah ini unutk mengecek kembali apabila koneksi gagal ke database
if (mysqli_connect_error()){
    echo "Koneksi gagal:" .
    mysqli_connect_error();
}