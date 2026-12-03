<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Report</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta name="viewport" content="width=1200">
    
    <style>
        .btn-black-gold {
            background: #1a1a1a; color: #c9a650; border: 1.5px solid #c9a650; padding: 10px 20px; 
            border-radius: 20px; font-weight: bold; cursor: pointer; transition: 0.3s; font-family: 'Poppins', sans-serif; font-size: 13px;
        }
        .btn-black-gold:hover { background: #c9a650; color: #1a1a1a; box-shadow: 0 4px 15px rgba(201,166,80,0.4); transform: translateY(-2px); }

        .btn-gold-black {
            background: #c9a650; color: #1a1a1a; border: 1.5px solid #c9a650; padding: 10px 20px; 
            border-radius: 20px; font-weight: bold; cursor: pointer; transition: 0.3s; font-family: 'Poppins', sans-serif; font-size: 13px; margin-left: 10px;
        }
        .btn-gold-black:hover { background: #1a1a1a; color: #c9a650; box-shadow: 0 4px 15px rgba(0,0,0,0.4); transform: translateY(-2px); }

        @media print {
            body { background: none !important; color: black !important; }
            .sidebar, .action-buttons, .header-box { display: none !important; }
            .main { margin-left: 0 !important; padding: 0 !important; width: 100% !important; }
            .card-table { border: none !important; box-shadow: none !important; background: transparent !important; }
            table { width: 100% !important; border-collapse: collapse !important; }
            table th, table td { border: 1px solid #000 !important; color: #000 !important; padding: 8px !important; }
            .badge-gold, .badge-red, .badge-silver { border: none !important; background: transparent !important; color: #000 !important; padding: 0 !important; }
        }
    </style>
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
            <a href="{{ url('/kelola-data') }}" class="menu-item">Manage Data</a>
            <a href="{{ url('/laporan') }}" class="menu-item active">Reports</a>
            <a href="{{ url('/logout') }}" class="btn-logout">Logout</a>
        </div>
    </div>

    <div class="main">
        <div class="header-box" style="background: #000; color: #c9a650;">Reports Center</div>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div class="header-box header-small" style="background: #c9a650; color: #000; margin-bottom: 0;">Printable Attendance Data</div>
            
            <div class="action-buttons">
                <button onclick="window.print()" class="btn-black-gold">🖨️ Print Laporan</button>
                <button onclick="exportTableToExcel('tabelLaporan', 'Data_Tamu_Pernikahan_Hapid_Febby')" class="btn-gold-black">📊 Download Excel</button>
            </div>
        </div>

        <div class="card-table">
            <table id="tabelLaporan">
                <thead><tr><th>NO</th><th>Name</th><th>Address</th><th>Wishes</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($data_tamu as $index => $d)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $d->nama }}</strong></td>
                        <td>{{ $d->alamat }}</td>
                        <td style="font-style: italic; color: #555;">"{{ $d->ucapan }}"</td>
                        <td>
                            @if(strtolower($d->keterangan) == 'hadir') 
                                <span class="badge-gold">Attending</span>
                            @elseif(strtolower($d->keterangan) == 'tidak hadir') 
                                <span class="badge-red">Not Attending</span>
                            @else 
                                <span class="badge-silver">Unconfirmed</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function exportTableToExcel(tableID, filename = ''){
            var downloadLink;
            var dataType = 'application/vnd.ms-excel';
            var tableSelect = document.getElementById(tableID);
            var tableHTML = tableSelect.outerHTML.replace(/ /g, '%20');
            filename = filename?filename+'.xls':'excel_data.xls';
            downloadLink = document.createElement("a");
            document.body.appendChild(downloadLink);
            
            if(navigator.msSaveOrOpenBlob){
                var blob = new Blob(['\ufeff', tableHTML], { type: dataType });
                navigator.msSaveOrOpenBlob( blob, filename);
            }else{
                downloadLink.href = 'data:' + dataType + ', ' + tableHTML;
                downloadLink.download = filename;
                downloadLink.click();
            }
        }
    </script>
</body>
</html>
