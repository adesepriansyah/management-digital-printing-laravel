<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendor = Vendor::orderBy('id', 'desc')->get();
        return view('vendor.index', compact('vendor'));
    }

    public function create()
    {
        return view('vendor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_vendor' => 'required|max:100',
            'kontak' => 'required|max:20',
            'alamat' => 'required',
        ]);

        Vendor::create([
            'nama_vendor' => $request->nama_vendor,
            'kontak' => $request->kontak,
            'alamat' => $request->alamat,
        ]);

        return redirect('/vendor')->with('success', 'Data vendor berhasil ditambahkan');
    }

    public function edit($id)
    {
        $vendor = Vendor::findOrFail($id);
        return view('vendor.edit', compact('vendor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_vendor' => 'required|max:100',
            'kontak' => 'required|max:20',
            'alamat' => 'required',
        ]);

        $vendor = Vendor::findOrFail($id);
        $vendor->nama_vendor = $request->nama_vendor;
        $vendor->kontak = $request->kontak;
        $vendor->alamat = $request->alamat;
        $vendor->save();

        return redirect('/vendor')->with('success', 'Data vendor berhasil diubah');
    }

    public function destroy($id)
    {
        $vendor = Vendor::findOrFail($id);

        // cek dulu masih dipakai produk atau tidak
        if ($vendor->produk()->count() > 0) {
            return redirect('/vendor')->with('error', 'Vendor tidak bisa dihapus karena masih dipakai oleh produk');
        }

        $vendor->delete();
        return redirect('/vendor')->with('success', 'Data vendor berhasil dihapus');
    }
}
