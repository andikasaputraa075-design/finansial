<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\factories\Hasfactory;


class tb_petugas extends Model
{
    use Hasfactory;
    protected $table = 'tb_petugass';

    protected $fillabel = ['id', 'kd_petugas', 'nama_petugas', 'no_telepon', 'jenis_kelamin', 'alamat'];
    public $timestamp = true;

    public function petugas()
    {
     return $this->hasMany(tb_petugas::class);
    }
}
