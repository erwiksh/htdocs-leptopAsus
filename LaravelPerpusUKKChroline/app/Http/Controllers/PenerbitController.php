<?php

namespace App\Http\Controllers;

use App\Models\PenerbitModel;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    //HALAMAN ADMIN bagian Penerbit//
    //method untuk tampil data penerbit
    public function penerbittampiladmin()
    {
        $datapenerbit = PenerbitModel::orderby('nama_penerbit', 'ASC')
            ->paginate(20);

        return view('halaman/admin/view_penerbit', ['penerbit' => $datapenerbit]);
    }

    //method untuk tambah data buku
    public function penerbittambah(Request $request)
    {
        $this->validate($request, [
            'nama_penerbit' => 'required',
            'alamat' => 'required',
            'kota' => 'required',
            'hp' => 'required'
        ]);

        PenerbitModel::create([
            'nama_penerbit' => $request->nama_penerbit,
            'alamat' => $request->alamat,
            'kota' => $request->kota,
            'hp' => $request->hp
        ]);

        // Jika ada parameter pencarian, tambahkan ke redirect
        $redirectUrl = '/penerbitadmin';
        if ($request->has('search')) {
            $redirectUrl .= '?search=' . $request->input('search');
        }

        return redirect($redirectUrl)->with('success', 'Data penerbit berhasil ditambahkan');
    }

    public function penerbithapus($id_penerbit, Request $request)
    {
        $datapenerbit = PenerbitModel::find($id_penerbit);
        if ($datapenerbit) {
            $datapenerbit->delete();
            return redirect('/penerbitadmin')->with('delete', 'Data penerbit berhasil dihapus');
        }

        return redirect('/penerbitadmin')->with('error', 'Penerbit tidak ditemukan');
    }

    public function penerbitedit($id_penerbit, Request $request)
    {
        $this->validate($request, [
            'nama_penerbit' => 'required',
            'alamat' => 'required',
            'kota' => 'required',
            'hp' => 'required'
        ]);

        $penerbit = PenerbitModel::find($id_penerbit);
        if ($penerbit) {
            $penerbit->nama_penerbit = $request->nama_penerbit;
            $penerbit->alamat = $request->alamat;
            $penerbit->kota = $request->kota;
            $penerbit->hp = $request->hp;
            $penerbit->save();

            // Jika ada parameter pencarian, tambahkan ke redirect
            $redirectUrl = '/penerbitadmin';
            return redirect($redirectUrl)->with('edit', 'Data penerbit berhasil diperbarui');
        }

        return redirect('/penerbitadmin')->with('error', 'Penerbit tidak ditemukan');
    }
}
