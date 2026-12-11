@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
<a href="{{ url('/user/tambah') }}" class="btn btn-primary btn-sm mb-3"><i class="bi bi-plus-lg"></i> Tambah Data</a>

        <table class="table table-bordered">
            <thead class="table-secondary">
                <tr>
                    <th width="50">No</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $u->username }}</td>
                    <td>{{ $u->role }}</td>
                    <td>
                        <a href="{{ url('/user/' . $u->id . '/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ url('/user/' . $u->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
@endsection
