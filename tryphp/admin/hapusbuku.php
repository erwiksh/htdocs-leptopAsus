<?php				
			include 'koneksi.php'; 
			$kode_buku = $_GET['kode_buku']; 

			
			$datas = mysqli_query($koneksi, "delete from peminjaman_buku where kode_buku ='$kode_buku'") or die(mysqli_error($koneksi));

			
			echo "<script>alert('data berhasil dihapus.');window.location='halaman.php';</script>";
	?>