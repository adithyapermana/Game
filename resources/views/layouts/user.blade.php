<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ShopGames') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'gaming-dark': '#4B0000',
                        'gaming-darker': '#2B0000',
                        'gaming-red': '#E53E3E',
                        'gaming-red-dark': '#C53030',
                        'gaming-card': '#3B0D0D',
                        'gaming-hover': '#9B2C2C',
                    },
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Figtree', sans-serif;
        }

        .bg-gaming-gradient {
            background: linear-gradient(135deg, #f56565 0%, #c53030 100%);
        }

        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-gaming {
            background: linear-gradient(135deg, #E53E3E 0%, #C53030 100%);
            transition: all 0.3s ease;
        }

        .btn-gaming:hover {
            background: linear-gradient(135deg, #C53030 0%, #9B2C2C 100%);
            transform: translateY(-1px);
            box-shadow: 0 10px 25px rgba(229, 62, 62, 0.3);
        }

        .btn-gaming-blue {
            background: linear-gradient(135deg, #FC8181 0%, #E53E3E 100%);
            transition: all 0.3s ease;
        }

        .btn-gaming-blue:hover {
            background: linear-gradient(135deg, #E53E3E 0%, #C53030 100%);
            transform: translateY(-1px);
            box-shadow: 0 10px 25px rgba(245, 101, 101, 0.3);
        }
    </style>
</head>

<body class="bg-gaming-darker text-white">
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 glass-effect">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('images/icon.png') }}" alt="Play Icon" class="brand-icon-img h-12 w-12">
                    <h1 class="text-xl font-bold text-white">DriGem</h1>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition-colors">Home</a>
                    <a href="{{ route('transaksi.cart') }}"
                        class="text-gray-300 hover:text-white transition-colors">Cart</a>
                    <a href="{{ route('transaksi.library') }}"
                        class="text-gray-300 hover:text-white transition-colors">Library</a>
                </div>

                <!-- Auth Buttons -->
                <div class="flex items-center space-x-3">
                    @guest
                        <a href="{{ route('login') }}" class="px-4 py-2 btn-gaming text-white rounded-lg">Login</a>
                        <a href="{{ route('register') }}"
                            class="px-4 py-2 btn-gaming-blue text-white rounded-lg">Register</a>
                    @else
                        <!-- User Dropdown -->
                        <div class="relative group">
                            <button class="flex items-center space-x-2 text-white hover:text-gaming-red transition-colors">
                                <i class="fas fa-user"></i>
                                <span>{{ Auth::user()->name }}</span>
                                <i class="fas fa-chevron-down text-sm"></i>
                            </button>
                            <!-- Dropdown Menu -->
                            <div
                                class="absolute right-0 mt-2 w-48 bg-gaming-card rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all">
                                <a href="#" class="block px-4 py-2 text-gray-300 hover:text-white">Profile</a>
                                <a href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                    class="block px-4 py-2 text-gray-300 hover:text-white">Logout</a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-20">
        @yield('content')
    </main>
</body>

</html>