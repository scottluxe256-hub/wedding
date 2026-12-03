<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tamu; // Murni menggunakan model Tamu bawaan proyekmu untuk semua fitur
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // 1. Menampilkan halaman undangan depan (gantinya index.php)
    public function index()
    {
        return view('index');
    }

    // 2. Menampilkan halaman login
    public function showLogin()
    {
        return view('login');
    }

    // 3. Memproses form login admin
    public function prosesLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah!',
        ]);
    }

    // 4. Menampilkan dashboard biasa dengan statistik utuh
    public function dashboard()
    {
        $total = Tamu::count();
        $hadir = Tamu::where('keterangan', 'hadir')->count();
        $tidak = Tamu::where('keterangan', 'tidak hadir')->count();
        $belum = Tamu::where('keterangan', 'belum dikonfirmasi')->count();

        return view('dashboard', compact('total', 'hadir', 'tidak', 'belum'));
    }

    // 5. Menampilkan kelola data admin (dengan fitur pencarian nama)
    public function kelolaData(Request $request)
    {
        $keyword = $request->get('cari');

        if ($keyword != '') {
            $data_tamu = Tamu::where('nama', 'LIKE', '%' . $keyword . '%')
                              ->orderBy('id', 'DESC')
                              ->get();
        } else {
            $data_tamu = Tamu::orderBy('id', 'DESC')->get();
        }

        return view('kelola_data', compact('data_tamu'));
    }

    // 6. Menampilkan Halaman Tambah Tamu VIP
    public function tambahTamu()
    {
        return view('tambah_tamu');
    }

    // 7. Memproses Simpan Data Tamu Baru dari Halaman Admin VIP atau Meja Tamu
    public function simpanTamu(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'keterangan' => 'required',
        ]);

        Tamu::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat ?? '-',
            'ucapan' => $request->ucapan ?? '-',
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Guest data has been successfully added.');
    }

    // 8. Menampilkan Halaman Edit Tamu Berdasarkan ID
    public function editTamu($id)
    {
        $tamu = Tamu::findOrFail($id);
        return view('edit_tamu', compact('tamu'));
    }

    // 9. Memproses Update Perubahan Data Tamu
    public function updateTamu(Request $request, $id)
    {
        $tamu = Tamu::findOrFail($id);
        
        $tamu->update([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'ucapan' => $request->ucapan,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Guest data has been successfully updated.');
    }

    // 10. Menampilkan Halaman Laporan Data Tamu
    public function laporan()
    {
        $data_tamu = Tamu::orderBy('id', 'DESC')->get();
        return view('laporan', compact('data_tamu'));
    }

    // 11. Memproses Penghapusan Tamu via AJAX Method DELETE
    public function hapusTamu($id)
    {
        $tamu = Tamu::findOrFail($id);
        $tamu->delete();

        return response()->json([
            'success' => true,
            'message' => 'Guest data has been successfully deleted.'
        ]);
    }

    // 12. Proses Logout Admin
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
    
    // =========================================================
    // FITUR MEJA TAMU GEDUNG (DASHBOARD TAMU) - FIXED SINKRON
    // =========================================================

    // Menampilkan Halaman Dashboard Tamu di Gedung (URL: /dashboard-tamu)
    public function dashboardTamu(Request $request)
    {
        $keyword = $request->get('cari');
        if ($keyword != '') {
            $data_tamu = Tamu::where('nama', 'LIKE', "%$keyword%")->orderBy('id', 'DESC')->get();
        } else {
            $data_tamu = Tamu::orderBy('id', 'DESC')->get();
        }

        return view('dashboard_tamu', compact('data_tamu'));
    }

    // Memproses form check-in mandiri tamu dari undangan depan atau meja depan gedung hari H
    public function prosesCheckin(Request $request)
    {
        $request->validate([
            'nama' => 'required'
        ]);

        // SEKARANG FIX: Murni masuk ke model Tamu & kolom keterangan biar sinkron ke semua dashboard!
        Tamu::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat ?? '-',
            'ucapan' => $request->ucapan ?? '-',
            'keterangan' => 'hadir' // Otomatis berstatus hadir saat disubmit
        ]);

        return redirect('/dashboard-tamu')->with('success', 'Guest data has been successfully added.');
    }
}
