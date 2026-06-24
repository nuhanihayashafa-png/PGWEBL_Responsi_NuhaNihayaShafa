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
        body {
            background-color: #f9f6f0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1a1a1a;
        }

        /* Desain Kartun Elegan (Neo-Brutalism Lembut) */
        .cartoon-box {
            background: #ffffff;
            border: 2.5px solid #1a1a1a !important;
            border-radius: 16px !important;
            box-shadow: 4px 4px 0px #1a1a1a !important;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .cartoon-box:hover {
            transform: translate(-1px, -1px);
            box-shadow: 6px 6px 0px #1a1a1a !important;
        }

        .cartoon-btn {
            background: #f4a261;
            color: #1a1a1a !important;
            border: 2.5px solid #1a1a1a !important;
            border-radius: 12px !important;
            box-shadow: 3px 3px 0px #1a1a1a !important;
            font-weight: 700;
            letter-spacing: -0.3px;
            transition: all 0.1s ease;
        }

        .cartoon-btn:hover {
            background: #e76f51;
        }

        .cartoon-btn:active {
            transform: translate(2px, 2px);
            box-shadow: 1px 1px 0px #1a1a1a !important;
        }

        .navbar {
            border-bottom: 3px solid #1a1a1a;
            background-color: #2a9d8f !important;
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .nav-link {
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9) !important;
        }

        .nav-link:hover {
            color: #e9c46a !important;
        }
    </style>
    @stack('styles')
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fs-4" href="{{ route('beranda') }}" id="brand-text">🌱 AgroTrace.</a>
            <button class="navbar-toggler cartoon-btn bg-light text-dark p-2" type="button" data-bs-toggle="collapse"
                data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item"><a class="nav-link px-3" href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="{{ route('peta') }}">Peta Digital</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="{{ route('tabel') }}">Data Tabular</a></li>

                    @auth
                        <li class="nav-item ms-3">
                            <span
                                class="badge bg-white text-dark border border-2 border-dark rounded-pill py-2 px-3 fw-bold">🤠
                                {{ Auth::user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit"
                                    class="btn btn-sm btn-light border-2 border-dark fw-bold rounded-3">Keluar</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item ms-3">
                            <a href="{{ route('login') }}" class="btn btn-sm cartoon-btn px-3"
                                style="background: #e9c46a;">Masuk Sistem 🔐</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div id="toast-container" class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999"></div>

    @yield('content')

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
            if (elJam) elJam.innerHTML = `✨ ${stringTanggal} — ${stringWaktu} WIB`;
        }
        setInterval(updateClock, 1000);
        window.onload = updateClock;
    </script>

    @stack('scripts')
</body>

</html>
