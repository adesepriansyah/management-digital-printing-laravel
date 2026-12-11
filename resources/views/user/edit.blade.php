@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="col-md-6">
        <form action="{{ url('/user/' . $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control">
                <small class="text-muted">Kosongkan kalau password tidak diganti</small>
            </div>
            <div class="mb-3">
                <label>Role</label>
                <select name="role" class="form-select" required>
                    <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>user</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>admin</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ url('/user') }}" class="btn btn-secondary">Batal</a>
        </form>
</div>
@endsection
