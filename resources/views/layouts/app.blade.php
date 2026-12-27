<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'SewaSekitar') }}</title>

    @vite([
        'resources/sass/app.scss',
        'resources/js/app.js'
    ])
</head>

<body
    data-success="{{ session('success') }}"
    data-error="{{ session('error') }}"
    class="bg-light"
>

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/">
            SewaSekitar
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu"
                aria-controls="menu"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                @auth

                    @if(auth()->user()->isAdmin())

                        {{-- MENU ADMIN --}}
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                Dashboard Admin
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.items') }}">
                                Daftar Barang
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('categories.index') }}">
                                Kategori
                            </a>
                        </li>
                        <li class="nav-item">
    <a class="nav-link" href="{{ route('admin.users') }}">
        Pengguna
    </a>
</li>

                    @else

                        {{-- MENU USER --}}
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('items.index') }}">
                                Cari Barang
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('items.mine') }}">
                                Barang Saya
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('rentals.index') }}">
                                Sewa Saya
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('rentals.incoming') }}">
                                Permintaan Masuk
                            </a>
                        </li>

                    @endif

                    {{-- MENU PROFIL --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profile.edit') }}">
                            Profil
                        </a>
                    </li>

                    {{-- LOGOUT --}}
                    <li class="nav-item ms-lg-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit" class="btn btn-outline-light btn-sm">
                                Logout
                            </button>
                        </form>
                    </li>

                @else

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-light btn-sm text-success ms-lg-2"
                           href="{{ route('register') }}">
                            Daftar
                        </a>
                    </li>

                @endauth

            </ul>
        </div>
    </div>
</nav>

<main class="py-4">

    <div class="container">

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')

    </div>

</main>

<footer class="text-center text-muted py-4 mt-4">
    <small>
        SewaSekitar · SDG 12: Konsumsi dan Produksi yang Bertanggung Jawab
    </small>
</footer>

</body>
</html>
