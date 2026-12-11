<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = ['nama_vendor', 'kontak', 'alamat'];

    // 1 vendor bisa punya banyak produk
    public function produk()
    {
        return $this->hasMany(Produk::class);
    }
}
