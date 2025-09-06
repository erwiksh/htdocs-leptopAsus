<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\buku;
use App\Models\penerbit;


class AdminController extends Controller
{
    public function bukuAdmin()
    {
        $buku = buku::all();
        $penerbit = penerbit::all();
        return view('buku/index', ['buku' => $buku, 'penerbit' => $penerbit]);
    }

    public function search(Request $request)
    {
    $query = $request->input('query');
    
    $buku = buku::where('nama', 'like', '%' . $query . '%')
                 ->orWhere('id_buku', 'like', '%' . $query . '%')
                 ->orWhere('kategori', 'like', '%' . $query . '%')
                 ->orWhere('harga', 'like', '%' . $query . '%')
                 ->orWhere('stok', 'like', '%' . $query . '%')
                 ->orWhere('penerbit_id', 'like', '%' . $query . '%')
                 ->get();

    return view('index', ['buku' => $buku]);
    }

    
    
    public function create(Request $request)
    {
        $buku = buku::all();
        $penerbit = penerbit::all();
        return view('buku/create', ['buku' => $buku, 'penerbit' => $penerbit]);
    }

    public function store(Request $request)
    {
        $buku = new buku;
        $buku->id_buku = $request->id_buku;
        $buku->nama = $request->nama;
        $buku->kategori = $request->kategori;
        $buku->harga = $request->harga;
        $buku->stok = $request->stok;
        $buku->penerbit_id = $request->penerbit;
        $buku->save();
        return redirect()->route('buku.admin');

    }

    public function destroy(buku $buku)
    {
        $buku->delete();
        return redirect()->route('buku.admin');
    }

    public function edit($id)
    {
        $buku = buku::findOrFail($id);
        $penerbit = penerbit::all();

        return view('buku.edit')->with(['buku' => $buku, 'penerbit' => $penerbit]);
    }

    public function update(Request $request, $id)
    {
        $buku = buku::find($id);
        buku::findOrFail($id)->update($request->all());

        return redirect()->route('buku.admin');
    }

    public function penerbitAdmin()
    {
        $penerbit = penerbit::all();
        return view('penerbit/index', ['penerbit' => $penerbit]);
    }
    public function tambah(Request $request)
    {
        $penerbit = penerbit::all();
        return view('penerbit/create', ['penerbit' => $penerbit]);
    }

    public function tambahsimpan(Request $request)
    {
        $penerbit = new penerbit;
        $penerbit->id_penerbit = $request->id_penerbit;
        $penerbit->nama = $request->nama;
        $penerbit->alamat = $request->alamat;
        $penerbit->kota = $request->kota;
        $penerbit->telepon = $request->telepon;
        $penerbit->save();
        return redirect()->route('penerbit.admin');

    }

    public function destroypenerbit(penerbit $penerbit)
    {
        $penerbit->delete();

        return redirect()->route('penerbit.admin');
    }

    public function editpenerbit($id)
    {
        $penerbit = penerbit::findOrFail($id);

        return view('penerbit/edit')->with(['penerbit' => $penerbit]);
    }

    public function updatepenerbit(Request $request, $id)
    {
        $penerbit = penerbit::find($id);
        penerbit::findOrFail($id)->update($request->all());

        return redirect()->route('penerbit.admin');
    }
    public function pengadaan(Request $request)
    {
        $buku = Buku::orderBy('stok', 'asc')->get();
        $penerbit = penerbit::all();
        return view('pengadaan/pengadaan', ['buku' => $buku, 'penerbit' => $penerbit]);
    }
}
