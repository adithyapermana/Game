@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-[#0f172a] relative overflow-hidden px-4 py-10">
        
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-cyan-500/10 rounded-full blur-[120px] -translate-y-1/2 pointer-events-none"></div>
        <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-indigo-600/20 rounded-full blur-[120px] translate-y-1/2 pointer-events-none"></div>

        <div class="w-full max-w-6xl bg-slate-800/50 backdrop-blur-xl border border-slate-700 rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row relative z-10">

            <div class="hidden md:flex md:w-5/12 bg-slate-900/50 relative items-center justify-center p-12 overflow-hidden group border-r border-slate-700/50">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5"></div>
                
                <div class="absolute w-72 h-72 bg-gradient-to-tr from-indigo-500/20 to-cyan-500/20 rounded-full blur-3xl group-hover:scale-110 transition-transform duration-700"></div>

                <div class="relative z-10 text-center">
                    <div class="w-24 h-24 bg-gradient-to-br from-cyan-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-cyan-500/30 mx-auto mb-8 transform group-hover:-translate-y-2 transition-transform duration-500">
                        <i class="fas fa-user-astronaut text-5xl text-white"></i>
                    </div>
                    <h2 class="text-3xl font-black text-white tracking-tight mb-4">
                        JOIN THE <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-500">SQUAD</span>
                    </h2>
                    <p class="text-slate-400 leading-relaxed">
                        Buat akun sekarang dan dapatkan akses ke ribuan game original dengan harga terbaik.
                    </p>
                    
                    <div class="mt-10 grid grid-cols-2 gap-4 text-left">
                        <div class="p-4 rounded-xl bg-slate-800/50 border border-slate-700">
                            <i class="fas fa-bolt text-cyan-400 mb-2"></i>
                            <p class="text-xs text-slate-400">Proses Cepat</p>
                            <p class="font-bold text-white">Instan</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-800/50 border border-slate-700">
                            <i class="fas fa-shield-alt text-indigo-400 mb-2"></i>
                            <p class="text-xs text-slate-400">Transaksi</p>
                            <p class="font-bold text-white">Aman</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-full md:w-7/12 p-8 md:p-12 bg-[#0f172a]/80">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-white mb-2">Create Account</h2>
                    <p class="text-slate-400 text-sm">Lengkapi data diri Anda untuk mendaftar.</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-5 group">
                        <label for="name" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 group-focus-within:text-cyan-400 transition-colors">Full Name</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-user text-slate-500 group-focus-within:text-cyan-400 transition-colors"></i>
                            </div>
                            <input id="name" type="text" 
                                class="w-full pl-11 pr-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all duration-300 @error('name') border-rose-500 @enderror" 
                                name="name" value="{{ old('name') }}" required autofocus placeholder="John Doe">
                        </div>
                        @error('name')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5 group">
                        <label for="email" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 group-focus-within:text-cyan-400 transition-colors">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-slate-500 group-focus-within:text-cyan-400 transition-colors"></i>
                            </div>
                            <input id="email" type="email" 
                                class="w-full pl-11 pr-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all duration-300 @error('email') border-rose-500 @enderror" 
                                name="email" value="{{ old('email') }}" required placeholder="name@example.com">
                        </div>
                        @error('email')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                        <div class="group">
                            <label for="password" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 group-focus-within:text-indigo-400 transition-colors">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-slate-500 group-focus-within:text-indigo-400 transition-colors"></i>
                                </div>
                                <input id="password" type="password" 
                                    class="w-full pl-11 pr-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-300 @error('password') border-rose-500 @enderror" 
                                    name="password" required autocomplete="new-password" placeholder="••••••••">
                            </div>
                            @error('password')
                                <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="group">
                            <label for="password-confirm" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 group-focus-within:text-indigo-400 transition-colors">Confirm</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-check-circle text-slate-500 group-focus-within:text-indigo-400 transition-colors"></i>
                                </div>
                                <input id="password-confirm" type="password" 
                                    class="w-full pl-11 pr-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-300" 
                                    name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
                            </div>
                        </div>
                    </div>

                    <div class="mb-8 flex items-start">
                        <div class="flex items-center h-5">
                            <input id="terms" name="terms" type="checkbox" required 
                                class="w-4 h-4 rounded border-slate-600 bg-slate-900 text-cyan-500 focus:ring-cyan-500 focus:ring-offset-slate-800 transition-colors">
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="terms" class="text-slate-400">
                                I agree to the <a href="#" class="text-cyan-400 hover:text-cyan-300 hover:underline">Terms of Service</a> and <a href="#" class="text-cyan-400 hover:text-cyan-300 hover:underline">Privacy Policy</a>.
                            </label>
                        </div>
                    </div>

                    <button type="submit" 
                        class="w-full bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 text-white font-bold py-4 rounded-xl shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2">
                        <span>Daftar Sekarang</span>
                        <i class="fas fa-rocket"></i>
                    </button>

                    <div class="mt-8 text-center">
                        <p class="text-slate-400 text-sm">
                            Sudah punya akun? 
                            <a href="{{ route('login') }}" class="text-cyan-400 font-bold hover:text-cyan-300 hover:underline transition-colors">Login disini</a>
                        </p>
                    </div>
                </form>
            </div>

        </div>
        
        <div class="absolute bottom-4 text-center w-full pointer-events-none">
            <p class="text-slate-600 text-xs">&copy; {{ date('Y') }} Gamershop. All rights reserved.</p>
        </div>
    </div>
@endsection