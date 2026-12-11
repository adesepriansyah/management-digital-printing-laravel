@extends('layouts.app')

@section('title', 'Data Produk')

@section('content')
<a href="{{ url('/produk/tambah') }}" class="btn btn-primary btn-sm mb-3"><i class="bi bi-plus-lg"></i> Tambah Data</a>

        <table class="table table-bordered">
            <thead class="table-secondary">
                <tr>
                    <th width="50">No</th>
                    <th>Nama Produk</th>
                    <th>Vendor</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produk as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->nama_produk }}</td>
                    <td>{{ $p->vendor->nama_vendor }}</td>
                    <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                    <td class="{{ $p->stok <= $p->stok_minimum ? 'text-danger fw-bold' : '' }}">{{ $p->stok }} {{ $p->satuan }}</td>
                    <td>
                        <a href="{{ url('/produk/' . $p->id . '/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ url('/produk/' . $p->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data produk</td>
                </tr>
                @endforelse
            </tbody>
        </table>
@endsection
