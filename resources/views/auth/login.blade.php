@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-[#0f172a] relative overflow-hidden px-4 py-10">
        
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-600/20 rounded-full blur-[120px] -translate-y-1/2 pointer-events-none"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-cyan-500/10 rounded-full blur-[120px] translate-y-1/2 pointer-events-none"></div>

        <div class="w-full max-w-5xl bg-slate-800/50 backdrop-blur-xl border border-slate-700 rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row relative z-10">

            <div class="hidden md:flex md:w-1/2 bg-slate-900/50 relative items-center justify-center p-12 overflow-hidden group">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5"></div>
                
                <div class="absolute w-64 h-64 bg-gradient-to-br from-cyan-500/20 to-indigo-500/20 rounded-full blur-3xl group-hover:scale-110 transition-transform duration-700"></div>

                <div class="relative z-10 text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-cyan-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-cyan-500/30 mx-auto mb-6 transform group-hover:-translate-y-2 transition-transform duration-500">
                        <i class="fas fa-gamepad text-4xl text-white"></i>
                    </div>
                    <h2 class="text-4xl font-black text-white tracking-tight mb-2">
                        GAMER<span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-500">SHOP</span>
                    </h2>
                    <p class="text-slate-400 text-lg">Your Gateway to Digital Worlds.</p>
                </div>
            </div>

            <div class="w-full md:w-1/2 p-8 md:p-12 bg-[#0f172a]/80">
                <div class="text-center md:text-left mb-10">
                    <h2 class="text-3xl font-bold text-white mb-2">Welcome Back!</h2>
                    <p class="text-slate-400 text-sm">Masuk untuk mengakses library game Anda.</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-6 group">
                        <label for="email" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 group-focus-within:text-cyan-400 transition-colors">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-slate-500 group-focus-within:text-cyan-400 transition-colors"></i>
                            </div>
                            <input id="email" type="email" 
                                class="w-full pl-11 pr-4 py-3.5 bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all duration-300 @error('email') border-rose-500 focus:border-rose-500 focus:ring-rose-500 @enderror" 
                                name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="name@example.com">
                        </div>
                        @error('email')
                            <p class="text-rose-400 text-xs mt-2 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-8 group">
                        <div class="flex justify-between items-center mb-2">
                            <label for="password" class="block text-xs font-bold text-slate-400 uppercase tracking-wider group-focus-within:text-indigo-400 transition-colors">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs text-indigo-400 hover:text-indigo-300 transition-colors">Lupa Password?</a>
                            @endif
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-slate-500 group-focus-within:text-indigo-400 transition-colors"></i>
                            </div>
                            <input id="password" type="password" 
                                class="w-full pl-11 pr-4 py-3.5 bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-300 @error('password') border-rose-500 focus:border-rose-500 focus:ring-rose-500 @enderror" 
                                name="password" required autocomplete="current-password" placeholder="••••••••">
                        </div>
                        @error('password')
                            <p class="text-rose-400 text-xs mt-2 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" 
                        class="w-full bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 text-white font-bold py-4 rounded-xl shadow-lg shadow-cyan-500/25 hover:shadow-cyan-500/40 transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2">
                        <span>Masuk Sekarang</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>

                    <div class="mt-8 text-center">
                        <p class="text-slate-400 text-sm">
                            Belum punya akun? 
                            <a href="{{ route('register') }}" class="text-cyan-400 font-bold hover:text-cyan-300 hover:underline transition-colors">Daftar Gratis</a>
                        </p>
                    </div>
                </form>
            </div>

        </div>
        
        <div class="absolute bottom-4 text-center w-full">
            <p class="text-slate-600 text-xs">&copy; {{ date('Y') }} Gamershop. All rights reserved.</p>
        </div>
    </div>
@endsection