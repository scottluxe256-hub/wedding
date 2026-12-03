<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tes Koneksi Laravel - Luxury VIP</title>
</head>
<body>
    <h1>Daftar Tamu Undangan (Data dari AWebServer)</h1>
    <hr>
    
    <ul>
        @foreach($semua_tamu as $tamu)
            <li>{{ $tamu->nama_tamu }}</li> 
        @endforeach
    </ul>
</body>
</html>
