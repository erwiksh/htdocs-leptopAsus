@extends('layout.adminSPP')
@section('navSiswa')
Data Siswa
@endsection
@section('siswa') 
<div class="add">
    <a class="nav-link" href="{{ url('/tambahdatasiswa') }}">
        <button class="add-button">Tambahkan Data</button>
    </a>
</div>

    <div class="container-datasiswa">
        <form action="#" method="get">
            <label for="nisn">NISN:</label>
            <input type="text" id="nisn" name="nisn" required>
            <label for="kelas">Kelas:</label>
            <select id="kelas" name="kelas">
                <option value="10">Kelas 10</option>
                <option value="11">Kelas 11</option>
                <option value="12">Kelas 12</option>
            </select>

            <label for="jurusan">Jurusan:</label>
            <select id="jurusan" name="jurusan">
                <option value="rpl">Rekayasa Perangkat Lunak</option>
                <option value="tkj">Teknik Komputer Jaringan</option>
                <option value="mm">Multimedia</option>
                <!-- tambahkan jurusan lainnya sesuai kebutuhan -->
            </select>

            <label for="tahun">Tahun Angkatan:</label>
            <input type="text" id="tahun" name="tahun" placeholder="Contoh: 2022" pattern="[0-9]{4}" title="Masukkan tahun dengan format 4 digit angka">

            <button type="submit"><a href="/datasiswaperorang"></a>Cari</button>
        </form>
    </div>



@endsection

@section('as')
Sebagai Admin
@endsection
