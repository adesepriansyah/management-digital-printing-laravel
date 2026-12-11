@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<form action="{{ url('/laporan') }}" method="GET" class="row g-2 mb-3 no-print">
    <div class="col-md-3">
        <label>Jenis</label>
        <select name="jenis" class="form-select">
            <option value="masuk" {{ $jenis == 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
            <option value="keluar" {{ $jenis == 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
        </select>
    </div>
    <div class="col-md-3">
        <label>Dari Tanggal</label>
        <input type="date" name="dari" class="form-control" value="{{ $dari }}">
    </div>
    <div class="col-md-3">
        <label>Sampai Tanggal</label>
        <input type="date" name="sampai" class="form-control" value="{{ $sampai }}">
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <button type="submit" class="btn btn-primary me-2"><i class="bi bi-search"></i> Tampilkan</button>
        <button type="button" class="btn btn-success" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
    </div>
</form>

<div class="text-center mb-3">
    <h5 class="mb-0">Laporan Barang {{ $jenis == 'keluar' ? 'Keluar' : 'Masuk' }}</h5>
    <small>Periode {{ date('d-m-Y', strtotime($dari)) }} s/d {{ date('d-m-Y', strtotime($sampai)) }}</small>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th width="50">No</th>
            <th>Tanggal</th>
            <th>Produk</th>
            <th>Qty</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($data as $d)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ date('d-m-Y', strtotime($d->tanggal)) }}</td>
            <td>{{ $d->produk->nama_produk }}</td>
            <td>{{ $d->qty }} {{ $d->produk->satuan }}</td>
            <td>{{ $d->keterangan ?? '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Tidak ada transaksi pada tanggal ini</td>
        </tr>
        @endforelse
    </tbody>
</table>

<p>Jumlah transaksi: <b>{{ count($data) }}</b></p>
@endsection
