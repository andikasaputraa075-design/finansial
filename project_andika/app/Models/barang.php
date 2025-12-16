<?php

namespace App\Models;

use Illuminate\Database\Eloquent\factories\Hasfactory;
use Illuminate\Database\Eloquent\Model;

class barang extends Model
{
     use Hasfactory;

    // kolom/field yang boleh di isi
    protected $fillabel = ['id', 'nama_barang', 'harga', 'stok', 'id_suplier'];
    public $timestamp = true;

    public function Suplier()
    {
     return $this->belongsTo(Suplier::class, 'id_suplier');
    }
}
