@extends('layout.spp')
@section('navSiswa')
Pembayaran
@endsection
@section('siswa') 
<div class="add">
    <a class="nav-link" href="{{ url('/tambahpembayaran') }}">
        <button class="add-button">Tambahkan Data</button>
    </a>
</div>  

<div class="table-container">
    <!-- Table -->
    <table class="bordered-table">
        <thead>
            <tr>
                <th>Tanggal Pembayaran</th>
                <th>Bulan</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td></td>
                <td>Januari</td>
                <td>Rp 60.000,00</td>
                <td>
                    @php
                    $status_pembayaran = 'lunas'; // Ganti dengan status pembayaran aktual
                    $waktu_pembayaran = 'terlambat'; // Ganti dengan status waktu pembayaran aktual (misalnya 'terlambat' atau 'belum terlambat')
                    @endphp
            
                    @if ($status_pembayaran === 'lunas')
                        <button class="btn btn-success">Dibayar</button>
                    @elseif ($status_pembayaran === 'belum_lunas' && $waktu_pembayaran === 'belum_terlambat')
                        <button class="btn btn-danger">Belum Dibayar</button>
                    @elseif ($status_pembayaran === 'belum_lunas' && $waktu_pembayaran === 'terlambat')
                        <button class="btn btn-warning">Belum Dibayar (Terlambat)</button>
                    @endif
                </td>
            </tr>
            
            <tr>
                <td></td>
                <td>Februari</td>
                <td>Rp 60.000,00</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td>Maret</td>
                <td>Rp 60.000,00</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td>April</td>
                <td>Rp 60.000,00</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td>Maret</td>
                <td>Rp 60.000,00</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td>April</td>
                <td>Rp 60.000,00</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td>Mei</td>
                <td>Rp 60.000,00</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td>Juni</td>
                <td>Rp 60.000,00</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td>Juli</td>
                <td>Rp 60.000,00</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td>Agustus</td>
                <td>Rp 60.000,00</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td>September</td>
                <td>Rp 60.000,00</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td>Oktober</td>
                <td>Rp 60.000,00</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td>November</td>
                <td>Rp 60.000,00</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td>Desember</td>
                <td>Rp 60.000,00</td>
                <td></td>
            </tr>
        </tbody>
    </table>
    <!-- End Table -->

    <!-- Page Nation -->
    <nav class="pagination-container" aria-label="Page navigation example">
        <ul class="pagination justify-content-start">
            <li class="page-item">
                <a class="page-link" href="#" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>
            <li class="page-item"><a class="page-link" href="#">1</a></li>
            <li class="page-item">
                <a class="page-link" href="#" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
    <!-- End Page Nation -->
</div>
@endsection

@section('as')
Sebagai Siswa
@endsection
