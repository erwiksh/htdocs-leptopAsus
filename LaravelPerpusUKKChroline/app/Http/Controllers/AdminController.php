<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

//panggil model BukuModel
use App\Models\BukuModel;
use App\Models\PenerbitModel;


class AdminController extends Controller
{

    //method untuk tampil data buku
    public function bukutampiladmin()
    {
        $databuku = BukuModel::all();

        return view('halaman/admin/view_databuku',['buku'=>$databuku]);
    }
   
    //method untuk tambah data buku
    public function bukutambah(Request $request)
    {
        $this->validate($request, [
            'kode_buku' => 'required',
            'judul' => 'required',
            'penerbit' => 'required',
            'kategori' => 'required',
            'harga' => 'required',
            'stok' => 'required'
        ]);
    
        BukuModel::create([
            'kode_buku' => $request->kode_buku,
            'judul' => $request->judul,
            'penerbit' => $request->penerbit,
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'stok' => $request->stok
        ]);

        return redirect('halaman/admin/view_databuku');
    }
    
    public function bukuhapus($id_buku, Request $request)
    {
        $databuku = BukuModel::find($id_buku);
        if ($databuku) {
            $databuku->delete();
        }

        return redirect('halaman/admin/view_databuku');
    }
    
    public function bukuedit($id_buku, Request $request)
    {
        $this->validate($request, [
            'kode_buku' => 'required',
            'judul' => 'required',
            'penerbit' => 'required',
            'kategori' => 'required',
            'harga' => 'required',
            'stok' => 'required'
        ]);
    
        $buku = BukuModel::find($id_buku);
        if (!$buku) {
            return redirect()->back()->with('error', 'Buku tidak ditemukan');
        }
    
        $buku->kode_buku = $request->kode_buku;
        $buku->judul = $request->judul;
        $buku->penerbit = $request->penerbit;
        $buku->kategori = $request->kategori;
        $buku->harga = $request->harga;
        $buku->stok = $request->stok;
        $buku->save();
    
        return redirect('halaman/admin/view_databuku')->with('success', 'Data buku berhasil diperbarui');
    }
  }    


  