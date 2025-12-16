<?php

namespace App\Models;

use Illuminate\Database\Eloquent\factories\Hasfactory;
use Illuminate\Database\Eloquent\Model;


class Kelas extends Model
{
    use Hasfactory;

    // kolom/field yang boleh di isi
    protected $fillabel = ['id', 'nama_kelas', 'id_walikelas'];
    public $timestamp = true;

    public function walikelas()
    {
     return $this->belongsTo(walikelas::class, 'id_walikelas');
    }
}
