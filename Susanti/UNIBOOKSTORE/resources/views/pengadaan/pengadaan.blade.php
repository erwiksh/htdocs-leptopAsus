@extends('layout.app')

@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Data pengadaan</h2>
            </div>
            <div class="pull-right">
            </div>
        </div>
    </div>
    <br>
    <table class="table table-bordered">
        <tr>
            <th>Judul</th>
            <th>penerbit</th>
            <th>stok</th>
        </tr>
        @foreach ($buku as $b)
        <tr>
            <td>{{$b->nama}}</td>
            <td>{{$b->penerbit->nama}}</td>
            <td>{{$b->stok}}</td>
        </tr>
       @endforeach
    </table>
            
@endsection