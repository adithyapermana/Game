<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-pink-700 via-pink-900 to-fuchsia-900 min-h-screen text-white">

    <div id="app">
        <nav class="navbar navbar-expand-md shadow-lg"
             style="background:rgba(0,0,0,0.5); border-bottom:1px solid rgba(255,0,255,0.4); backdrop-filter:blur(12px);">
            <div class="container">
                <a class="navbar-brand text-pink-400 fw-bold" href="{{ url('/') }}"
                   style="text-shadow:0 0 10px #ff4dff;">
                    {{ config('app.name', 'Paw Gaming Shop') }}
                </a>

                <button class="navbar-toggler bg-pink-600" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">

                    <ul class="navbar-nav me-auto"></ul>

                    <ul class="navbar-nav ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link text-pink-200 hover:text-pink-400"
                                       href="{{ route('login') }}"
                                       style="text-shadow:0 0 6px #ff4dff;">
                                        {{ __('Login') }}
                                    </a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link text-pink-200 hover:text-pink-400"
                                       href="{{ route('register') }}"
                                       style="text-shadow:0 0 6px #ff4dff;">
                                        {{ __('Register') }}
                                    </a>
                                </li>
                            @endif

                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown"
                                   class="nav-link dropdown-toggle text-pink-300 fw-bold"
                                   style="text-shadow:0 0 8px #ff4dff;"
                                   href="#" role="button"
                                   data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end bg-pink-700 border-pink-400 shadow-lg"
                                     aria-labelledby="navbarDropdown">

                                    <a class="dropdown-item text-white hover:bg-fuchsia-600"
                                       href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>

                                </div>
                            </li>
                        @endguest
                    </ul>

                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>

    </div>
</body>
</html>
