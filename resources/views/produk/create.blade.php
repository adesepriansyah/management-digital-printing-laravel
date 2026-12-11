@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="col-md-6">
        <form action="{{ url('/produk') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk') }}" required>
            </div>
            <div class="mb-3">
                <label>Vendor</label>
                <select name="vendor_id" class="form-select" required>
                    <option value="">-- Pilih Vendor --</option>
                    @foreach ($vendor as $v)
                        <option value="{{ $v->id }}" {{ old('vendor_id') == $v->id ? 'selected' : '' }}>{{ $v->nama_vendor }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Satuan</label>
                <select name="satuan" class="form-select" required>
                    @foreach (['pcs', 'lembar', 'meter', 'roll', 'rim', 'liter', 'box'] as $s)
                        <option value="{{ $s }}" {{ old('satuan', 'pcs') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control" min="0" value="{{ old('harga') }}" required>
            </div>
            <div class="mb-3">
                <label>Stok Awal</label>
                <input type="number" name="stok" class="form-control" min="0" value="{{ old('stok', 0) }}" required>
            </div>
            <div class="mb-3">
                <label>Stok Minimum</label>
                <input type="number" name="stok_minimum" class="form-control" min="0" value="{{ old('stok_minimum', 5) }}" required>
                <small class="text-muted">Kalau stok sudah sampai angka ini, produk muncul di peringatan dashboard</small>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ url('/produk') }}" class="btn btn-secondary">Batal</a>
        </form>
</div>
@endsection
