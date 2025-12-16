<?php

namespace App\Models;

use Illuminate\Database\Eloquent\factories\Hasfactory;
use Illuminate\Database\Eloquent\Model;

class transaksi extends Model
{
     use Hasfactory;

    // kolom/field yang boleh di isi
    protected $fillabel = ['id', 'tanggal_transaksi', 'jumlah', 'total_harga', 'id_produk', 'id_pembeli'];
    public $timestamp = true;

    public function produk()
    {
     return $this->belongsTo(produk::class, 'id_produk');
    }
    public function pembeli()
    {
        return $this->belongsTo(pembeli::class, 'id_pembeli');
    }
}
