<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuTamu extends Model
{
    protected $table = 'buku_tamu'; 

    public $timestamps = false;

    // Tambahkan baris sakti ini agar form bebas input data:
    protected $guarded = [];
}
