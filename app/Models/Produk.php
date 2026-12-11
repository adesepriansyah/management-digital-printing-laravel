<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = ['vendor_id', 'nama_produk', 'satuan', 'harga', 'stok', 'stok_minimum'];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function barangMasuk()
    {
        return $this->hasMany(BarangMasuk::class);
    }

    public function barangKeluar()
    {
        return $this->hasMany(BarangKeluar::class);
    }
}
