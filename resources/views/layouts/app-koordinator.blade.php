<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Perpustakaan Digital') }}</title>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Nunito', sans-serif;
        }

        .navbar {
            background-color: #cfe2ff !important;
        }

        .navbar-brand,
        .nav-link,
        .dropdown-toggle {
            color: #010101 !important;
            font-weight: 600;
        }

        .nav-link:hover,
        .dropdown-toggle:hover {
            color: #4f4f4f !important;
        }

        .dropdown-menu {
            border-radius: 0.5rem;
        }

        main {
            min-height: 80vh;
        }
    </style>
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-md shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/home') }}">
                    <i class="bi bi-journal-bookmark-fill me-2"></i>{{ config('app.name', 'Perpustakaan Digital') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    @auth
                        <ul class="navbar-nav me-auto">
                            <li class="nav-item"><a class="nav-link" href="{{ route('buku.index') }}">Buku</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('kategori.index') }}">Kategori</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('member.index') }}">Member</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('peminjaman.index') }}">Peminjaman</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.fasilitas-area.index') }}">Fasilitas</a></li>                            {{-- @if (Auth::user()->role === 'koordinator') --}}
                            <li class="nav-item"><a class="nav-link" href="{{ route('denda.index') }}">Denda</a></li>
                            {{-- @endif --}}
                        </ul>
                    @endauth

                    
                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">Daftar</a>
                                </li>
                            @endif
                        @else
                            <!-- Status Role -->
                            <li class="nav-item d-flex align-items-center me-3">
                                <span class="badge bg-primary px-3 py-2">
                                    <i class="bi bi-person-badge me-1"></i>
                                    {{ ucfirst(Auth::user()->role) }}
                                </span>
                            </li>

                            <!-- Nama User dan Dropdown -->
                            <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#"
                            data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i>
                                {{ Auth::user()->name }}
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <span class="dropdown-item-text">
                                        Role: {{ ucfirst(Auth::user()->role) }}
                                    </span>
                                </li>

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right"></i>
                                            Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
<!-- 
        <footer>
            <div class="container">
                <small>© {{ now()->year }} Perpustakaan Digital SMKN 11 Bandung</small>
            </div>
        </footer> -->
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
