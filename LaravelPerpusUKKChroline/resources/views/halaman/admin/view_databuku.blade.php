@extends('layout.app')
@section('cari')
    <a class="nav-link" data-widget="navbar-search" href="/buku/admin/cari" role="button">
        <i class="fas fa-search"></i>
    </a>
    <div class="navbar-search-block">
        <form class="form-inline" role="search" method ="GET" action="/buku/admin/cari">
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
        <button type="button" class="mb-2 btn btn-primary" data-toggle="modal" data-target="#modalBukuTambah"> 
            Tambah Data Buku 
        </button>
        <div class="card">
            <p>
                <table class="table table-striped">
                    <thead>
                        <th>Kode Buku</th>
                        <th>Judul</th>
                        <th>Penerbit</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </thead>
                    <tbody>
                        @foreach ($buku as $index=>$bk)
                            <tr>
                                <td>{{$bk->kode_buku}}</td>
                                <td>{{$bk->judul}}</td>
                                <td>{{$bk->penerbit}}</td>
                                <td>{{$bk->kategori}}</td>
                                <td>{{$bk->harga}}</td>
                                <td>{{$bk->stok}}</td>
                                <td align="center">
                                
                                    <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#modalBukuEdit{{$bk->id_buku}}"> 
                                        Edit
                                    </button>
                                     <!-- Awal Modal EDIT data Buku -->
                                    <div class="modal fade" id="modalBukuEdit{{$bk->id_buku}}" tabindex="-1" role="dialog" aria-labelledby="modalBukuEditLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalBukuEditLabel">Form Edit Data Buku</h5>
                                                </div>
                                                <div class="modal-body">
            
                                                    <form name="formbukuedit" id="formbukuedit"  action="/buku/edit/{{ $bk->id_buku }}?search={{ request('search') }} " method="post" enctype="multipart/form-data">
                                                        @csrf
                                                        {{ method_field('PUT') }}
                                                        <div class="form-group row">
                                                            <label for="id_buku" class="col-sm-4 col-form-label">Kode Buku</label>
                                                            <div class="col-sm-8">
                                                                <input type="text" class="form-control" id="kode_buku" name="kode_buku" placeholder="Masukan Kode Buku" value="{{ $bk->kode_buku}}">
                                                            </div>
                                                        </div>
            
                                                        <p>
                                                        <div class="form-group row">
                                                            <label for="judul" class="col-sm-4 col-form-label">Judul Buku</label>
                                                            <div class="col-sm-8">
                                                                <input type="text" class="form-control" id="judul" name="judul" value="{{ $bk->judul}}">
                                                            </div>
                                                        </div>
            
                                                        <p>
                                                        <div class="form-group row">
                                                            <label for="penerbit" class="col-sm-4 col-form-label">Nama Penerbit</label>
                                                            <div class="col-sm-8">
                                                                <input type="text" class="form-control" id="penerbit" name="penerbit" value="{{ $bk->penerbit}}">
                                                            </div>
                                                        </div>
            
                                                        <p>
                                                        <div class="form-group row">
                                                            <label for="kategori" class="col-sm-4 col-form-label">Kategori</label>
                                                            <div class="col-sm-8">
                                                                <input type="text" class="form-control" id="kategori" name="kategori" value="{{ $bk->kategori}}">
                                                            </div>
                                                        </div>

                                                        
                                                        <p>
                                                            <div class="form-group row">
                                                                <label for="harga" class="col-sm-4 col-form-label">Harga</label>
                                                                <div class="col-sm-8">
                                                                    <input type="text" class="form-control" id="harga" name="harga" value="{{ $bk->harga}}">
                                                                </div>
                                                            </div>

                                                            <p>
                                                                <div class="form-group row">
                                                                    <label for="stok" class="col-sm-4 col-form-label">Stok</label>
                                                                    <div class="col-sm-8">
                                                                        <input type="text" class="form-control" id="stok" name="stok" value="{{ $bk->stok}}">
                                                                    </div>
                                                                </div>   
            
                                                        <p>
                                                        <div class="modal-footer">
                                                            <button type="button" name="tutup" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                            <button type="submit" name="bukutambah" class="btn btn-success">Edit</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Akhir Modal EDIT data buku -->
                                    |
                                    <a href="/buku/hapus/{{$bk->id_buku}}?search={{ request('search') }}" onclick="return confirm('Yakin mau dihapus?')">
                                        <button class="btn-danger">
                                            Delete
                                        </button>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
        
            <!--awal pagination-->
            Halaman : {{ $buku->currentPage() }} <br />
            Jumlah Data : {{ $buku->total() }} <br />
            Data Per Halaman : {{ $buku->perPage() }} <br />
            <!--akhir pagination-->
        
            <!-- Awal Modal tambah data Buku -->
            <div class="modal fade" id="modalBukuTambah" tabindex="-1" role="dialog" aria-labelledby="modalBukuTambahLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalBukuTambahLabel">Form Input Data Buku</h5>
                        </div>
                        <div class="modal-body">
                            <form name="formbukutambah" id="formbukutambah"  action="/buku/tambah" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="search" value="{{ request('search') }}">
                                <div class="form-group row">
                                    <label for="id_buku" class="col-sm-4 col-form-label">Kode Buku</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="kode_buku" name="kode_buku" placeholder="Masukan Kode Buku">
                                    </div>
                                </div>
        
                                <p>
                                <div class="form-group row">
                                    <label for="judul" class="col-sm-4 col-form-label">Judul Buku</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukan Judul Buku">
                                    </div>
                                </div>
        
                                <p>
                                <div class="form-group row">
                                    <label for="penerbit" class="col-sm-4 col-form-label">Nama Penerbit</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="penerbit" name="penerbit" placeholder="Masukan Nama Penerbit">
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
                                    <button type="button" name="tutup" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                    <button type="submit" name="bukutambah" class="btn btn-success">Tambah</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Akhir Modal tambah data buku -->

        </div>
    </div>
</div><!-- /.container-fluid -->    
    
@endsection