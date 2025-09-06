@extends('layout.app')

@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Data book</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-success" href=" {{ route('buku.tambah') }}"> Create</a>
            </div>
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
            <th>penerbit</th>
            
            <th width="280px">Action</th>
        </tr>
        @foreach ($buku as $b)
        <tr>
            <td>{{$b->id_buku}}</td>
            <td>{{$b->kategori}}</td>
            <td>{{$b->nama}}</td>
            <td>{{$b->harga}}</td>
            <td>{{$b->stok}}</td>
            <td>{{$b->penerbit->nama}}</td>
            <td>
                <a class="btn btn-primary" href="{{ route('buku.edit', $b->id)}}">Edit</a>
                <form action="{{route('admin.destroy', $b->id)}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
            
@endsection

{{-- {{ route('buku.hapus',$b->id) }}, {{ route('buku.edit',$b->id) }} {{ route('books.create') }} --}}