<?php include("inc_header.php")?>

<html>
    <head>
        <title>perpustakaan</title>
    </head>
</html>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous"><body>
    <div class="container col-md-6 mt-4">
        <h1>Tabel buku</h1>
        <div class="card">
            <div class="card-header bg-success text-white">
                BUKU <a href="tambahbuku.php">tambahbuku</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Judul buku</th>
                            <th>Tahun Terbit</th>
                            <th>Stok</th>
                            <th class="col-2">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php
                        include('koneksi.php');//memanggil file koneksi 
    
                    $datas = mysqli_query($koneksi, "SELECT * FROM buku") or die(mysqli_error($koneksi));
                
                    while($row = mysqli_fetch_array($datas)) {?>

                    <td><?= $row['judul']; ?></td> 
                    <td><?= $row['penulis']; ?></td> 
                    <td><?= $row['penerbit']; ?></td> 
                    <td><?= $row['tahun']; ?></td> 
                    <td><?= $row['stok']; ?></td> 
                    <td>
                        <a href="editbuku.php?id=<?= $row['id_buku']; ?>"
                        class="btn btn-sm btn-warning">edit</a>
                        <a href="hapusbuku.php?id=<?= $row['id_buku']; ?>"
                        class="btn btn-sm btn-danger"onclick="return confirm('anda yakin ingin menghapus');">hapus</a>
                    </td>
                    <tr>
                        <td scope="row"><?= $judul_buku ?></td>
                        <td scope="row"><?= $penulis ?></td>
                        <td scope="row"><?= $penerbit ?></td>
                        <td scope="row"><?= $tahun ?></td>
                        <td scope="row"><?= $stok ?></td>
                    </tr>

                    <?php 
                        } 
                    ?>

                    </tbody>
                </table>
                <div class="float-right">
                    <a href="halaman.php" >Kembali</a>
                </div>
            </div>
        </div>
    </div>
</body>