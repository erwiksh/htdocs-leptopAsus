@extends('layout.app')

@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Edit</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route('buku.admin') }}"> Back</a>
            </div>
        </div>
    </div>
    <br>
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
        
    <form action="{{ route('buku.update',$buku->id) }}" method="POST" enctype="multipart/form-data"> 
        @csrf

        @method('PUT')
        
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>id buku</strong>
                    <input type="text" name="id_buku" class="form-control" placeholder="Masukkan id buku" value="{{$buku->id_buku}}">
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>kategori</strong>
                    <input type="text" name="kategori" class="form-control" placeholder=" masukkan kategori" value="{{$buku->kategori}}">
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>nama</strong>
                    <input type="text" name="nama" class="form-control" placeholder="masukkan nama" value="{{$buku->nama}}">
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>harga</strong>
                    <input type="text" name="harga" class="form-control" placeholder=" masukkan harga" value="{{$buku->harga}}">
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>stok</strong>
                    <input type="text" name="stok" class="form-control" placeholder=" masukkan stok" value="{{$buku->stok}}">
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Penerbit</strong>
                    <select class="form-control" name="penerbit_id">
                        @foreach($penerbit as $p)
                        <option value="{{$p->id}}" @if($buku->penerbit_id == $p->id)selected @endif>{{$p->nama}}</option>
                        @endforeach
                    </select>              
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                    <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>   
    </form>
@endsection