@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<p>Selamat datang, <b>{{ Auth::user()->username }}</b></p>

<div class="row">
    <div class="col-md-3">
        <div class="card card-info bg-primary mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0">{{ $jumlahProduk }}</h3>
                    Produk
                </div>
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-info bg-success mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0">{{ $jumlahVendor }}</h3>
                    Vendor
                </div>
                <i class="bi bi-truck"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-info bg-warning mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0">{{ $totalMasuk }}</h3>
                    Barang Masuk
                </div>
                <i class="bi bi-box-arrow-in-down"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-info bg-danger mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0">{{ $totalKeluar }}</h3>
                    Barang Keluar
                </div>
                <i class="bi bi-box-arrow-up"></i>
            </div>
        </div>
    </div>
</div>

<h5 class="mt-3">Stok Hampir Habis</h5>
<p class="text-muted">Produk yang stoknya sudah sama atau di bawah stok minimum.</p>
<table class="table table-bordered">
    <thead>
        <tr>
            <th width="50">No</th>
            <th>Nama Produk</th>
            <th width="120">Stok</th>
            <th width="120">Minimum</th>
        </tr>
    </thead>
    @foreach ($stokMenipis as $p)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $p->nama_produk }}</td>
        <td class="text-danger fw-bold">{{ $p->stok }} {{ $p->satuan }}</td>
        <td>{{ $p->stok_minimum }} {{ $p->satuan }}</td>
    </tr>
    @endforeach
    @if (count($stokMenipis) == 0)
    <tr>
        <td colspan="4" class="text-center">Tidak ada</td>
    </tr>
    @endif
</table>
@endsection
