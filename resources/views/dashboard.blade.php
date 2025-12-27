<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - Laravel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .navbar { background: #667eea; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .navbar h1 { font-size: 24px; }
        .navbar form { display: inline; }
        .navbar button { color: white; background: transparent; border: 1px solid white; padding: 8px 15px; border-radius: 5px; cursor: pointer; transition: all 0.3s; }
        .navbar button:hover { background: white; color: #667eea; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .card h2 { color: #333; margin-bottom: 20px; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .info-item { padding: 20px; background: #f9f9f9; border-radius: 5px; border-left: 4px solid #667eea; }
        .info-item strong { display: block; color: #667eea; margin-bottom: 5px; }
        .alert { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .badge { display: inline-block; padding: 5px 10px; border-radius: 3px; font-size: 12px; font-weight: bold; }
        .badge-admin { background: #ff6b6b; color: white; }
        .badge-user { background: #4ecdc4; color: white; }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Dashboard Laravel</h1>
        <div style="display: flex; align-items: center; gap: 20px;">
            <span>Halo, {{ Auth::user()->username }}!</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>
    
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        <div class="card">
            <h2>Informasi Pengguna</h2>
            <div class="info-grid">
                <div class="info-item">
                    <strong>User ID</strong>
                    {{ Auth::user()->id }}
                </div>
                <div class="info-item">
                    <strong>Username</strong>
                    {{ Auth::user()->username }}
                </div>
                <div class="info-item">
                    <strong>Email</strong>
                    {{ Auth::user()->email }}
                </div>
                <div class="info-item">
                    <strong>Role</strong>
                    <span class="badge badge-{{ Auth::user()->role }}">
                        {{ strtoupper(Auth::user()->role) }}
                    </span>
                </div>
                <div class="info-item">
                    <strong>Registered</strong>
                    {{ Auth::user()->created_at->format('d M Y H:i:s') }}
                </div>
                <div class="info-item">
                    <strong>Last Updated</strong>
                    {{ Auth::user()->updated_at->format('d M Y H:i:s') }}
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2>Fitur Laravel yang Digunakan</h2>
            <ul style="line-height: 2; color: #555;">
                <li>✓ Eloquent ORM untuk database abstraction</li>
                <li>✓ Built-in Authentication system</li>
                <li>✓ CSRF Protection otomatis</li>
                <li>✓ Session management terintegrasi</li>
                <li>✓ Blade templating engine</li>
                <li>✓ Middleware untuk route protection</li>
                <li>✓ Hash facade untuk password hashing</li>
                <li>✓ Validation rules bawaan</li>
            </ul>
        </div>
    </div>
</body>
</html>