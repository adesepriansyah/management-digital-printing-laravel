<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // menu user cuma boleh dibuka admin
    private function cekAdmin()
    {
        if (Auth::user()->role != 'admin') {
            abort(403, 'Hanya admin yang boleh membuka halaman ini');
        }
    }

    public function index()
    {
        $this->cekAdmin();
        $users = User::orderBy('id')->get();
        return view('user.index', compact('users'));
    }

    public function create()
    {
        $this->cekAdmin();
        return view('user.create');
    }

    public function store(Request $request)
    {
        $this->cekAdmin();
        $request->validate([
            'username' => 'required|min:3|max:50|unique:users,username',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,user',
        ]);

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect('/user')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $this->cekAdmin();
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $this->cekAdmin();
        $request->validate([
            'username' => 'required|min:3|max:50|unique:users,username,' . $id,
            'password' => 'nullable|min:6',
            'role' => 'required|in:admin,user',
        ]);

        $user = User::findOrFail($id);
        $user->username = $request->username;
        $user->role = $request->role;

        // password cuma diganti kalau diisi
        if ($request->password != '') {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return redirect('/user')->with('success', 'User berhasil diubah');
    }

    public function destroy($id)
    {
        $this->cekAdmin();

        if ($id == Auth::id()) {
            return redirect('/user')->with('error', 'Tidak bisa menghapus akun yang sedang dipakai');
        }

        User::findOrFail($id)->delete();
        return redirect('/user')->with('success', 'User berhasil dihapus');
    }
}
