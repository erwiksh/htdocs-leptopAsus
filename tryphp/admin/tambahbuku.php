<html>

<head>
	<title>PERPUSTAKAAN NIH</title>
</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">

<body>
	<div class="container col-md-6 mt-4">
		<h1>TABEL PEMINJAMAN BUKU</h1>
		<div class="card">
			<div class="card-header bg-success text-white">
				Tambah Buku
			</div>
			<div class="card-body">
				<form action="" method="post" role="form">
				<div class="form-group">
						<label>id buku</label>
						<input type="text" name="id_buku" required="" class="form-control">
					</div>

					<div class="form-group">

						<label>Judul Buku</label>
						<input type="text" name="judul" required="" class="form-control">
					</div>
					<div class="form-group">
						<label>Penulis</label>
						<input type="text" name="penulis" required="" class="form-control">
					</div>

					<div class="form-group">
						<label>Penerbit</label>
						<input type="text" name="penerbit" required="" class="form-control">
						
					</div>
					<div class="form-group">
						<label>Tahun Terbit</label>
						<input type="number" name="tahun" required="" class="form-control">
						
					</div>
					<div class="form-group">
						<label>Stok</label>
						<input type="number" name="stok" required="" class="form-control">
					
					</div>

					<button type="submit" class="btn btn-primary" name="submit" value="simpan">Simpan data</button>
				</form>

				<?php
				include('koneksi.php');
				
				if (isset($_POST['submit'])) {
					$id_buku = $_POST['id_buku'];
					$judul = $_POST['judul'];
					$penulis = $_POST['penulis'];
					$penerbit = $_POST['penerbit'];
					$tahun = $_POST['tahun'];
					$stok = $_POST['stok'];

					$datas = mysqli_query($koneksi, "insert into buku (id_buku, judul, penulis, penerbit, tahun, stok) values('$id_buku','$judul', '$penulis', '$penerbit', '$tahun', '$stok')") or die(mysqli_error($koneksi));
					echo "<script>alert('data berhasil disimpan.');window.location='halaman.php';</script>";
				}
				?>
			</div>
		</div>
	</div>


	<script type="text/javascript" src="assets/js/jquery-3.6.4.min.js"></script>
	<script type="text/javascript" src="assets/js/bootstrap.min.js"></script>
</body>
</html>