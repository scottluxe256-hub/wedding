<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard - Luxury VIP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta name="viewport" content="width=1200">
    
    <style>
        @keyframes smoothFadeInOut {
            0%, 100% { opacity: 0.2; text-shadow: 0 0 2px rgba(201,166,80,0.2); }
            50% { opacity: 1; text-shadow: 0 0 15px rgba(201,166,80,0.8), 0 0 5px rgba(255,255,255,0.5); }
        }
        .animated-welcome { animation: smoothFadeInOut 4s infinite ease-in-out; color: #c9a650; font-weight: 700; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="profile"><img src="{{ asset('assets/profile.jpg') }}" alt="Profile"></div>
        <div class="sidebar-info" style="text-align: center; margin-bottom: 15px; padding: 0 15px;">
            <h3 style="font-family: 'island moment', cursive; font-size: 42px; color: #c9a650; text-shadow: 2px 2px 5px rgba(255,255,255,0.4), 0 0 10px rgba(255,255,255,0.6); font-weight: normal; margin-bottom: 5px;">Hapid & Febby</h3>
            <p style="font-family: 'Poppins', sans-serif; font-size: 11px; color: #efcf83; letter-spacing: 2px; text-transform: uppercase; text-shadow: 1px 1px 3px rgba(255,255,255,0.4), 0 0 10px rgba(255,255,255,0.6);">Super Admin</p>
        </div>
        <hr style="width: 80%; border: 0; border-top: 1px solid rgba(201, 166, 80, 0.3); margin-bottom: 20px;">
        <div class="menu" style="width: 100%; display: flex; flex-direction: column; align-items: center; flex-grow: 1;">
            <a href="{{ url('/dashboard') }}" class="menu-item active">Dashboard</a>
            <a href="{{ url('/kelola-data') }}" class="menu-item">Manage Data</a>
            <a href="{{ url('/laporan') }}" class="menu-item">Reports</a>
            <a href="{{ url('/logout') }}" class="btn-logout">Logout</a>
        </div>
    </div>

    <div class="main">
        <div class="header-box" style="background: #000; text-align: center; padding: 15px 25px;">
            <span class="animated-welcome">✨ Hello, {{ Auth::user()->username ?? 'Admin' }}! Welcome back to the Luxury Wedding Panel System ✨</span>
        </div>

        <div class="header-box header-small" style="font-size: 18px; font-weight: 600; background: #c9a650; color: #000; backdrop-filter: blur(10px); padding: 10px 20px; border-radius: 15px; margin-bottom: 20px; width: fit-content; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border: 1px solid rgba(0, 0, 0, 0.5);">
            Admin Overview Statistics
        </div>

        <div class="cards">
            <div class="card-small">
                <div><img src="{{ asset('assets/total.png') }}" alt="Total" style="width: 50px; height: 50px; object-fit: contain;"></div>
                <div>Total Guest<br><span style="font-size: 20px; color: #333; font-weight: bold;">{{ $total }}</span></div>
            </div>
            <div class="card-small">
                <div><img src="{{ asset('assets/hadir.png') }}" alt="Attending" style="width: 50px; height: 50px; object-fit: contain;"></div>
                <div>Attending<br><span style="font-size: 20px; color: #c9a650; font-weight: bold;">{{ $hadir }}</span></div>
            </div>
            <div class="card-small">
                <div><img src="{{ asset('assets/tidakhadir.png') }}" alt="Not Attending" style="width: 50px; height: 50px; object-fit: contain;"></div>
                <div>Not Attending<br><span style="font-size: 20px; color: #e74c3c; font-weight: bold;">{{ $tidak }}</span></div>
            </div>
            <div class="card-small">
                <div><img src="{{ asset('assets/belumdikonfirmasi.png') }}" alt="Unconfirmed" style="width: 50px; height: 50px; object-fit: contain;"></div>
                <div>Unconfirmed<br><span style="font-size: 20px; color: #555; font-weight: bold;">{{ $belum }}</span></div>
            </div>
        </div>

        <div class="card-table" style="padding: 40px; display: flex; flex-direction: column; align-items: center; text-align: center;">
            <h2 style="color: #c9a650; margin-bottom: 30px; font-family: 'Poppins', sans-serif;">Guest Attendance Statistics</h2>
            <div style="width: 100%; max-width: 450px;"><canvas id="kehadiranChart"></canvas></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('kehadiranChart');
        Chart.defaults.color = '#1a1a1a';
        Chart.defaults.font.family = "'Poppins', sans-serif";
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Attending', 'Not Attending', 'Unconfirmed'],
                datasets: [{
                    data: [{{ $hadir }}, {{ $tidak }}, {{ $belum }}],
                    backgroundColor: ['rgba(201, 166, 80, 0.8)', 'rgba(231, 76, 60, 0.8)', 'rgba(85, 85, 85, 0.8)'],
                    borderColor: ['#c9a650', '#c0392b', '#333'],
                    borderWidth: 2, borderRadius: 10
                }]
            },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true }, x: { ticks: { font: { weight: 'bold' } } } } }
        });
    </script>
</body>
</html>
