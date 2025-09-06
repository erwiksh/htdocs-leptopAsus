@extends('layout.adminSPP')
@section('navSiswa')
Form Pembayaran SPP
@endsection
@section('siswa') 

    <div class="container-tambah">
        <form action="#" method="post">
            <!-- Tambahkan input untuk gambar -->
            <label for="gambar">Gambar:</label>
            <input type="file" id="gambar" name="gambar" accept="image/*">

            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" required>

            <label for="nis">NIS:</label>
            <input type="text" id="nis" name="nis" required>

            <label for="tgl_lahir">Tempat, Tanggal lahir:</label>
            <textarea id="tgl_lahir" name="tgl_lahir" required></textarea>

            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat" required></textarea>

            <label for="no_telepon">No Telepon:</label>
            <input type="tel" id="no_telepon" name="no_telepon" required>

            <label for="id_spp">ID SPP:</label>
            <input type="text" id="id_spp" name="id_spp" required>

            <label for="agama">Agama:</label>
            <input type="text" id="agama" name="agama" required>

            <label for="kelas">Kelas:</label>
            <select id="kelas" name="kelas" required>
                <option value="Kelas 10">Kelas 10</option>
                <option value="Kelas 11">Kelas 11</option>
                <option value="Kelas 12">Kelas 12</option>
            </select>

            <label for="jurusan">Jurusan:</label>
            <select id="jurusan" name="jurusan" required>
                <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                <option value="Teknik Jaringan dan Komputer">Teknik Jaringan dan Komputer</option>
                <option value="Pemasaran">Pemasaran</option>
                <option value="Manajemen Perkantoran">Manajemen Perkantoran</option>
                <option value="Akutansi Keuangan Lembaga">Akutansi Keuangan Lembaga</option>
            </select>

            <label for="tahun">Tahun Angkatan:</label>
            <input type="text" id="tahun" name="tahun" placeholder="Contoh: 2022" pattern="[0-9]{4}" title="Masukkan tahun dengan format 4 digit angka" required>

            <button type="submit">tambahkan</button>
        </form>
    </div>

@endsection

@section('as')
Sebagai Admin
@endsection
