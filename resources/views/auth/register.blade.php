@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>

    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-pink-500 via-pink-700 to-purple-900 px-4 py-10">
        <div class="bg-[#0d0d0f] shadow-2xl rounded-xl overflow-hidden flex w-[90%] max-w-5xl border border-pink-600/40 backdrop-blur-xl">

            <!-- Form Panel -->
            <div class="w-full md:w-1/2 p-10">
                <h2 class="text-4xl font-extrabold text-pink-400 neon-glow text-center mb-6">Register</h2>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div class="mb-4">
                        <input type="text" name="name" id="name"
                            class="w-full px-4 py-3 bg-[#1a1a1c] text-white border border-pink-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400 @error('name') border-red-500 @enderror"
                            placeholder="Name" value="{{ old('name') }}" required autofocus>
                        @error('name')
                            <span class="text-red-400 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <input type="email" name="email" id="email"
                            class="w-full px-4 py-3 bg-[#1a1a1c] text-white border border-pink-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400 @error('email') border-red-500 @enderror"
                            placeholder="Email" value="{{ old('email') }}" required>
                        @error('email')
                            <span class="text-red-400 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <input type="password" name="password" id="password"
                            class="w-full px-4 py-3 bg-[#1a1a1c] text-white border border-pink-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400 @error('password') border-red-500 @enderror"
                            placeholder="Password" required>
                        @error('password')
                            <span class="text-red-400 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <input type="password" name="password_confirmation" id="password-confirm"
                            class="w-full px-4 py-3 bg-[#1a1a1c] text-white border border-pink-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400"
                            placeholder="Confirm Password" required>
                    </div>

                    <!-- Terms -->
                    <div class="mb-4 flex items-center">
                        <input id="terms" name="terms" type="checkbox" required
                               class="h-4 w-4 text-pink-500 focus:ring-pink-400 border-gray-300 rounded">
                        <label for="terms" class="ml-2 text-sm text-gray-300">
                            I agree to the <a href="#" class="text-pink-400 hover:underline">Terms</a> and
                            <a href="#" class="text-pink-400 hover:underline">Privacy Policy</a>.
                        </label>
                    </div>

                    <!-- Register Button -->
                    <div class="mb-4">
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-pink-600 to-purple-700 hover:from-pink-500 hover:to-purple-600 text-white font-bold py-3 rounded-lg shadow-[0_0_15px_#ff2bd8] transition hover:scale-105">
                            Register
                        </button>
                    </div>

                    <p class="text-center text-sm text-gray-300">Have an account?
                        <a href="{{ route('login') }}" class="text-pink-400 hover:underline font-medium">Login</a>
                    </p>
                </form>
            </div>

            <!-- Side Panel -->
            <div class="hidden md:flex md:w-1/2 flex-col items-center justify-center bg-gradient-to-br from-fuchsia-700 to-pink-600 p-10 text-white">
             
                <h3 class="text-3xl font-bold tracking-wide neon-glow">Paw Gaming Shop</h3>
                <p class="text-sm mt-3 text-pink-200">Neon Gaming Marketplace</p>
            </div>

        </div>
    </div>

@endsection
