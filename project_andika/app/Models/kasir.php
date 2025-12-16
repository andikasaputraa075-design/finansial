<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\factories\Hasfactory;


class kasir extends Model
{
    use Hasfactory;

    protected $fillabel = ['id', 'nama_pemesanan', 'telepon', 'menu', 'foto', 'harga', 'jumlah', 'total_harga'];
    public $timestamp = true;

    public function kasir()
    {
     return $this->hasMany(kasir::class);
    }
}
