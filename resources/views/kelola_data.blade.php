<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Guest Data - Luxury VIP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Lora:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta name="viewport" content="width=1200">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <div class="sidebar">
        <div class="profile"><img src="{{ asset('assets/profile.jpg') }}" alt="Profile"></div>
        <div class="sidebar-info" style="text-align: center; margin-bottom: 15px; padding: 0 15px;">
            <h3 style="font-family: 'island moment', cursive; font-size: 42px; color: #c9a650; font-weight: normal; margin-bottom: 5px;">Hapid & Febby</h3>
            <p style="font-family: 'Poppins', sans-serif; font-size: 11px; color: #efcf83; letter-spacing: 2px; text-transform: uppercase;">Super Admin</p>
        </div>
        <hr style="width: 80%; border: 0; border-top: 1px solid rgba(201, 166, 80, 0.3); margin-bottom: 20px;">
        <div class="menu" style="width: 100%; display: flex; flex-direction: column; align-items: center; flex-grow: 1;">
            <a href="{{ url('/dashboard') }}" class="menu-item">Dashboard</a>
            <a href="{{ url('/kelola-data') }}" class="menu-item active">Manage Data</a>
            <a href="{{ url('/laporan') }}" class="menu-item">Reports</a>
            <a href="{{ url('/logout') }}" class="btn-logout">Logout</a>
        </div>
    </div> 

    <div class="main">
        <div class="header-box" style="background: #000; color: #c9a650; font-family: 'Poppins', sans-serif; font-weight: 700;">Manage Guest Data</div>
        
        <div class="header-box header-small" style="font-size: 18px; font-weight: 600; background: #c9a650; color: #000; padding: 10px 20px; border-radius: 15px; margin-bottom: 20px; width: fit-content; border: 1px solid rgba(0, 0, 0, 0.5);">
            Attendance Data
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <a href="{{ url('/admin/tambah-tamu') }}" class="btn-add" style="margin-bottom: 0;">+ Add Guest</a>

            <form action="{{ url('/kelola-data') }}" method="GET" style="display: flex;">
                <input type="search" name="cari" placeholder="Search guest name..." 
                       value="{{ request('cari') }}" 
                       oninput="if(this.value === '') { window.location.href='{{ url('/kelola-data') }}'; }"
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
                    @forelse($data_tamu as $index => $d)
                        <tr id="row-{{ $d->id }}" style="border-bottom: 1px solid rgba(201, 166, 80, 0.3);">
                            <td style="padding: 15px; text-align: center; color: #333;">{{ $index + 1 }}</td>
                            <td style="padding: 15px; color: #1a1a1a; font-family: 'Poppins', sans-serif;"><strong>{{ $d->nama }}</strong></td>
                            <td style="padding: 15px; color: #444;">{{ $d->alamat }}</td>
                            <td style="padding: 15px; font-style: italic; color: #666;">"{{ $d->ucapan }}"</td>
                            <td style="padding: 15px; text-align: center;">
                                @if(strtolower($d->keterangan) == 'hadir')
                                    <span class="badge-gold">Attending</span>
                                @elseif(strtolower($d->keterangan) == 'tidak hadir')
                                    <span class="badge-red">Not Attending</span>
                                @else
                                    <span class="badge-silver">Unconfirmed</span>
                                @endif
                            </td>
                            <td style="padding: 15px; text-align: center;">
                                <div style="display: flex; justify-content: center; gap: 10px;">
                                    <a href="{{ url('/edit-tamu/'.$d->id) }}" class="btn-action">Edit</a>
                                    <button onclick="hapusTamu({{ $d->id }}, '{{ $d->nama }}')" class="btn-delete-black" style="cursor:pointer; border:none; padding:8px 15px; border-radius:20px;">Delete</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding: 40px; color: #888; font-family: 'Poppins', sans-serif;">
                                No attendance data found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="{{ asset('js/sweetalert2.js') }}"></script>
    <script>
        function hapusTamu(id, nama) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Guest named " + nama + " will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1a1a1a',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                iconColor: '#c9a650'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Eksekusi AJAX Fetch murni gaya Laravel modern tanpa pindah halaman
                    fetch("{{ url('/hapus-tamu') }}/" + id, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            Swal.fire({
                                title: 'Deleted!',
                                text: data.message,
                                icon: 'success',
                                confirmButtonColor: '#1a1a1a',
                                iconColor: '#c9a650'
                            });
                            document.getElementById('row-' + id).remove(); // Hilangkan baris tabel secara instan
                        }
                    });
                }
            });
        }
    </script>
</body>
</html>
