<?php include("inc_header.php")?>
<h1>Halaman Utama</h1>
<p>
        <a href="halaman_input.php"><input type="button" class="btn btn-primary" value="Pinjam buku"></a>
        </p>
        <form class="row g-3" method="POST" action="">
            <div class="col-auto">
                <!-- <label for="cari">CARI</label> -->
                <input type="text" class"form-control" placeholder="Search Book Title" name="cari" >
                <button class="btn btn-primary" name="tombolcari" type="submit">Cari</button>

                
            <!-- </div>
            <div class="col-auto">
                <input type="submit" name="bcari"  class="btn btn-secondary p-1 m-1" value="Cari"/> 
            </div> -->
        </form>
        
        <table class="table table-striped">
            <thead>
                <tr>    
                    <th>Kode buku</th>
                    <th>Judul buku</th>
                    <th>Tanggal Peminjaman</th>
                    <th>Jurusan</th>
                    <!-- <th>Kelas</th> -->
                    <th>Nama Peminjam</th>
                    <th class="col-2">Aksi</th>
                </tr>
            </thead>
            <tbody>


            <?php
                include('koneksi.php');//memanggil file koneksi 

                

                $query = mysqli_query($koneksi, "SELECT * FROM peminjaman_buku") or die(mysqli_error($koneksi));
                
                while($row = mysqli_fetch_array($query)) {
                    $kode_peminjaman     =$row['kode_peminjaman'];
                    $judul_buku     =$row['judul_buku'];
                    $tanggal_peminjaman     =$row['tanggal_peminjaman'];
                    $jurusan     =$row['jurusan'];
                    // $kelas      =$row['kelas'];
                    $nama_peminjam      =$row['nama_peminjam'];
                    ?>
                    <tr>
                        <td scope="row"><?php echo $kode_peminjaman ?></td>
                        <td scope="row"><?php echo $judul_buku ?></td>
                        <td scope="row"><?php echo $tanggal_peminjaman ?></td>
                        <td scope="row"><?php echo $jurusan ?></td>
                        <!-- <td scope="row"><?php echo $kelas ?></td> -->
                        <td scope="row"><?php echo $nama_peminjam ?></td>
                        <td>
								<a href="editbuku.php?id=<?= $row['kode_peminjaman']; ?>" class="btn btn-sm btn-warning">Edit</a>
								<a href="hapusbuku.php?id=<?= $row['kode_peminjaman']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('anda yakin ingin hapus?');">Hapus</a>
						</td>
                    </tr>

                    <?php

                }
                ?>

            </tbody>
        </table>


        <?php include("inc_footer.php")?>
   