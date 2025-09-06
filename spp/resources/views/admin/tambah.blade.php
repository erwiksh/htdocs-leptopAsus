@extends('layout.adminSPP')
@section('navSiswa')
Form Pembayaran SPP
@endsection
@section('siswa') 

    <div class="container-tambah">
        <form action="#" method="post">
            <label for="nisn">NISN:</label>
            <input type="text" id="nisn" name="nisn" required>

            <label for="bulan">Bulan:</label>
            <select id="bulan" name="bulan" required>
                <option value="januari">Januari</option>
                <option value="februari">Februari</option>
                <option value="maret">Maret</option>
                <!-- tambahkan bulan-bulan lainnya sesuai kebutuhan -->

            </select>

            <label for="jumlah">Jumlah Pembayaran:</label>
            <input type="text" id="jumlah" name="jumlah" required>

            <label for="metode">Metode Pembayaran:</label>
            <select id="metode" name="metode" required>
                <option value="transfer">Transfer</option>
                <option value="tunai">Tunai</option>
                <!-- tambahkan metode pembayaran lainnya sesuai kebutuhan -->

            </select>

            <button type="submit">Bayar</button>
        </form>
    </div>



@endsection

@section('as')
Sebagai Admin
@endsection
