@extends('layout.app')

@section('cari')
    <a class="nav-link" data-widget="navbar-search" href="/penerbit/admin/cari" role="button">
        <i class="fas fa-search"></i>
    </a>
    <div class="navbar-search-block">
        <form class="form-inline" role="search" method="GET" action="/penerbit/admin/cari">
            <div class="input-group input-group-sm">
                <input class="form-control form-control-navbar" name="search" type="search" placeholder="Search" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-navbar" type="submit" name="cari">
                        <i class="fas fa-search"></i>
                    </button>
                    <button class="btn btn-navbar" type="submit" name="cari" data-widget="navbar-search">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('namahalaman')
    Admin
@endsection

@section('content') 
    <div class="container-fluid">
        <div class="col-12">
            <button type="button" class="mb-2 btn btn-primary" data-toggle="modal" data-target="#modalPenerbitTambah"> 
                Tambah Data Penerbit 
            </button>
            <div class="card">
                <table class="table table-striped">
                    <thead>
                        <th>No.</th>
                        <th>Nama Penerbit</th>
                        <th>Alamat</th>
                        <th>Kota</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </thead>
                    <tbody>
                        @foreach ($penerbit as $index=>$p)
                        <tr>
                            <td align="center" scope="row">{{ $index + $penerbit->firstItem() }}</td>
                            <td>{{$p->nama_penerbit}}</td>
                            <td>{{$p->alamat}}</td>
                            <td>{{$p->kota}}</td>
                            <td>{{$p->hp}}</td>
                            <td align="center">
                                <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#modalPenerbitEdit{{$p->id_penerbit}}"> 
                                    Edit
                                </button>
                                <!-- Awal Modal EDIT data Penerbit -->
                                <div class="modal fade" id="modalPenerbitEdit{{$p->id_penerbit}}" tabindex="-1" role="dialog" aria-labelledby="modalPenerbitEditLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalPenerbitEditLabel">Form Edit Data Penerbit</h5>
                                            </div>
                                            <div class="modal-body">
                                                @if(session('success'))
                                                    <div class="alert alert-success">
                                                        {{ session('success') }}
                                                    </div>
                                                @endif
                                                <form name="formPenerbitEdit" id="formPenerbitEdit"  action="/penerbit/edit/{{ $p->id_penerbit }}?search={{ request('search') }} " method="post" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="form-group row">
                                                        <label for="nama_penerbit" class="col-sm-4 col-form-label">Nama Penerbit</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="form-control" id="nama_penerbit" name="nama_penerbit" value="{{ $p->nama_penerbit }}">
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label for="alamat" class="col-sm-4 col-form-label">Alamat</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="form-control" id="alamat" name="alamat" value="{{ $p->alamat }}">
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label for="kota" class="col-sm-4 col-form-label">Kota</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="form-control" id="kota" name="kota" value="{{ $p->kota }}">
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label for="hp" class="col-sm-4 col-form-label">Telepon</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="form-control" id="hp" name="hp" value="{{ $p->hp }}">
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button" name="tutup" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                        <button type="submit" name="penerbittambah" class="btn btn-success">Edit</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Akhir Modal EDIT data Penerbit -->

                    
                                <!-- Hapus Penerbit -->
                                <a href="/penerbit/hapus/{{ $p->id_penerbit }}?search={{ request('search') }}" onclick="return confirm('Yakin mau dihapus?')">
                                    <button class="btn btn-danger">Delete</button>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    
                    </tbody>
                </table>

                <!-- Pagination -->
                Halaman : {{ $penerbit->currentPage() }} <br />
                Jumlah Data : {{ $penerbit->total() }} <br />
                Data Per Halaman : {{ $penerbit->count() }} <br />

                <!-- Modal tambah data Penerbit -->
                <div class="modal fade" id="modalPenerbitTambah" tabindex="-1" role="dialog" aria-labelledby="modalPenerbitTambahLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalPenerbitTambahLabel">Form Input Data Penerbit</h5>
                            </div>
                            <div class="modal-body">
                                <form name="formPenerbittambah" id="formPenerbittambah"  action="/penerbit/tambah" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="search" value="{{ request('search') }}">
                                    <div class="form-group row">
                                        <label for="nama_penerbit" class="col-sm-4 col-form-label">Nama Penerbit</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" id="nama_penerbit" name="nama_penerbit" placeholder="Masukkan Nama Penerbit">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="alamat" class="col-sm-4 col-form-label">Alamat</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" id="alamat" name="alamat" placeholder="Masukkan Alamat Penerbit">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="kota" class="col-sm-4 col-form-label">Nama Kota</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" id="kota" name="kota" placeholder="Masukkan Nama Kota">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="hp" class="col-sm-4 col-form-label">Telepon</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" id="hp" name="hp" placeholder="Masukkan Nomor Telepon">
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" name="tutup" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                        <button type="submit" name="Penerbittambah" class="btn btn-success">Tambah</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Akhir Modal tambah data Penerbit -->

            </div>
        </div>
    </div>
@endsection
