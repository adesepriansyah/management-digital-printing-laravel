@extends('layouts.app')

@section('title', 'Tambah Vendor')

@section('content')
<div class="col-md-6">
        <form action="{{ url('/vendor') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nama Vendor</label>
                <input type="text" name="nama_vendor" class="form-control" value="{{ old('nama_vendor') }}" required>
            </div>
            <div class="mb-3">
                <label>Kontak</label>
                <input type="text" name="kontak" class="form-control" value="{{ old('kontak') }}" required>
            </div>
            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ url('/vendor') }}" class="btn btn-secondary">Batal</a>
        </form>
</div>
@endsection
