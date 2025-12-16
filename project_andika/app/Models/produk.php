<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\factories\Hasfactory;


class produk extends Model
{
    use Hasfactory;

    protected $fillabel = ['id', 'nama_produk', 'harga', 'stok'];
    public $timestamp = true;

    public function transaksi()
    {
     return $this->hasMany(transaksi::class, 'id_produk');
    }
}
