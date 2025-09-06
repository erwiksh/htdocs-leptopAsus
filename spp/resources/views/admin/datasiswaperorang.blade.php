@extends('layout.adminSPP')
@section('navSiswa')
Pembayaran
@endsection
@section('siswa') 
<div class="container-profile">
    <div class="box">
        <div class="heading">
            <h2>Erwiyana</h2>
            <h4>rekayasa perangkat lunak</h4>
        </div>
        <img class="image-siswa" src="{{ asset('img/Logo-eci.jpg') }}" alt="Card Image">
        <div class="text"> 
            <br>NISN: 1234567890
            <br>NIS: 98765432
            <br>Kelas: 11
            <br>Tempat,Tanggal Lahir: 1 Desember 2006
            <br>Agama: Islam
            <br>Alamat: Jl. Contoh No. 123
            <br>No. Telepon: 123-456-789
            <br>ID SPP: 123
        </div>
    </div>
</div>
@endsection

@section('as')
Sebagai Admin
@endsection
