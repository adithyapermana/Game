<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'Gamershop') }} - @yield('title')</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'main-bg': '#0f172a',
                        'card-dark': '#1e293b',
                        'accent-cyan': '#22d3ee',
                        'accent-indigo': '#6366f1',
                    },
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background-color: #0f172a;
            color: #f8fafc;
        }
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }
    </style>
    @yield('styles')
</head>

<body class="min-h-screen flex flex-col antialiased selection:bg-cyan-500 selection:text-white">

    <nav class="fixed top-0 left-0 right-0 z-50 bg-[#0f172a]/80 backdrop-blur-md border-b border-white/5 transition-all duration-300">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <div class="flex items-center gap-3">
                    <a class="flex items-center gap-2 group" href="{{ route('home') }}">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-cyan-500/20 group-hover:shadow-cyan-500/40 transition-all duration-300">
                            <i class="fas fa-gamepad text-white text-lg"></i>
                        </div>
                        <span class="text-xl font-black text-white tracking-tight">
                            GAMER<span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-500">SHOP</span>
                        </span>
                    </a>
                </div>

                <div class="flex items-center gap-4">
                    @guest
                        <div class="flex items-center gap-3">
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}"
                                   class="px-5 py-2 rounded-full text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-all">
                                    Login
                                </a>
                            @endif

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="px-6 py-2 rounded-full text-sm font-bold text-white bg-gradient-to-r from-cyan-500 to-indigo-600 hover:shadow-[0_0_15px_rgba(34,211,238,0.4)] transition-all duration-300 transform hover:-translate-y-0.5">
                                    Register
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" 
                                    class="flex items-center gap-3 focus:outline-none group">
                                <span class="hidden md:block text-sm font-semibold text-slate-200 group-hover:text-white transition-colors">
                                    {{ Auth::user()->name }}
                                </span>
                                <div class="w-9 h-9 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center overflow-hidden group-hover:border-cyan-500 transition-colors">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0f172a&color=22d3ee" alt="User">
                                </div>
                                <i class="fas fa-chevron-down text-xs text-slate-500 group-hover:text-cyan-400 transition-colors" :class="{'rotate-180': open}"></i>
                            </button>

                            <div x-show="open" 
                                 @click.away="open = false"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 transform scale-95"
                                 x-transition:enter-end="opacity-100 transform scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 transform scale-100"
                                 x-transition:leave-end="opacity-0 transform scale-95"
                                 class="absolute right-0 mt-3 w-56 bg-slate-800 rounded-xl shadow-2xl border border-slate-700 py-2 z-50 origin-top-right"
                                 style="display: none;">
                                
                                <div class="px-4 py-2 border-b border-slate-700 mb-1">
                                    <p class="text-xs text-slate-400">Signed in as</p>
                                    <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                                </div>

                                <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-300 hover:bg-white/5 hover:text-cyan-400 transition-colors">
                                    <i class="fas fa-user w-5 text-center"></i> Profile
                                </a>
                                <a href="{{ route('transaksi.library') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-300 hover:bg-white/5 hover:text-cyan-400 transition-colors">
                                    <i class="fas fa-gamepad w-5 text-center"></i> My Games
                                </a>

                                <div class="my-1 border-t border-slate-700"></div>

                                <a href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition-colors">
                                    <i class="fas fa-sign-out-alt w-5 text-center"></i> Logout
                                </a>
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

    <main class="flex-grow pt-20 relative">
        <div class="fixed top-0 left-0 w-full h-full pointer-events-none z-[-1]">
             <div class="absolute top-0 right-1/4 w-96 h-96 bg-indigo-600/10 rounded-full blur-[100px]"></div>
             <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-cyan-500/10 rounded-full blur-[100px]"></div>
        </div>
        
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @yield('scripts')
</body>

</html>