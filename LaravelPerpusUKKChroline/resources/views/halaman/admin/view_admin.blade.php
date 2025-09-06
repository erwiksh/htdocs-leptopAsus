@extends('layout.app')
@section('namahalaman')
Admin
@endsection

@show
@section('content')
    <div class="container">
        <style>
            .img-equal {
                width: 100%;
                height: 200px; /* Sesuaikan tinggi gambar sesuai kebutuhan */
                object-fit: cover; /* Mengatur agar gambar diatur ulang secara proporsional untuk memenuhi area */
            }
        </style>
        
        <div class="row text-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <p>Buku adalah jendela dunia. Mereka adalah kapal waktu, cermin kehidupan, dan teman yang setia. Membaca adalah petualangan yang tak terbatas.</p>
                        <img  src="{{ asset('image/download.jpeg') }}" class="img-responsive" width="200" height="200" class="img-fluid img-equal" alt="Gambar Buku">
                        <a href="/bukuadmin" class="btn btn-lg btn-primary btn-block">Data Buku</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <p>Penerbit adalah pilar dari industri buku. Mereka adalah penyalur karya-karya brilian ke tangan pembaca di seluruh dunia.</p>
                        <img src="{{ asset('image/logopenerbit.jpg') }}" class="img-responsive" width="250" height="200" class="img-fluid img-equal"  alt="Logo Penerbit">
                        <a href="/penerbitadmin" class="btn btn-lg btn-primary btn-block">Data Penerbit</a>
                    </div>
                </div>
            </div>
        </div>
        
        
    </div>
@endsection
