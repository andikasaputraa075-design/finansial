<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\factories\Hasfactory;


class petugas extends Model
{
    use Hasfactory;
    protected $table = 'petugass';

    protected $fillabel = ['id', 'nama_petugas', 'username', 'password', 'email'];
    public $timestamp = true;

    public function petugas()
    {
     return $this->hasMany(petugas::class);
    }
}
