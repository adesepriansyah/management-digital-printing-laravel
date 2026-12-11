<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Vendor;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::with('vendor')->orderBy('id', 'desc')->get();
        return view('produk.index', compact('produk'));
    }

    public function create()
    {
        $vendor = Vendor::orderBy('nama_vendor')->get();
        return view('produk.create', compact('vendor'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|max:100',
            'vendor_id' => 'required|exists:vendors,id',
            'satuan' => 'required|max:20',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'vendor_id' => $request->vendor_id,
            'satuan' => $request->satuan,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'stok_minimum' => $request->stok_minimum,
        ]);

        return redirect('/produk')->with('success', 'Data produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $vendor = Vendor::orderBy('nama_vendor')->get();
        return view('produk.edit', compact('produk', 'vendor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|max:100',
            'vendor_id' => 'required|exists:vendors,id',
            'satuan' => 'required|max:20',
            'harga' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        // stok tidak diubah disini
        $produk = Produk::findOrFail($id);
        $produk->nama_produk = $request->nama_produk;
        $produk->vendor_id = $request->vendor_id;
        $produk->satuan = $request->satuan;
        $produk->harga = $request->harga;
        $produk->stok_minimum = $request->stok_minimum;
        $produk->save();

        return redirect('/produk')->with('success', 'Data produk berhasil diubah');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->barangMasuk()->count() > 0 || $produk->barangKeluar()->count() > 0) {
            return redirect('/produk')->with('error', 'Produk tidak bisa dihapus karena sudah punya transaksi');
        }

        $produk->delete();
        return redirect('/produk')->with('success', 'Data produk berhasil dihapus');
    }
}
