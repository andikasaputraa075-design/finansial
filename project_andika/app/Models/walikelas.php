<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\factories\Hasfactory;


class walikelas extends Model

    {
    use Hasfactory;

    // kolom/field yang boleh di isi
    protected $fillabel = ['id', 'nama_walikelas', 'jenis_kelamin'];
    public $timestamp = true;

    public function kelas()
    {
     return $this->hasOne(kelas::class);
    }
}

