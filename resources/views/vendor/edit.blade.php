@extends('layouts.app')

@section('title', 'Edit Vendor')

@section('content')
<div class="col-md-6">
        <form action="{{ url('/vendor/' . $vendor->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Nama Vendor</label>
                <input type="text" name="nama_vendor" class="form-control" value="{{ old('nama_vendor', $vendor->nama_vendor) }}" required>
            </div>
            <div class="mb-3">
                <label>Kontak</label>
                <input type="text" name="kontak" class="form-control" value="{{ old('kontak', $vendor->kontak) }}" required>
            </div>
            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $vendor->alamat) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ url('/vendor') }}" class="btn btn-secondary">Batal</a>
        </form>
</div>
@endsection
