<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\factories\Hasfactory;


class buku extends Model
{
    use Hasfactory;

    protected $fillabel = [ 'kode_buku','judul', 'pengarang', 'penerbit', 'tahun_terbit', 'stok', 'cover'];
    public $timestamp = true;

    public function buku()
    {
     return $this->hasMany(buku::class);
    }
}
