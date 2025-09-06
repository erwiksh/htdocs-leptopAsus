@extends('layout.app')

<!-- Nama halaman Start -->
@section('namahalaman')
Home
@endsection
<!-- Nama halaman End -->

<!-- Content Start -->
@section('content')
<div class="container-fluid">
    <div class="col-12">
        <div class="card">
            <p>
                <table class="table table-striped">
                    <thead>
                        <th>ID Buku</th>
                        <th>Kategori</th>
                        <th>Nama Buku</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Penerbit</th>
                        <th>Aksi</th>
                    </thead>
                    <tbody>
                     
                    </tbody>
                </table>
            </p>
        </div>
    </div>
</div>
@endsection
<!-- Content End -->

