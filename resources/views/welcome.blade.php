@extends('layouts.user')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-pink-600 via-pink-800 to-fuchsia-700 min-h-screen flex items-center justify-center">
        <div class="text-center px-4 sm:px-6 lg:px-8 max-w-4xl">

            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-2 drop-shadow-[0_0_10px_#ff4dff]">
                Selamat Datang Di
            </h1>

            <h2 class="text-5xl md:text-7xl font-extrabold text-pink-400 mb-6 drop-shadow-[0_0_15px_#ff4dff]">
                Paw Gaming Shop
            </h2>

            <p class="text-lg md:text-2xl text-pink-200 mb-8 drop-shadow-[0_0_10px_#ff4dff]">
                Temukan & mainkan berbagai pilihan game seru
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#games-section"
                    class="px-8 py-3 bg-pink-500 hover:bg-fuchsia-600 transition rounded-lg text-white font-semibold shadow-lg hover:scale-105 duration-200 drop-shadow-[0_0_10px_#ff4dff]">
                    <i class="fas fa-shopping-cart mr-2"></i>Shop
                </a>

                <a href="{{ route('login') }}"
                    class="px-8 py-3 bg-fuchsia-600 hover:bg-pink-500 transition rounded-lg text-white font-semibold shadow-lg hover:scale-105 duration-200 drop-shadow-[0_0_10px_#ff4dff]">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </a>
            </div>
        </div>
    </section>

@endsection
