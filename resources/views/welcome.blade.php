<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Digital</title>

    {{-- Bootstrap CSS CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        .welcome-section {
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <div class="container d-flex flex-column justify-content-center align-items-center welcome-section text-center">
        <h1 class="display-4 fw-bold mb-3">Selamat Datang di Perpustakaan Digital</h1>
        <p class="lead mb-4">Akses ribuan koleksi buku secara online, kapan saja dan di mana saja.</p>

        <div class="d-flex gap-3">
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="btn btn-primary px-4">Login</a>
            @endif

            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn btn-outline-primary px-4">Register</a>
            @endif
        </div>

        <footer class="mt-5 text-muted small">
            &copy; {{ date('Y') }} Perpustakaan Digital. All rights reserved.
        </footer>
    </div>

    {{-- Bootstrap JS CDN (opsional) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
