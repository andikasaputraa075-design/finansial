<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\factories\Hasfactory;

class posts extends Model
{
    use Hasfactory;

    // kolom/field yang boleh di isi
    protected $fillabel = ['id', 'tittle', 'content'];
    public $timestamp = true;
}
