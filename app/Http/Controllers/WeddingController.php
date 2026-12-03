<?php

namespace App\Http\Controllers;

use App\Models\Tamu; // Panggil model Tamu yang tadi kita buat
use Illuminate\Http\Request;

class WeddingController extends Controller
{
    public function index()
    {
        // Ambil semua data dari tabel tamu (Sama seperti SELECT * FROM tamu)
        $semua_tamu = Tamu::all();

        // Kirim data tamu ke file view bernama 'tes_tamu'
        return view('tes_tamu', compact('semua_tamu'));
    }
}
