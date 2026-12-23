<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>{{ config('app.name') }}</title>

    @vite([
        'resources/sass/app.scss',
        'resources/js/app.js'
    ])
</head>

<body
    data-success="{{ session('success') }}"
    data-error="{{ session('error') }}"
>

<nav class="navbar navbar-expand-md navbar-dark bg-success">

    <div class="container">

        <a class="navbar-brand" href="/">
            SewaSekitar
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu">

            <span class="navbar-toggler-icon"></span>
        @auth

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

@endauth
        </button>

        <div id="menu" class="collapse navbar-collapse">

            <ul class="navbar-nav ms-auto">

                @auth

                    <li class="nav-item">
                        <a class="nav-link"
                           href="/my-items">
                            Barang Saya
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="/rentals">
                            Sewa Saya
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="/rentals/incoming">
                            Permintaan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('profile.edit') }}">
                            Profil
                        </a>
                    </li>

                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link"
                               href="/admin">
                                Admin
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">

                        <form method="POST"
                              action="{{ route('logout') }}">

                            @csrf

                            <button class="btn btn-link nav-link">
                                Logout
                            </button>

                        </form>

                    </li>

                @else

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('login') }}">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('register') }}">
                            Daftar
                        </a>
                    </li>

                @endauth

            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">

    @if($errors->any())

        <div class="alert alert-danger">

            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach

        </div>

    @endif

    @yield('content')

</main>

<footer class="text-center text-muted py-3">

    SDG 12: Konsumsi Bertanggung Jawab

</footer>

</body>
</html>
