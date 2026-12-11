<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // kalau belum pilih tanggal, pakai bulan ini
        $jenis = $request->jenis ?? 'masuk';
        $dari = $request->dari ?? date('Y-m-01');
        $sampai = $request->sampai ?? date('Y-m-d');

        if ($jenis == 'keluar') {
            $data = BarangKeluar::with('produk')->whereBetween('tanggal', [$dari, $sampai])->orderBy('tanggal')->get();
        } else {
            $data = BarangMasuk::with('produk')->whereBetween('tanggal', [$dari, $sampai])->orderBy('tanggal')->get();
        }

        return view('laporan.index', compact('data', 'jenis', 'dari', 'sampai'));
    }
}
