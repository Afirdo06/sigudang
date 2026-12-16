<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UAT-DKJ</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; background: #F1F5F9; color: #1A1C1E; margin: 0; padding: 0; }
        .header { background: #0f2942; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .header-title { display: flex; align-items: center; gap: 15px; }
        .header-title img { width: 40px; border-radius: 8px; }
        .header-user { display: flex; align-items: center; gap: 20px; }
        .btn-logout { background: #EF4444; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: bold; }
        
        .container { max-width: 1000px; margin: 3rem auto; padding: 0 2rem; }
        .welcome-text { font-size: 24px; font-weight: 700; margin-bottom: 2rem; }
        
        .app-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .app-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); text-align: center; border: 1px solid #E2E8F0; transition: transform 0.2s; text-decoration: none; color: inherit; display: block; }
        .app-card:hover { transform: translateY(-5px); border-color: #0ea5e9; }
        
        .app-icon { font-size: 40px; margin-bottom: 15px; }
        .app-title { font-size: 18px; font-weight: 700; margin-bottom: 5px; }
        .app-desc { font-size: 14px; color: #64748B; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-title">
            <img src="{{ asset('img/Logo_DKJ.jpeg') }}" alt="DKJ Logo">
            <h3>DKJ - UAT Portal</h3>
        </div>
        <div class="header-user">
            <div>
                <strong>{{ Auth::user()->name }}</strong><br>
                <small>{{ Auth::user()->department }} {{ Auth::user()->role }}</small>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="welcome-text">Selamat datang kembali, {{ Auth::user()->name }}!</div>
        
        <div class="app-grid">
            @if(Auth::user()->is_super_admin)
            <a href="{{ route('admin.users') }}" class="app-card" style="border-color: #3b82f6; background: #eff6ff;">
                <div class="app-icon">⚙️</div>
                <div class="app-title">Admin Panel</div>
                <div class="app-desc">Kelola Hak Akses Pengguna</div>
            </a>
            @endif

            @php
                $apps = Auth::user()->is_super_admin ? \App\Models\Application::all() : Auth::user()->applications;
            @endphp

            @foreach($apps as $app)
            <a href="{{ route('sso.redirect', $app->id) }}" class="app-card">
                <div class="app-icon">
                    @if($app->image_icon)
                        <img src="{{ asset('storage/' . $app->image_icon) }}" alt="icon" style="width: 40px; height: 40px; object-fit: contain;">
                    @else
                        {{ $app->icon }}
                    @endif
                </div>
                <div class="app-title">{{ $app->name }}</div>
                <div class="app-desc">{{ $app->description }}</div>
            </a>
            @endforeach
        </div>
    </div>
</body>
</html>
