<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GamerShop') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'main-bg': '#0f172a', // Slate 900 (Dasar baru)
                        'card-dark': '#1e293b', // Slate 800 (Card baru)
                        'accent-cyan': '#22d3ee', // Cyan 400
                        'accent-indigo': '#6366f1', // Indigo 500
                    },
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    },
                    animation: {
                        'glow': 'glow 2s ease-in-out infinite alternate',
                    },
                    keyframes: {
                        glow: {
                            '0%': { boxShadow: '0 0 5px #22d3ee' },
                            '100%': { boxShadow: '0 0 20px #6366f1, 0 0 10px #22d3ee' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background-color: #0f172a; /* Slate 900 */
            color: #f1f5f9; /* Slate 100 */
        }

        /* Scrollbar Kustom */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0f172a;
        }
        ::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }

        /* Glass Effect untuk Navbar (Disesuaikan dengan Slate) */
        .glass-nav {
            background: rgba(15, 23, 42, 0.8); /* Slate 900 dengan opacity */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Link Hover Animation (Cyan to Indigo) */
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background: linear-gradient(90deg, #22d3ee, #6366f1);
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
    </style>
</head>

<body class="antialiased selection:bg-cyan-500 selection:text-white">

    <nav class="fixed top-0 left-0 right-0 z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <div class="flex items-center flex-shrink-0">
                    <a href="{{ route('home') }}" class="group flex items-center gap-2">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-500 to-indigo-600 flex items-center justify-center shadow-lg group-hover:shadow-cyan-500/50 transition-all duration-300">
                            <i class="fas fa-gamepad text-white text-lg"></i>
                        </div>
                        <span class="text-2xl font-black tracking-tight text-white">
                            GAMER<span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-500">SHOP</span>
                        </span>
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="nav-link text-sm font-medium text-slate-300 hover:text-white transition-colors uppercase tracking-wide">Home</a>
                    <a href="{{ route('transaksi.cart') }}" class="nav-link text-sm font-medium text-slate-300 hover:text-white transition-colors uppercase tracking-wide">Keranjang</a>
                    <a href="{{ route('transaksi.library') }}" class="nav-link text-sm font-medium text-slate-300 hover:text-white transition-colors uppercase tracking-wide">Library</a>
                </div>

                <div class="flex items-center space-x-4">
                    @guest
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-full text-sm font-semibold text-slate-300 hover:text-white hover:bg-white/5 transition-all">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="px-6 py-2.5 rounded-full text-sm font-bold text-white bg-gradient-to-r from-cyan-500 to-indigo-600 hover:shadow-[0_0_20px_rgba(34,211,238,0.4)] transition-all duration-300 transform hover:-translate-y-0.5">
                            Register
                        </a>
                    @else
                        <div class="relative group z-50">
                            <button class="flex items-center space-x-3 focus:outline-none">
                                <div class="text-right hidden sm:block">
                                    <p class="text-sm font-bold text-white">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-cyan-400">Member</p>
                                </div>
                                <div class="w-10 h-10 rounded-full bg-slate-800 border-2 border-cyan-500/30 flex items-center justify-center overflow-hidden group-hover:border-cyan-500 transition-colors">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0f172a&color=22d3ee" alt="Avatar">
                                </div>
                            </button>

                            <div class="absolute right-0 mt-4 w-56 bg-slate-800 rounded-xl shadow-2xl border border-slate-700 transform opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 origin-top-right">
                                <div class="p-2">
                                    <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-white/5 hover:text-white transition-all">
                                        <i class="fas fa-user-circle text-cyan-400"></i> Profile Saya
                                    </a>
                                    <a href="{{ route('transaksi.library') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-white/5 hover:text-white transition-all">
                                        <i class="fas fa-gamepad text-indigo-400"></i> Library Game
                                    </a>
                                    <div class="h-px bg-slate-700 my-1"></div>
                                    <a href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition-all">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                        @csrf
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main class="pt-20 min-h-screen relative z-10">
        @yield('content')
    </main>

    <footer class="bg-slate-950 border-t border-slate-800 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-2">
                    <h3 class="text-2xl font-black text-white mb-4">GAMER<span class="text-cyan-500">SHOP</span></h3>
                    <p class="text-slate-400 leading-relaxed max-w-sm">
                        Marketplace game digital terpercaya dengan pengiriman instan. Temukan game favoritmu dengan harga terbaik.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-4 uppercase text-sm tracking-wider">Navigasi</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li><a href="#" class="hover:text-cyan-400 transition-colors">Home</a></li>
                        <li><a href="#" class="hover:text-cyan-400 transition-colors">Katalog</a></li>
                        <li><a href="#" class="hover:text-cyan-400 transition-colors">Promo</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-4 uppercase text-sm tracking-wider">Bantuan</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li><a href="#" class="hover:text-cyan-400 transition-colors">Cara Pembelian</a></li>
                        <li><a href="#" class="hover:text-cyan-400 transition-colors">Hubungi Kami</a></li>
                        <li><a href="#" class="hover:text-cyan-400 transition-colors">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-slate-500 text-sm">© {{ date('Y') }} Gamershop. All rights reserved.</p>
                <div class="flex space-x-4 mt-4 md:mt-0">
                    <a href="#" class="text-slate-500 hover:text-white transition-colors"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-slate-500 hover:text-white transition-colors"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-slate-500 hover:text-white transition-colors"><i class="fab fa-discord"></i></a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>