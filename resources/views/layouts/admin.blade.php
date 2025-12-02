<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'ShopGaming') }} - Admin @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #f87171 0%, #ef4444 100%);
        }

        .gradient-shadow {
            box-shadow: 0 2px 10px rgba(239, 68, 68, 0.3);
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(10px);
        }
    </style>

    @yield('styles')
</head>

<body class="min-h-screen flex flex-col bg-gradient-to-b from-red-200 to-red-100 text-black">
    <!-- Top Navigation -->
    <nav class="gradient-bg gradient-shadow px-4 py-3 text-white">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <button id="sidebarToggle" class="lg:hidden text-white">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <a class="flex items-center space-x-2 font-bold text-xl" href="{{ route('admin.home') }}">
                    <img src="{{ asset('images/icon.png') }}" alt="Play Icon" class="w-10 h-10">
                    <span>DriGem Admin</span>
                </a>
            </div>
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center space-x-2">
                    <i class="fas fa-user-circle text-2xl"></i>
                    <span>{{ Auth::user()->name ?? 'Admin' }}</span>
                    <i class="fas fa-caret-down"></i>
                </button>
                <div x-show="open" @click.away="open = false"
                    class="absolute right-0 mt-2 w-48 glass-effect rounded-lg shadow-lg py-1 z-30 text-black"
                    x-transition:enter="transition ease-out duration-100">
                    <a href="#" class="block px-4 py-2 hover:bg-white/60">Profile</a>
                    <a href="#" class="block px-4 py-2 hover:bg-white/60">Settings</a>
                    <hr class="border-gray-300 my-1">
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        class="block px-4 py-2 hover:bg-white/60">
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar + Content -->
    <div class="flex flex-1">
        <!-- Sidebar -->
        <aside id="sidebar"
            class="glass-effect w-64 min-h-screen fixed lg:static z-20 transition-transform duration-300 ease-in-out lg:translate-x-0 -translate-x-full text-black">
            <div class="p-4">
                @php
                    $sections = [
                        ['title' => 'Dashboard', 'items' => [['route' => 'admin.home', 'icon' => 'tachometer-alt', 'label' => 'Overview']]],
                        ['title' => 'Products', 'items' => [['route' => 'produk.create', 'icon' => 'plus', 'label' => 'Tambah Game'], ['route' => 'kategori.index', 'icon' => 'tags', 'label' => 'Kategori']]],
                        ['title' => 'Pesanan', 'items' => [['route' => 'transaksi.transaksiManager', 'icon' => 'shopping-cart', 'label' => 'Konfirmasi Pesanan', 'badge' => 3], ['route' => 'transaksi.transaksiManager', 'icon' => 'history', 'label' => 'Riwayat Transaksi']]]
                    ];
                @endphp

                @foreach($sections as $section)
                    <div class="mb-6">
                        <h3 class="uppercase text-xs font-semibold mb-3 text-gray-700">{{ $section['title'] }}</h3>
                        <ul class="space-y-2">
                            @foreach($section['items'] as $item)
                                <li>
                                    <a href="{{ route($item['route']) ?? '#' }}"
                                        class="flex items-center space-x-3 hover:bg-white/50 rounded-lg px-3 py-2 transition">
                                        <i class="fas fa-{{ $item['icon'] }}"></i>
                                        <span>{{ $item['label'] }}</span>
                                        @if(isset($item['badge']))
                                            <span class="bg-orange-500 text-white text-xs rounded-full px-2 py-0.5 ml-auto">
                                                {{ $item['badge'] }}
                                            </span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 lg:ml-0 p-6">
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 flex items-center shadow-md">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6 flex items-center shadow-md">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Sidebar Overlay -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-10 lg:hidden hidden"></div>

    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Sidebar Toggle Script -->
    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            sidebarOverlay.classList.toggle('hidden');
        });

        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
        });
    </script>

    @yield('scripts')
</body>


</html>