<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\Produk;
use App\Models\Vendor;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahProduk = Produk::count();
        $jumlahVendor = Vendor::count();
        $totalMasuk = BarangMasuk::sum('qty');
        $totalKeluar = BarangKeluar::sum('qty');

        // produk yang stoknya sudah sampai batas minimum
        $stokMenipis = Produk::whereColumn('stok', '<=', 'stok_minimum')->orderBy('stok')->get();

        return view('dashboard', compact('jumlahProduk', 'jumlahVendor', 'totalMasuk', 'totalKeluar', 'stokMenipis'));
    }
}
