@extends('layout.app')

@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Data penerbit</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-success" href=" {{ route('penerbit.tambah') }}"> Create</a>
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
            <th>ID penerbit</th>
            <th>nama</th>
            <th>alamat</th>
            <th>kota</th>
            <th>telepon</th>
            <th width="280px">Action</th>
        </tr>
        @foreach ($penerbit as $p)
        <tr>
            <td>{{$p->id_penerbit}}</td>
            <td>{{$p->nama}}</td>
            <td>{{$p->alamat}}</td>
            <td>{{$p->kota}}</td>
            <td>{{$p->telepon}}</td>
            <td>
                <a class="btn btn-primary" href="{{ route('penerbit.edit', $p->id)}}">Edit</a>
                <form action="{{route('penerbit.destroy', $p->id)}}" method="POST">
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