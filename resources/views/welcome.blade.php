@extends('layouts.auth')

@section('content')

<section class="relative min-h-screen bg-[#0f172a] flex items-center justify-center overflow-hidden pt-16">
    
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-slate-800 via-[#0f172a] to-[#0f172a] opacity-50 z-0"></div>
    
    <div class="absolute top-20 left-10 w-72 h-72 bg-indigo-600/20 rounded-full blur-[100px] animate-pulse z-0"></div>
    <div class="absolute bottom-20 right-10 w-96 h-96 bg-cyan-500/10 rounded-full blur-[100px] animate-pulse z-0"></div>

    <div class="absolute top-1/4 left-1/4 text-slate-800/50 text-6xl animate-bounce duration-[3000ms] z-0">
        <i class="fas fa-gamepad transform -rotate-12"></i>
    </div>
    <div class="absolute bottom-1/3 right-1/4 text-slate-800/50 text-8xl animate-bounce duration-[4000ms] z-0">
        <i class="fas fa-headset transform rotate-12"></i>
    </div>
    <div class="absolute top-1/3 right-10 text-slate-800/50 text-5xl animate-bounce duration-[5000ms] z-0">
        <i class="fas fa-ghost transform -rotate-6"></i>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-800/80 border border-slate-700 backdrop-blur-sm mb-8 shadow-lg animate-fade-in-up">
            <span class="relative flex h-3 w-3">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-3 w-3 bg-cyan-500"></span>
            </span>
            <span class="text-sm font-medium text-slate-300">Marketplace Game #1 Terpercaya</span>
        </div>

        <h1 class="text-5xl md:text-7xl font-black text-white mb-6 tracking-tight leading-tight drop-shadow-2xl">
            LEVEL UP YOUR <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-blue-500 to-indigo-600">GAMING EXPERIENCE</span>
        </h1>

        <p class="text-lg md:text-xl text-slate-400 mb-10 max-w-2xl mx-auto leading-relaxed">
            Temukan ribuan game original dengan harga terbaik. Pengiriman instan, transaksi aman, dan garansi uang kembali.
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-5 mb-16">
            <a href="#games-section"
               class="px-8 py-4 bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 text-white rounded-full font-bold text-lg shadow-[0_0_30px_rgba(34,211,238,0.3)] hover:shadow-[0_0_50px_rgba(99,102,241,0.5)] transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center gap-3">
                <i class="fas fa-rocket"></i> Mulai Belanja
            </a>

            @guest
                <a href="{{ route('login') }}"
                   class="px-8 py-4 bg-slate-800 hover:bg-slate-700 text-white border border-slate-600 hover:border-cyan-500/50 rounded-full font-bold text-lg transition-all duration-300 flex items-center justify-center gap-3 group">
                    <i class="fas fa-user group-hover:text-cyan-400 transition-colors"></i> Masuk Akun
                </a>
            @endguest
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto border-t border-slate-800 pt-10">
            <div class="flex flex-col items-center gap-2">
                <div class="w-12 h-12 rounded-xl bg-slate-800 flex items-center justify-center text-cyan-400 text-xl mb-1 shadow-lg shadow-cyan-900/20">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3 class="font-bold text-white">Pengiriman Instan</h3>
                <p class="text-sm text-slate-500">Kode voucher dikirim detik itu juga</p>
            </div>
            <div class="flex flex-col items-center gap-2">
                <div class="w-12 h-12 rounded-xl bg-slate-800 flex items-center justify-center text-indigo-400 text-xl mb-1 shadow-lg shadow-indigo-900/20">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="font-bold text-white">100% Aman</h3>
                <p class="text-sm text-slate-500">Garansi produk legal & original</p>
            </div>
            <div class="flex flex-col items-center gap-2">
                <div class="w-12 h-12 rounded-xl bg-slate-800 flex items-center justify-center text-emerald-400 text-xl mb-1 shadow-lg shadow-emerald-900/20">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 class="font-bold text-white">Layanan 24/7</h3>
                <p class="text-sm text-slate-500">Bantuan CS kapanpun Anda butuh</p>
            </div>
        </div>

    </div>
</section>

<script>
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});
</script>

@endsection