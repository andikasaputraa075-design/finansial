<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class tb_suplier extends Model
{
    use HasFactory;

    protected $table = 'tb_suplier';

    protected $fillable = [
        'kd_suplier',
        'nama_suplier',
        'no_telepon',
        'nama_obat',
        'jumlah',
        'alamat_suplier'
    ];

    // Relasi ke tb_obat
    public function tb_obat()
    {
        return $this->belongsTo(tb_obat::class, 'kd_obat');
    }
}
