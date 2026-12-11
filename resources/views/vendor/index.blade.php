@extends('layouts.app')

@section('title', 'Data Vendor')

@section('content')
<a href="{{ url('/vendor/tambah') }}" class="btn btn-primary btn-sm mb-3"><i class="bi bi-plus-lg"></i> Tambah Data</a>

        <table class="table table-bordered">
            <thead class="table-secondary">
                <tr>
                    <th width="50">No</th>
                    <th>Nama Vendor</th>
                    <th>Kontak</th>
                    <th>Alamat</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($vendor as $v)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $v->nama_vendor }}</td>
                    <td>{{ $v->kontak }}</td>
                    <td>{{ $v->alamat }}</td>
                    <td>
                        <a href="{{ url('/vendor/' . $v->id . '/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ url('/vendor/' . $v->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data vendor</td>
                </tr>
                @endforelse
            </tbody>
        </table>
@endsection
