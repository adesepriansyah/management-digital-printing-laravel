@extends('layouts.app')

@section('title', 'Tambah Barang Masuk')

@section('content')
<div class="col-md-6">
        <form action="{{ url('/barang-masuk') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Produk</label>
                <select name="produk_id" class="form-select" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($produk as $p)
                        <option value="{{ $p->id }}" {{ old('produk_id') == $p->id ? 'selected' : '' }}>{{ $p->nama_produk }} (stok: {{ $p->stok }} {{ $p->satuan }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Qty</label>
                <input type="number" name="qty" class="form-control" min="1" value="{{ old('qty') }}" required>
            </div>
            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
            </div>
            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3" placeholder="contoh: restock dari vendor">{{ old('keterangan') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ url('/barang-masuk') }}" class="btn btn-secondary">Batal</a>
        </form>
</div>
@endsection
