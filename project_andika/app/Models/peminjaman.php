<?php

namespace App\Models;

use Illuminate\Database\Eloquent\factories\Hasfactory;
use Illuminate\Database\Eloquent\Model;

class peminjaman extends Model
{
     use Hasfactory;
     protected $table = 'peminjamans';

    // kolom/field yang boleh di isi
    protected $fillabel = ['id', 'id_anggota', 'id_petugas', 'id_buku', 'jumlah', 'tanggal_pinjam', 'tanggal_pembeli'];
    public $timestamp = true;

    public function anggota()
    {
     return $this->belongsTo(anggota::class, 'id_anggota');
    }
    public function petugas()
    {
        return $this->belongsTo(petugas::class, 'id_petugas');
    }
    public function buku()
    {
        return $this->belongsTo(buku::class, 'id_buku');
    }
}
