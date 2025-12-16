<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\factories\Hasfactory;

class biodata extends Model
{
    use Hasfactory;

    // kolom/field yang boleh di isi
    protected $fillabel = ['id','nama_lengkap', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'telepon'];
    public $timestamp = true;



    // scopePublished......................

public function scopelakilaki($query)
{
    return $query->where('jenis_kelamin', 'laki laki');
}

public function scopeperempuan($query)
{
    return $query->where('agama', 'islam');
}

public function scopenama_lengkap($query, $nama_lengkap)
{
    return $query->where('nama_lengkap', 'like', '%' . $nama_lengkap .  '%');
}
}

