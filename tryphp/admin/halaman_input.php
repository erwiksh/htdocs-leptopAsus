<?php include("inc_header.php")?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>

<h1>Halaman Peminjaman Buku</h1>
<div class="mb-3 row">
    <a href="halaman.php"><< Back</a>
</div>



<form action="" method="post">


<div class="mb-3">
  <label for="Kode Buku/Label" class="form-label">Kode Buku/Label</label>
  <input class="form-control form-control-sm" id="Kode Buku/Label" type="text" name="kode_peminjaman">
</div> 


<div class="mb-3">
  <label for="Judul Buku" class="form-label">Judul Buku</label>
  <input class="form-control" type="text" name="judul_buku"  required>
</div>

<div class="mb-3">
<label for="Tanggal Peminjaman" class="form-label">Tanggal Peminjaman</label>
  <input class="form-control" type="date"  multiple name="tanggal_peminjaman" required>
</div>

<label for="jurusan" class="form-label">Jurusan</label>
  <input class="form-control" type="text"  multiple name="jurusan" required>
<!-- <label for="jurusan" class="form-label">jurusan</label>
<select class="form-select" aria-label="Default select example">
  <option selected name="jurusan" >Jurusan</option>
  <option value="1">AKL</option>
  <option value="2">OTKP</option>
  <option value="3">PM</option>
  <option value="4">TJKT</option>
  <option value="5">PPLG</option>
</select> -->
</div>

<div class="mb-3">
<label for="kelas" class="form-label">Kelas</label>
  <input class="form-control" type="text"  multiple name="kelas" required>
<!-- <label for="Kelas" class="form-label">Kelas</label>
<select class="form-select" aria-label="Default select example" >
  <option selected name="kelas">Kelas</option>
  <option value="1">10</option>
  <option value="2">11</option>
  <option value="3">12</option>
</select> -->
</div>

<div class="mb-3">
<label for="Nama" class="form-label">Nama</label>
  <input class="form-control" placeholder="Nama" type="text"  name="nama_peminjam" >
</div>

<div class="mb-3">
<label for="tkembali" class="form-label">tgl kembali</label>
  <input class="form-control" placeholder="tkembali" type="date"  name="tanggal_kembali" >
</div>

<div class="mb-3">
<label for="id_buku" class="form-label">kode buku</label>
  <input class="form-control" placeholder="id_buku" type="text"  name="id_buku" >
</div>

<div class="mb-3">
<div class="col-sm-2"></div>
  <input type="submit" name="simpan" value="simpan data" class="btn btn-primary"/>
</div>
</form>


<?php

include('koneksi.php'); 
// error_reporting(0);
 
// session_start();
 
// if (isset($_POST['simpan'])) {
//     // header("Location: halaman.php");
// }
 
if (isset($_POST['simpan'])) {
    $kode_peminjaman = $_POST ['kode_peminjaman'];
    $judul_buku = $_POST['judul_buku'];
    $tanggal_peminjaman = $_POST['tanggal_peminjaman'];
    $jurusan = $_POST['jurusan'];
    // $kelas = $_POST['kelas'];
    $nama_peminjam = $_POST['nama_peminjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $id_buku = $_POST['id_buku'];

   
    $datas = mysqli_query($koneksi, "INSERT INTO peminjaman_buku ( kode_peminjaman, judul_buku,tanggal_peminjaman, jurusan, nama_peminjam, tanggal_kembali, id_buku) VALUES('$kode_peminjaman','$judul_buku','$tanggal_peminjaman', '$jurusan','$nama_peminjam', '$tanggal_kembali' , '$id_buku')") or die(mysqli_error($koneksi));

    echo "succes. <a href='halaman.php'>lihat user</a>";

}
?>



<?php include("inc_footer.php")?>