@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-pink-500 via-pink-700 to-purple-900 px-4 py-10">
        <div
            class="w-full max-w-4xl bg-[#0d0d0f] bg-opacity-80 border border-pink-600/40 rounded-3xl shadow-[0_0_25px_#ff2bd8] backdrop-blur-xl flex flex-col md:flex-row overflow-hidden">

            <!-- Kiri: Logo dan Branding -->
            <div class="md:w-1/2 bg-transparent p-10 flex flex-col justify-center items-center text-center">
                
                <h2 class="text-4xl font-extrabold text-pink-400 neon-glow tracking-wide">Paw Gaming Shop</h2>
                <p class="text-pink-200 text-sm mt-2">Neon Gaming Marketplace</p>
            </div>

            <!-- Kanan: Form Login -->
            <div class="md:w-1/2 bg-[#161619] bg-opacity-60 p-10">
                <h2 class="text-3xl font-bold text-center text-pink-400 mb-8 uppercase neon-glow">Login</h2>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-6">
                        <input id="email" type="email"
                            class="w-full px-4 py-3 rounded-xl bg-[#1c1c1e] border border-pink-500 text-white placeholder-gray-400 focus:ring-2 focus:ring-pink-400 @error('email') border-red-500 @enderror"
                            name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                            placeholder="Email">
                        @error('email')
                            <span class="text-red-400 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
                        <input id="password" type="password"
                            class="w-full px-4 py-3 rounded-xl bg-[#1c1c1e] border border-pink-500 text-white placeholder-gray-400 focus:ring-2 focus:ring-pink-400 @error('password') border-red-500 @enderror"
                            name="password" required autocomplete="current-password" placeholder="Password">
                        @error('password')
                            <span class="text-red-400 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Tombol -->
                    <div class="mb-6">
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-pink-600 to-purple-700 hover:from-pink-500 hover:to-purple-600 text-white font-bold py-3 rounded-xl shadow-[0_0_15px_#ff2bd8] hover:scale-105 transition-all duration-300">
                            Login
                        </button>
                    </div>

                    <!-- Link Register -->
                    <div class="text-center text-sm text-gray-300">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="text-pink-400 font-semibold hover:underline">Register</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection
