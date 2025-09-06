<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <title>try ajah</title>
</head>
<body>
    <nav class ="navbar navbar-dark bg-dark">
        <span class="navbar-brand ab-0 h1">Peminjaman buku</span>
    <div class="comtainer">
        <br>
        <h4>Daftar buku</h4>
        <?php
            include "koneksi.php";

            if(isser($_GET['kode_peminjaman']))
            {
                $kode_peminjaman=htmlspecialchars($_GET["kode_peminjaman"]);
            

            $sql="delete from peserta where kode_peminjaman='$kode_peminjaman'";
            $hasil=mysqli_query($koneksi,$sql);

            if ($hasil) {
                header("Location:halaman.php");
            }
            else {
                echo "<div class='alert alert-danger'>Data Gagal dihapus.</div>";
            }
            }
        ?>

        <tr class="table-danger">
            <br>
            <thead>
                <tr>
                    <table class="my-3 table table-bordered">
                        <tr class="table-primary">
                            <th>judul</th>
                            <th>tanggal pinjam</th>
                            <th>Jurusan</th>
                            <th>kelas</th>
                            <th>nama</th>
                            <th colspan='2'></th>
                        </tr>
                    </table>
                </tr>
            </thead>
            <?php
            include "koneksi.php";
            $sql="select * from peserta by kode_peminjaman desc";

            $hasil=mysqli_query($koneksi,$sql);
            while ($data = mysqli_fetch_array($hasil))
                ?>
                <tbody>
                    <tr>
                        <td><?php echo $data["judul_buku"];?></td>
                        <td><?php echo $data["tanggal_peminjaman"];?></td>
                        <td><?php echo $data["jurusan"];?></td> <td><?php echo $data["nama_peminjam"];?></td> 
                        <td>
                            <a href="update.php?kode_peminjaman=<?php echo htmlspecialchars($data['kode_peminjaman']);?>">
                            <a href="update.php?kode_peminjaman=<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
                        </td>
                    </tr>
                </tbody>
            
    </div>
    </nav>
    
</body>
</html>