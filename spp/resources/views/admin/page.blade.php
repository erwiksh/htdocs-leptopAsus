@extends('layout.adminSPP')
@section('navSiswa')
Pembayaran
@endsection
@section('siswa') 
<div class="header">
    <a class="nav-link" href="{{ url('/tambah') }}">
        <button class="add-button">Tambahkan Data</button>
    </a>
    <div class="search-box">
        <input type="text" id="search-input" placeholder="Cari...">
        <button id="search-button"></button>
    </div>
</div>

<div class="table-container">
    <!-- Table -->
    <table class="bordered-table">
        <thead>
            <tr>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Tanggal Pembayaran</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>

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
Sebagai Admin
@endsection
