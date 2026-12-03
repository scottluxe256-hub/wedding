<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Luxury Guest Dashboard - Wedding Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Lora:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/font.css') }}"> 
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <meta name="viewport" content="width=1200">
</head>

<body>
    <div class="sidebar">
        <div class="profile">
            <img src="{{ asset('assets/profile.jpg') }}" alt="Profile">
        </div>

        <div class="sidebar-info" style="text-align: center; margin-bottom: 15px; padding: 0 15px;">
            <h3 style="font-family: 'island moment', cursive; font-size: 42px; color: #c9a650; font-weight: normal; margin-bottom: 5px; text-shadow: 2px 2px 5px rgba(255,255,255,0.4);">Hapid & Febby</h3>
            <p style="font-family: 'Poppins', sans-serif; font-size: 11px; color: #efcf83; letter-spacing: 2px; text-transform: uppercase;">Wedding Admin</p>
        </div>

        <hr style="width: 80%; border: 0; border-top: 1px solid rgba(201, 166, 80, 0.3); margin-bottom: 20px;">

        <div class="sidebar-widget" style="width: 85%; background: rgba(0, 0, 0, 0.65); border: 1px solid rgba(201, 166, 80, 0.3); border-radius: 12px; padding: 15px; margin-bottom: 15px; color: #fff; font-family: 'Poppins', sans-serif; font-size: 12px;">
            <div style="color: #c9a650; font-weight: bold; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; font-size: 11px; text-align: center;">System Status</div>
            <div style="margin-bottom: 8px; display: flex; justify-content: space-between;">
                <span>🟢 Server:</span>
                <span style="color: #00e676; font-weight: bold;">Online</span>
            </div>
            <div style="margin-bottom: 8px; display: flex; justify-content: space-between;">
                <span>📅 Date:</span>
                <span style="color: #efcf83;">{{ date('d M Y') }}</span>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span>💻 Class:</span>
                <span style="color: #efcf83;">11 RPL 2</span>
            </div>
        </div>

        <div class="sidebar-widget" style="width: 85%; background: rgba(0, 0, 0, 0.65); border: 1px solid rgba(201, 166, 80, 0.3); border-radius: 12px; padding: 12px; text-align: center; color: #efcf83; font-family: 'Lora', serif; font-size: 11px; font-style: italic;">
            "Two different hearts now share one beautiful destination."
        </div>

        <div class="menu" style="width: 100%; display: flex; flex-direction: column; align-items: center; flex-grow: 1; justify-content: flex-end;">
            <a href="{{ url('/logout') }}" class="btn-logout">Logout</a>
        </div>
    </div> 

    <div class="main">

        <div class="header-box" style="background: #000; color: #c9a650; font-family: 'Poppins', sans-serif; font-weight: 700;">
            Guest Dashboard
        </div>

        <div class="header-box header-small" style="font-size: 18px; font-weight: 600; background: #c9a650; color: #000; padding: 10px 20px; border-radius: 15px; margin-bottom: 20px; width: fit-content; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
            Attendance Data
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <a href="{{ url('/admin/tambah-tamu?role=tamu') }}" class="btn-add" style="text-decoration: none;">+ Add Guest</a>

            <form action="{{ url('/dashboard-tamu') }}" method="GET" style="display: flex;">
                <input type="search" name="cari" placeholder="Search guest name..." 
                       value="{{ request('cari') }}" 
                       oninput="if(this.value === '') { window.location.href='{{ url('/dashboard-tamu') }}'; }"
                       style="padding: 10px 15px; background: rgba(255,255,255,0.8); border: 1.5px solid #c9a650; border-radius: 25px 0 0 25px; outline: none; font-family: 'Poppins', sans-serif; width: 250px; color: #000;">
                
                <button type="submit" style="padding: 10px 20px; background: #1a1a1a; color: #c9a650; border: 1.5px solid #c9a650; border-left: none; border-radius: 0 25px 25px 0; cursor: pointer; font-weight: bold; font-family: 'Poppins', sans-serif;">Search</button>
            </form>
        </div>

        <div class="card-table">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-family: 'Lora', serif;">
                <thead>
                    <tr style="background-color: #1a1a1a; color: #c9a650;">
                        <th style="padding: 15px; text-align: center; border-radius: 10px 0 0 10px; font-family: 'Poppins', sans-serif;">NO</th>
                        <th style="padding: 15px; font-family: 'Poppins', sans-serif;">Name</th>
                        <th style="padding: 15px; font-family: 'Poppins', sans-serif;">Address</th>
                        <th style="padding: 15px; font-family: 'Poppins', sans-serif;">Wishes</th>
                        <th style="padding: 15px; text-align: center; font-family: 'Poppins', sans-serif;">Status</th>
                        <th style="padding: 15px; text-align: center; border-radius: 0 10px 10px 0; font-family: 'Poppins', sans-serif;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data_tamu as $index => $row)
                        <tr style="border-bottom: 1px solid rgba(201, 166, 80, 0.3);">
                            <td style="padding: 15px; text-align: center; color: #333;">{{ $index + 1 }}</td>
                            <td style="padding: 15px; color: #1a1a1a; font-family: 'Poppins', sans-serif;"><strong>{{ $row->nama }}</strong></td>
                            <td style="padding: 15px; color: #444;">{{ $row->alamat }}</td>
                            <td style="padding: 15px; font-style: italic; color: #666;">"{{ $row->ucapan }}"</td>
                            
                            <td style="padding: 15px; text-align: center;">
                                @if(strtolower($row->keterangan) == 'hadir')
                                    <span class="badge-gold">Attending</span>
                                @elseif(strtolower($row->keterangan) == 'tidak hadir')
                                    <span class="badge-red">Not Attending</span>
                                @else
                                    <span class="badge-silver">Unconfirmed</span>
                                @endif
                            </td>
                            
                            <td style="padding: 15px; text-align: center;">
                                <a href="{{ url('/edit-tamu/'.$row->id) }}" class="btn-action">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding: 40px; color: #888; font-family: 'Poppins', sans-serif;">
                                @if(request('cari'))
                                    Guest named <b>"{{ request('cari') }}"</b> not found.
                                @else
                                    No attendance data yet.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
