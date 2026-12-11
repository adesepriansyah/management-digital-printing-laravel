@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="col-md-6">
        <form action="{{ url('/produk/' . $produk->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk', $produk->nama_produk) }}" required>
            </div>
            <div class="mb-3">
                <label>Vendor</label>
                <select name="vendor_id" class="form-select" required>
                    @foreach ($vendor as $v)
                        <option value="{{ $v->id }}" {{ old('vendor_id', $produk->vendor_id) == $v->id ? 'selected' : '' }}>{{ $v->nama_vendor }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Satuan</label>
                <select name="satuan" class="form-select" required>
                    @foreach (['pcs', 'lembar', 'meter', 'roll', 'rim', 'liter', 'box'] as $s)
                        <option value="{{ $s }}" {{ old('satuan', $produk->satuan) == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control" min="0" value="{{ old('harga', $produk->harga) }}" required>
            </div>
            <div class="mb-3">
                <label>Stok</label>
                <input type="number" class="form-control" value="{{ $produk->stok }}" disabled>
                <small class="text-muted">Stok berubah otomatis dari menu Barang Masuk dan Barang Keluar.</small>
            </div>
            <div class="mb-3">
                <label>Stok Minimum</label>
                <input type="number" name="stok_minimum" class="form-control" min="0" value="{{ old('stok_minimum', $produk->stok_minimum) }}" required>
                <small class="text-muted">Kalau stok sudah sampai angka ini, produk muncul di peringatan dashboard</small>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ url('/produk') }}" class="btn btn-secondary">Batal</a>
        </form>
</div>
@endsection
