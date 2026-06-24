<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AgroTrace Wonosobo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css" />

    <style>
        * {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #111111;
            color: #e6eef8;
        }

        /* Roblox-style Design System */
        .roblox-box {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            border: none;
        }

        .roblox-box:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        .roblox-btn {
            border: none;
            border-radius: 8px;
            font-weight: 700;
            padding: 0.75rem 1.5rem;
            transition: all 0.25s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.95rem;
        }

        .roblox-btn-primary {
            background: linear-gradient(135deg, #00A4EF 0%, #0088CC 100%);
            color: white;
        }

        .roblox-btn-primary:hover {
            background: linear-gradient(135deg, #0088CC 0%, #0066AA 100%);
            color: white;
            box-shadow: 0 6px 16px rgba(0, 164, 239, 0.4);
            transform: translateY(-2px);
        }

        .roblox-btn-accent {
            background: linear-gradient(135deg, #00B06F 0%, #008C52 100%);
            color: white;
        }

        .roblox-btn-accent:hover {
            background: linear-gradient(135deg, #008C52 0%, #006B40 100%);
            color: white;
            transform: translateY(-2px);
        }

        .navbar {
            background: linear-gradient(90deg, #1a1a1a 0%, #0f0f0f 100%);
            border-bottom: 3px solid #00A4EF;
            padding: 0.65rem 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
            color: #00A4EF !important;
            text-transform: uppercase;
        }

        .nav-link {
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85) !important;
            margin: 0 0.5rem;
            transition: all 0.25s ease;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .nav-link:hover {
            color: #00A4EF !important;
            transform: scale(1.05);
        }

        .badge-user {
            background: #00A4EF !important;
            color: white !important;
            border: none;
            border-radius: 20px;
            padding: 0.5rem 1rem;
            font-weight: 700;
        }

        /* Sidebar */
        .app-sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 88px;
            background: #0f0f0f;
            border-right: 2px solid rgba(0,164,239,0.12);
            z-index: 1050;
            padding-top: 72px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .app-sidebar nav {
            display: flex;
            flex-direction: column;
            gap: 18px;
            align-items: center;
        }

        .app-sidebar a {
            text-decoration: none;
            color: #cbd8e6;
            font-size: 12px;
            text-align: center;
        }

        .app-sidebar .icon-btn {
            width: 56px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: transparent;
            border: 2px solid transparent;
            transition: all 0.18s ease;
        }

        .app-sidebar .icon-btn.active, .app-sidebar .icon-btn:hover {
            background: linear-gradient(135deg, #00A4EF 0%, #0088CC 100%);
            color: white !important;
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0,164,239,0.18);
        }

        /* Content wrapper to account for sidebar */
        .app-main {
            margin-left: 88px;
            min-height: calc(100vh - 76px);
            transition: margin-left 0.2s ease;
        }

        @media (max-width: 768px) {
            .app-sidebar { transform: translateX(-100%); }
            .app-main { margin-left: 0; }
        }

        /* Backward compatibility with cartoon-box */
        .cartoon-box {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: none !important;
        }

        .cartoon-box:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15) !important;
            transform: translateY(-2px);
        }

        .cartoon-btn {
            background: linear-gradient(135deg, #00A4EF 0%, #0088CC 100%);
            color: white !important;
            border: none !important;
            border-radius: 8px !important;
            font-weight: 700;
            transition: all 0.25s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .cartoon-btn:hover {
            background: linear-gradient(135deg, #0088CC 0%, #0066AA 100%) !important;
            color: white !important;
            box-shadow: 0 6px 16px rgba(0, 164, 239, 0.4) !important;
            transform: translateY(-2px);
        }

        .cartoon-btn:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(0, 164, 239, 0.3) !important;
        }
    </style>
    @stack('styles')
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fs-4" href="{{ route('beranda') }}" id="brand-text">AGROTRACE</a>
            <button class="navbar-toggler roblox-btn roblox-btn-primary" type="button" data-bs-toggle="collapse"
                data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item"><a class="nav-link px-3" href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="{{ route('peta') }}">Peta</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="{{ route('tabel') }}">Data</a></li>

                    @auth
                        <li class="nav-item ms-3">
                            <span class="badge badge-user">{{ Auth::user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit"
                                    class="btn btn-sm roblox-btn roblox-btn-accent">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item ms-3">
                            <a href="{{ route('login') }}" class="btn btn-sm roblox-btn roblox-btn-primary">Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar (site-wide) -->
    <aside class="app-sidebar">
        <nav>
            <a href="{{ route('beranda') }}" class="text-center">
                <div class="icon-btn active">🏠</div>
                <div style="font-size:11px; margin-top:6px;">Home</div>
            </a>
            <a href="{{ route('peta') }}" class="text-center">
                <div class="icon-btn">🗺️</div>
                <div style="font-size:11px; margin-top:6px;">Map</div>
            </a>
            <a href="{{ route('tabel') }}" class="text-center">
                <div class="icon-btn">📊</div>
                <div style="font-size:11px; margin-top:6px;">Data</div>
            </a>
            @auth
            @if (\Illuminate\Support\Facades\Route::has('profile.show'))
            <a href="{{ route('profile.show') }}" class="text-center">
                <div class="icon-btn">👤</div>
                <div style="font-size:11px; margin-top:6px;">Profile</div>
            </a>
            @else
            <a href="#" class="text-center">
                <div class="icon-btn">👤</div>
                <div style="font-size:11px; margin-top:6px;">Profile</div>
            </a>
            @endif
            @endauth
        </nav>
    </aside>

    <div id="toast-container" class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999"></div>

    <main class="app-main">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <script>
        function updateClock() {
            const sekarang = new Date();
            const stringTanggal = sekarang.toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            const stringWaktu = sekarang.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });

            const elJam = document.getElementById('jam-realtime');
            if (elJam) elJam.innerHTML = `${stringTanggal} — ${stringWaktu} WIB`;
        }
        setInterval(updateClock, 1000);
        window.onload = updateClock;
    </script>

    @stack('scripts')
</body>

</html>
