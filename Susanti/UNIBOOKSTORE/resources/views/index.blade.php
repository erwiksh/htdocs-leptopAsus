@extends('layout.app')

@section('content')
<div class="row">
    <div class="col-lg-6 margin-tb">
        <div class="pull-left">
            <h2>Data Buku</h2>
        </div>
        <div class="pull-right">
        </div>
    </div>
    <div class="col-lg-6 margin-tb">
        <form class="d-none d-sm-inline-block form-inline float-right mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search" role="search" method="GET" action="{{ route('search') }}">
            <div class="input-group">
                <input type="search" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2" name="query">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search fa-sm"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<br>
@if ($message = Session::get('success'))
    <div class="alert alert-success">
        <p>{{ $message }}</p>
    </div>
@endif
<table class="table table-bordered">
    <tr>
        <th>ID Buku</th>
        <th>Kategori</th>
        <th>Nama buku</th>
        <th>Harga</th>
        <th>Stok</th>
        <th width="280px">Action</th>
    </tr>
    @foreach ($buku as $b)
    <tr>
        <td>{{$b->id_buku}}</td>
        <td>{{$b->kategori}}</td>
        <td>{{$b->nama}}</td>
        <td>{{$b->harga}}</td>
        <td>{{$b->stok}}</td>
        <td>
            <form action="{{ route('buku.buy', ['b' => $b->id]) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-primary">Beli</button>
            </form>
        </td>
    </tr>
@endforeach
</table>
@endsection
