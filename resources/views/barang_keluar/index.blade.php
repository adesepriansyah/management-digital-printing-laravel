@extends('layouts.app')

@section('title', 'Barang Keluar')

@section('content')
<a href="{{ url('/barang-keluar/tambah') }}" class="btn btn-primary btn-sm mb-3"><i class="bi bi-plus-lg"></i> Tambah Data</a>

        <table class="table table-bordered">
            <thead class="table-secondary">
                <tr>
                    <th width="50">No</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Keterangan</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barangKeluar as $b)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ date('d-m-Y', strtotime($b->tanggal)) }}</td>
                    <td>{{ $b->produk->nama_produk }}</td>
                    <td>{{ $b->qty }} {{ $b->produk->satuan }}</td>
                    <td>{{ $b->keterangan ?? '-' }}</td>
                    <td>
                        <form action="{{ url('/barang-keluar/' . $b->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus transaksi ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada transaksi barang keluar</td>
                </tr>
                @endforelse
            </tbody>
        </table>
@endsection
