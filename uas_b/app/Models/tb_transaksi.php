<?php

namespace App\Models;

use Illuminate\Database\Eloquent\factories\Hasfactory;
use Illuminate\Database\Eloquent\Model;

class tb_transaksi extends Model
{
     use Hasfactory;
     protected $table = 'tb_transaksis';

    // kolom/field yang boleh di isi
    protected $fillabel = ['id', 'id_transaksi', 'tanggal_transaksi', 'tb_petugas', 'tb_customer', 'tb_obat', 'jumlah_beli', 'total_bayar'];
    public $timestamp = true;

    public function tb_customer()
    {
     return $this->belongsTo(tb_customer::class, 'datatb_customer');
    }
    public function tb_petugas()
    {
        return $this->belongsTo(tb_petugas::class, 'datatb_petugas');
    }
    public function tb_obat()
    {
        return $this->belongsTo(tb_obat::class, 'datatb_obat');
    }
}
