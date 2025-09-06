<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\buku;

class BukuController extends Controller
{
    public function buku()
    {
        $buku = buku::all();
        return view('index', ['buku' => $buku]);
    }

    public function buy(Request $request, buku $b)
    {
        //Validasi stok 
        if ($b->stok > 0) {
            //buku berkurang
            $b->stok--;
            $b->save();

            //Redirect ke halaman sebelumnya
            return back()->with('success','Buku Telah Berhasil Dibeli');
        }else {
            //Redirect dengan pesan jika stok habis
            return back()->with('error', 'Maaf, stok buku telah habis,');
        }
    }

}