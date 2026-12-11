<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\Produk;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    public function index()
    {
        $barangKeluar = BarangKeluar::with('produk')->latest()->get();
        return view('barang_keluar.index', compact('barangKeluar'));
    }

    public function create()
    {
        $produk = Produk::orderBy('nama_produk')->get();
        return view('barang_keluar.create', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'qty' => 'required|integer|min:1',
            'tanggal' => 'required|date',
        ]);

        $produk = Produk::find($request->produk_id);

        // cek dulu stoknya cukup atau tidak
        if ($request->qty > $produk->stok) {
            return back()->withInput()->with('error', 'Stok tidak cukup. Stok ' . $produk->nama_produk . ' saat ini: ' . $produk->stok);
        }

        BarangKeluar::create([
            'produk_id' => $request->produk_id,
            'qty' => $request->qty,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
        ]);

        // stok produk dikurangi
        $produk->stok = $produk->stok - $request->qty;
        $produk->save();

        return redirect('/barang-keluar')->with('success', 'Barang keluar berhasil disimpan');
    }

    public function destroy($id)
    {
        $barangKeluar = BarangKeluar::findOrFail($id);

        // stok dikembalikan lagi
        $produk = Produk::find($barangKeluar->produk_id);
        $produk->stok = $produk->stok + $barangKeluar->qty;
        $produk->save();

        $barangKeluar->delete();

        return redirect('/barang-keluar')->with('success', 'Transaksi berhasil dihapus dan stok sudah dikembalikan');
    }
}
