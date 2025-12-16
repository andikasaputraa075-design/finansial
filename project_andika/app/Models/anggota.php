<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\factories\Hasfactory;


class anggota extends Model
{
    use Hasfactory;

    protected $fillabel = ['id', 'nis', 'nama_anggota', 'kelas', 'no_telepon'];
    public $timestamp = true;

    public function anggota()
    {
     return $this->hasMany(anggota::class);
    }
}
