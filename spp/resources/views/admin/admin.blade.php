@extends('layout.adminSPP')
@section('navSiswa')
Pembayaran SPP
@endsection
@section('siswa') 
<div class="button-container-admin col-md-6">
    <!-- Button -->
    {{-- <div class="d-flex flex-column align-items-center">
        <a href="/page"><button class="btn-element-admin" type="button">Data Pembayaran</button></a>
        <a href="/datasiswa"><button class="btn-element-admin" type="button">Data Siswa</button></a>
    </div> --}}
    <div class="card-container">
        <div class="card">
            <h2>Data Pembayaran</h2>
            <p>Data pembayaran semua siswa ada di sini</p>
            <a href="/page"><button class="btn-element-admin" type="button">klik</button></a>
        </div>

        <div class="card">
            <h2>Data Siswa/Siswi</h2>
            <p>Data tentang semua siswa ada di sini</p>
            <a href="/datasiswa"><button class="btn-element-admin" type="button">klik</button></a>
        </div>
    </div>
</div>
@endsection

@section('as')
Sebagai Admin
@endsection
