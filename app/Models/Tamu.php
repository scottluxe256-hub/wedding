<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    protected $table = 'tamu'; 
    public $timestamps = false; 

    // Tambahkan baris sakti ini di model kamu:
    protected $guarded = []; 
}
