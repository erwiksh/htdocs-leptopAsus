@extends('layout.app')

@section('namahalaman')
Buku
@endsection

@section('cari')
    <a class="nav-link" data-widget="navbar-search" href="#" role="button">
        <i class="fas fa-search"></i>
    </a>
    <div class="navbar-search-block">
        <form class="form-inline" role="search" method ="GET" action="#">
            <div class="input-group input-group-sm">
            <input class="form-control form-control-navbar" name="query" type="search" placeholder="Search" aria-label="Search">
            <div class="input-group-append">

                <button class="btn btn-navbar" type="submit" name="cari" data-widget="navbar-search">
                <i class="fas fa-times"></i>
                </button>
            </div>
            </div>
        </form>
    </div>
@endsection
    
@section('content')
<div class="container-fluid">
    <div class="col-12">
        {{-- Tombol untuk membuka modal tambah penerbit --}}
        <button type="button" class="mb-2 btn btn-primary" data-toggle="modal" data-target="#modalBukuTambah"> 
            Tambah Data Buku 
        </button>
        {{-- Akhir Tombol Tambah --}}

        {{-- Table --}}
        <div class="card">
            <table class="table table-striped">
                <thead>
                    <th>ID Buku</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </thead>
                <tbody>
                    @foreach ($buku as $b)
                        <td>{{ $b->id_buku }}</td>
                        <td>{{ $b->nama }}</td>
                        <td>{{ $b->kategori }}</td>
                        <td>{{ $b->harga }}</td>
                        <td>{{ $b->stok }}</td>
                        <td>
                            <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbuku{{ $b->id }}">Edit</button>
                        </td>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{-- Akhir Table --}}

    </div>
</div>

{{-- Awal Modal Edit data buku  --}}
<div class="modal fade" id="Modalbuku{{ $b->id }}" tabindex="-1" role="dialog" aria-labelledby="modalBukuEditLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            {{-- Judul Form Edit Data --}}
            <div class="modal-header">
                <h5 class="modal-title" id="modalBukuEdit">Form Edit Data Buku</h5>
            </div>
            {{-- End --}}

            {{-- Isi Form Edit Data --}}
            <div class="modal-body">
                <form name="formbukuedit" id="formbukuedit" action="{{ route('editbuku', $b->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    {{ method_field('PUT') }}
                    <div class="form-group row">
                        <label for="judul" class="col-sm-4 col-form-label">
                            Judul Buku
                        </label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="id_buku" name="id_buku" value="{{ $b->id_buku }}">
                        </div>
                    </div>
                    <p>
                        <div class="form-group row">
                            <label for="nama" class="col-sm-4 col-form-label">Judul</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="nama" name="nama" value="{{ $b->nama}}">
                            </div>
                        </div>
                    <p>
                    <div class="form-group row">
                        <label for="kategori" class="col-sm-4 col-form-label">Kategori</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="kategori" name="kategori" value="{{ $b->kategori}}">
                        </div>
                    </div>
                    <p>
                        <div class="form-group row">
                            <label for="harga" class="col-sm-4 col-form-label">Harga</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="harga" name="harga" value="{{ $b->harga}}">
                            </div>
                        </div>
                        <p>
                        <div class="form-group row">
                            <label for="stok" class="col-sm-4 col-form-label">stok</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="stok" name="stok" value="{{ $b->stok}}">
                            </div>
                        </div>
                        <p>
                        <div class="modal-footer">
                            <a href="/admin"><button type="button" name="tutup" class="btn btn-secondary" data-dismiss="modal">Tutup</button></a>
                            <button type="submit" name="bukutambah" class="btn btn-success">Edit</button>
                        </div>
                </form>
            </div>
            {{-- End --}}

            {{-- Awal Tambah Data Buku --}}
            <div class="modal fade" id="modalBukuTambah" tabindex="-1" role="dialog" aria-labelledby="modalBukuTambahLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalBukuTambahLabel">Form Input Data Buku</h5>
                        </div>
                        <div class="modal-body">
                            <form name="formbukutambah" id="formbukutambah"  action="{{ route('tambahbuku') }}" method="POST" enctype="multipart/form-data">
                                @csrf        
                                <div class="form-group row">
                                    <label for="judul" class="col-sm-4 col-form-label">Judul Buku</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukan Judul Buku">
                                    </div>
                                </div>
    
                                    
                                <p>
                                <div class="form-group row">
                                    <label for="kategori" class="col-sm-4 col-form-label">Kategori</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="kategori" name="kategori" placeholder="Masukan Kategori">
                                    </div>
                                </div>

                                <p>
                                    <div class="form-group row">
                                        <label for="harga" class="col-sm-4 col-form-label">Harga</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" id="harga" name="harga" placeholder="Masukan Harga">
                                        </div>
                                    </div>

                                <p>
                                    <div class="form-group row">
                                        <label for="stok" class="col-sm-4 col-form-label">Stok</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" id="stok" name="stok" placeholder="Masukan Stok">
                                        </div>
                                    </div>
        
                                <p>
                                <div class="modal-footer">
                                    <a href="/admin"><button type="button" name="tutup" class="btn btn-secondary" data-dismiss="modal">Tutup</button></a>
                                    <button type="submit" name="bukutambah" class="btn btn-success">Tambah</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            {{-- End --}}

        </div>
    </div>
</div>

@endsection