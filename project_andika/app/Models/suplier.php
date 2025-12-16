<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\factories\Hasfactory;


class suplier extends Model
{
    use Hasfactory;

    protected $fillabel = ['id', 'nama_suplier', 'alamat'];
    public $timestamp = true;

    public function Suplier()
    {
     return $this->hasOne(Suplier::class);
    }
}
