@extends('layout.app')
@section('cari')
    <a class="nav-link" data-widget="navbar-search" href="#" role="button">
        <i class="fas fa-search"></i>
    </a>
    <div class="navbar-search-block">
        <form class="form-inline" role="search" method ="GET" action="/buku/cari">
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
@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="col-12">
            <div class="card">
                <table class="table table-striped">
                    <thead>
                        <th>No.</th>
                        <th>Kode Buku</th>
                        <th>Judul</th>
                        <th>Penerbit</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                    </thead>
                    <tbody>
                        @foreach ($buku as $index=>$bk)
                            <tr>
                                <td align="center" scope="row">{{ $index + $buku->firstItem() }}</td>
                                <td>{{$bk->kode_buku}}</td>
                                <td>{{$bk->judul}}</td>
                                <td>{{$bk->penerbit}}</td>
                                <td>{{$bk->kategori}}</td>
                                <td>{{$bk->harga}}</td>
                                <td>{{$bk->stok}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <!--awal pagination-->
                Halaman : {{ $buku->currentPage() }} <br />
                Jumlah Data : {{ $buku->total() }} <br />
                Data Per Halaman : {{ $buku->perPage() }} <br />
                <!--akhir pagination-->


            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>
@endsection
