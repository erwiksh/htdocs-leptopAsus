<?php
$conn=new mysqli("localhost","root","","itemmaster");
$query=mysqli_query($conn, "select * from tb_barang");
$data=mysqli_fetch_all($query,MYSQLI_ASSOC);
echo json_encode($data);
?>