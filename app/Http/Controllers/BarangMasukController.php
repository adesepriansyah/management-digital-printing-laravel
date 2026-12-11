<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\Produk;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index()
    {
        $barangMasuk = BarangMasuk::with('produk')->latest()->get();
        return view('barang_masuk.index', compact('barangMasuk'));
    }

    public function create()
    {
        $produk = Produk::orderBy('nama_produk')->get();
        return view('barang_masuk.create', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'qty' => 'required|integer|min:1',
            'tanggal' => 'required|date',
        ]);

        BarangMasuk::create([
            'produk_id' => $request->produk_id,
            'qty' => $request->qty,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
        ]);

        // stok produk ditambah
        $produk = Produk::find($request->produk_id);
        $produk->stok = $produk->stok + $request->qty;
        $produk->save();

        return redirect('/barang-masuk')->with('success', 'Barang masuk berhasil disimpan');
    }

    public function destroy($id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);
        $produk = Produk::find($barangMasuk->produk_id);

        // biar stok tidak minus
        if ($produk->stok < $barangMasuk->qty) {
            return redirect('/barang-masuk')->with('error', 'Transaksi tidak bisa dihapus karena stok produk sudah terpakai');
        }

        $produk->stok = $produk->stok - $barangMasuk->qty;
        $produk->save();
        $barangMasuk->delete();

        return redirect('/barang-masuk')->with('success', 'Transaksi berhasil dihapus dan stok sudah dikurangi');
    }
}
