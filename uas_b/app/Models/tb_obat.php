<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\factories\Hasfactory;


class tb_obat extends Model
{
    use Hasfactory;

    protected $fillabel = [
    'id',
    'kd_obat',
    'nama_obat',
    'jenis_obat',
    'bentuk_obat',
    'datatb_obat',
    'harga',
    'kd_suplier'];
    public $timestamp = true;

    public function suplier()
    {
     return $this->hasMany(tb_suplier::class, 'kd_suplier');
    }
}
