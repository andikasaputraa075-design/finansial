<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tb_customer extends Model
{
    use HasFactory;

    protected $table = 'tb_customers';

    protected $fillable = [
        'kd_customer',
        'nama',
        'alamat',
        'no_telepon',
    ];

    public function obat() {
        return $this->hasMany(Obat::class, 'kd_suplier');
    }
}


