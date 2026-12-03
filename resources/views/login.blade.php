<!DOCTYPE html>
<html>
<head>
    <title>Login Admin - Luxury</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style_login.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<div class="card login">
    <h1>Login Admin</h1>
    
    @if($errors->any())
        <div style="background: rgba(255, 77, 77, 0.2); border: 1px solid #ff4d4d; color: #ff4d4d; padding: 10px; border-radius: 10px; margin-bottom: 15px; text-align: center; font-size: 14px; font-weight: bold;">
            {{ $errors->first() }}
        </div>
    @endif
    <form action="{{ url('/proses-login') }}" method="POST">
    @csrf

        <label>Username</label>
        <input type="text" name="username" required>
        
        <label>Password</label>
        <input type="password" name="password" required>
        
        <button type="submit" class="btn-green">Login</button>
        <button type="reset" class="btn-red">Reset</button>
    </form>
</div>
</body>
</html>
