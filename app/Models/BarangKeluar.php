<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    protected $fillable = ['produk_id', 'qty', 'tanggal', 'keterangan'];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
