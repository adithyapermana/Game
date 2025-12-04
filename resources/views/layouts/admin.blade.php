<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'Gamershop') }} - Admin Dashboard</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'main-bg': '#0f172a', // Slate 900
                        'card-dark': '#1e293b', // Slate 800
                        'accent-cyan': '#22d3ee', // Cyan 400
                        'accent-indigo': '#6366f1', // Indigo 500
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

        .nav-active {
            color: #22d3ee;
            position: relative;
        }
        .nav-active::after {
            content: '';
            position: absolute;
            bottom: -24px;
            left: 0;
            width: 100%;
            height: 3px;
            background: #22d3ee;
            border-radius: 3px 3px 0 0;
            box-shadow: 0 -2px 10px rgba(34, 211, 238, 0.5);
        }
    </style>
    @yield('styles')
</head>

<body class="min-h-screen flex flex-col antialiased selection:bg-indigo-500 selection:text-white" x-data="{ mobileMenuOpen: false }">

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <nav class="fixed top-0 left-0 right-0 z-50 bg-[#0f172a]/90 backdrop-blur-md border-b border-white/10 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <div class="flex items-center gap-8">
                    <a class="flex items-center gap-2 group" href="{{ route('admin.home') }}">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center shadow-lg group-hover:shadow-indigo-500/30 transition-all duration-300">
                            <i class="fas fa-shield-alt text-white text-lg"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xl font-black text-white tracking-tight leading-none">
                                ADMIN<span class="text-indigo-400">PANEL</span>
                            </span>
                            <span class="text-[10px] text-slate-400 uppercase tracking-widest">Gamershop</span>
                        </div>
                    </a>

                    <div class="hidden md:flex items-center space-x-6">
                        <a href="{{ route('admin.home') }}" 
                           class="text-sm font-bold uppercase tracking-wide transition-colors hover:text-white {{ request()->routeIs('admin.home') ? 'nav-active' : 'text-slate-400' }}">
                           Dashboard
                        </a>
                    
                        <a href="{{ route('kategori.index') }}" 
                           class="text-sm font-bold uppercase tracking-wide transition-colors hover:text-white {{ request()->routeIs('kategori.*') ? 'nav-active' : 'text-slate-400' }}">
                           Kategori
                        </a>
                        <a href="{{ route('transaksi.transaksiManager') }}" 
                           class="text-sm font-bold uppercase tracking-wide transition-colors hover:text-white {{ request()->routeIs('transaksi.*') ? 'nav-active' : 'text-slate-400' }}">
                           Transaksi
                        </a>
                        
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    
                    <a href="{{ route('home') }}" target="_blank" class="hidden md:flex items-center gap-2 px-4 py-2 bg-slate-800 hover:bg-slate-700 rounded-full text-xs font-bold text-slate-300 transition-colors border border-slate-700">
                        <i class="fas fa-external-link-alt"></i> Lihat Website
                    </a>

                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-3 focus:outline-none pl-4 border-l border-slate-700">
                            <div class="text-right hidden md:block">
                                <p class="text-sm font-bold text-white">{{ Auth::user()->name }}</p>
                                <p class="text-[10px] text-indigo-400 uppercase tracking-wider">Administrator</p>
                            </div>
                            <div class="w-9 h-9 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 p-[2px]">
                                <div class="w-full h-full rounded-full bg-slate-900 flex items-center justify-center">
                                     <i class="fas fa-user-cog text-indigo-400 text-sm"></i>
                                </div>
                            </div>
                        </button>

                        <div x-show="open" @click.away="open = false" 
                             class="absolute right-0 mt-4 w-56 bg-slate-800 rounded-xl shadow-2xl border border-slate-700 py-2 z-50 origin-top-right"
                             style="display: none;"
                             x-transition:enter="transition ease-out duration-200 opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100">
                            
                            <div class="px-4 py-3 border-b border-slate-700 mb-2 md:hidden">
                                <p class="text-white font-bold">{{ Auth::user()->name }}</p>
                            </div>

                            <a href="#" class="flex items-center gap-3 px-4 py-2 text-sm text-slate-300 hover:bg-indigo-600 hover:text-white transition-colors">
                                <i class="fas fa-sliders-h w-5"></i> Settings
                            </a>
                            
                            <div class="my-1 border-t border-slate-700"></div>
                            
                            <a href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                               class="flex items-center gap-3 px-4 py-2 text-sm text-rose-400 hover:bg-rose-600/20 transition-colors">
                                <i class="fas fa-power-off w-5"></i> Logout
                            </a>
                        </div>
                    </div>

                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-white text-2xl focus:outline-none">
                        <i class="fas" :class="mobileMenuOpen ? 'fa-times' : 'fa-bars'"></i>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="mobileMenuOpen" 
             class="md:hidden bg-slate-800 border-b border-slate-700 shadow-xl absolute w-full left-0 top-20 z-40"
             x-transition:enter="transition ease-out duration-200 transform -translate-y-2 opacity-0"
             x-transition:enter-end="transform translate-y-0 opacity-100">
            <div class="px-4 pt-4 pb-6 space-y-2">
                <a href="{{ route('admin.home') }}" class="block px-4 py-3 rounded-lg hover:bg-white/5 text-slate-300 hover:text-white font-medium">Dashboard</a>
                <a href="{{ route('kategori.index') }}" class="block px-4 py-3 rounded-lg hover:bg-white/5 text-slate-300 hover:text-white font-medium">Kategori</a>
                
                <a href="{{ route('transaksi.transaksiManager') }}" class="block px-4 py-3 rounded-lg hover:bg-white/5 text-slate-300 hover:text-white font-medium">Transaksi</a>
                <a href="{{ route('home') }}" class="block px-4 py-3 rounded-lg bg-indigo-600/20 text-indigo-300 font-medium mt-4">Visit Website</a>
                
                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="block px-4 py-3 rounded-lg bg-rose-600/10 text-rose-400 hover:bg-rose-600 hover:text-white font-bold mt-2 transition-colors">
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-grow pt-24 pb-12 px-4 sm:px-6 relative">
        <div class="fixed top-0 left-0 w-full h-full pointer-events-none z-[-1]">
             <div class="absolute top-20 left-1/4 w-96 h-96 bg-indigo-600/10 rounded-full blur-[120px]"></div>
             <div class="absolute bottom-20 right-1/4 w-96 h-96 bg-cyan-500/10 rounded-full blur-[120px]"></div>
        </div>

        <div class="max-w-7xl mx-auto">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/50 rounded-xl flex items-center gap-3 text-emerald-400 shadow-lg animate-fade-in-down">
                    <i class="fas fa-check-circle text-xl"></i>
                    <div>
                        <span class="font-bold block">Success</span>
                        <span class="text-sm opacity-90">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/50 rounded-xl flex items-center gap-3 text-rose-400 shadow-lg animate-fade-in-down">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                    <div>
                        <span class="font-bold block">Error</span>
                        <span class="text-sm opacity-90">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="border-t border-slate-800 bg-[#0f172a] py-6 text-center">
        <p class="text-slate-600 text-xs">
            Admin Panel v2.0 &copy; {{ date('Y') }} Gamershop. Restricted Area.
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @yield('scripts')
</body>
</html>