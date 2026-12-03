<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Guest Data - Luxury VIP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Lora:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta name="viewport" content="width=1200">
    
    <style>
        .btn-cancel-black {
            background-color: #000000 !important;
            color: #c9a650 !important;
            border: 1.5px solid #c9a650 !important;
            padding: 10px;
            border-radius: 20px;
            font-size: 15px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: 0.3s;
        }
        .btn-cancel-black:hover {
            background-color: #c9a650 !important;
            color: #1a1a1a !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(201, 166, 80, 0.4);
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="profile"><img src="{{ asset('assets/profile.jpg') }}" alt="Profile"></div>
    <div class="sidebar-info" style="text-align: center; margin-bottom: 15px; padding: 0 15px;">
        <h3 style="font-family: 'island moment', cursive; font-size: 42px; color: #c9a650; font-weight: normal; margin-bottom: 5px;">Hapid & Febby</h3>
        <p style="font-family: 'Poppins', sans-serif; font-size: 11px; color: #efcf83; letter-spacing: 2px; text-transform: uppercase;">
            {{ Request::is('tamu/*') ? 'Wedding Admin' : 'Super Admin' }}
        </p>
    </div>
    <hr style="width: 80%; border: 0; border-top: 1px solid rgba(201, 166, 80, 0.3); margin-bottom: 20px;">
    
    <div class="menu" style="width: 100%; display: flex; flex-direction: column; align-items: center; flex-grow: 1;">
        @if(Request::is('tamu/*'))
            <a href="{{ url('/kelola-data') }}" class="menu-item active">Dashboard Tamu</a>
        @else
            <a href="{{ url('/dashboard') }}" class="menu-item">Dashboard</a>
            <a href="{{ url('/kelola-data') }}" class="menu-item active">Manage Data</a>
            <a href="{{ url('/laporan') }}" class="menu-item">Reports</a>
        @endif
        <a href="{{ url('/logout') }}" class="btn-logout">Logout</a>
    </div>
</div>

<div class="main" style="display: flex; justify-content: center; align-items: center; min-height: 100vh;">
    <div style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border: 1.5px solid rgba(201, 166, 80, 0.4); border-radius: 20px; width: 100%; max-width: 600px; padding: 40px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);">
        <h2 style="font-family: 'Lora', serif; color: #c9a650; text-align: center; margin-bottom: 25px; font-size: 24px;">✨ Add Guest Data ✨</h2>

        <form action="{{ url('/admin/tambah-tamu') }}" method="POST">
            @csrf
            <div style="margin-bottom: 15px;">
                <label style="font-weight: 700; font-size: 14px; margin-bottom: 5px; display: block;">Name</label>
                <input type="text" name="nama" required placeholder="Enter Guest Name..." style="width: 100%; padding: 10px 15px; border-radius: 20px; border: 1.5px solid #c9a650; background: rgba(255,255,255,0.7); outline: none; font-family: 'Poppins', sans-serif;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="font-weight: 700; font-size: 14px; margin-bottom: 5px; display: block;">Address</label>
                <input type="text" name="alamat" placeholder="Enter City/Address..." style="width: 100%; padding: 10px 15px; border-radius: 20px; border: 1.5px solid #c9a650; background: rgba(255,255,255,0.7); outline: none; font-family: 'Poppins', sans-serif;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="font-weight: 700; font-size: 14px; margin-bottom: 5px; display: block;">Wishes & Prayers</label>
                <textarea name="ucapan" rows="3" placeholder="Write your wedding wishes..." style="width: 100%; padding: 10px 15px; border-radius: 15px; border: 1.5px solid #c9a650; background: rgba(255,255,255,0.7); outline: none; font-family: 'Poppins', sans-serif; font-size: 14px; color: #1a1a1a; resize: none;"></textarea>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="font-weight: 700; font-size: 14px; margin-bottom: 5px; display: block;">Status</label>
                <select name="keterangan" required style="width: 100%; padding: 10px 15px; border-radius: 20px; border: 1.5px solid #c9a650; background: rgba(255,255,255,0.7); outline: none; font-family: 'Poppins', sans-serif; font-size: 14px; color: #1a1a1a; appearance: none; cursor: pointer;">
                    <option value="hadir">Attending</option>
                    <option value="tidak hadir">Not Attending</option>
                    <option value="belum dikonfirmasi">Unconfirmed</option>
                </select>
            </div>

            <div style="display: flex; gap: 15px; justify-content: center;">
                <a href="{{ url('/kelola-data') }}" class="btn-cancel-black" style="flex: 1;">Cancel</a>
                <button type="submit" class="btn-action" style="flex: 1; text-align: center; padding: 10px; font-size: 15px;">Save Data</button>
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('js/sweetalert2.js') }}"></script>
@if(session('success'))
<script>
    Swal.fire({
        title: 'Success!',
        text: "{{ session('success') }}",
        icon: 'success',
        confirmButtonColor: '#1a1a1a',
        iconColor: '#c9a650'
    }).then(() => {
        // TRIK DETEKSI SAKTI: Cek apakah di URL ada tulisan 'role=tamu' seperti PHP Native lama
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('role') === 'tamu') {
            // Kalau diakses dari meja penerima tamu, balik ke dashboard tamu
            window.location.href = "{{ url('/dashboard-tamu') }}";
        } else {
            // Kalau diakses dari panel admin biasa, balik ke kelola-data admin
            window.location.href = "{{ url('/kelola-data') }}";
        }
    });
</script>
@endif

</body>
</html>
