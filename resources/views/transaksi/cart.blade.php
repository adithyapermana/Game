@extends('layouts.user')

@section('content')

<section class="min-h-screen bg-[#0f172a] text-white py-12 relative overflow-hidden">
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-500/20 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-cyan-500/20 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-black text-white mb-4 tracking-tight">
                Shopping <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-500">Cart</span>
            </h1>
            <p class="text-slate-400 text-lg">Kelola pembelian game dan riwayat transaksimu.</p>
        </div>

        <div class="flex flex-wrap justify-center gap-4 mb-10">
            <a href="{{ route('home') }}"
               class="px-6 py-2.5 rounded-full border border-slate-700 bg-slate-800/50 hover:bg-slate-700 hover:border-cyan-500 text-slate-300 hover:text-white transition-all duration-300 flex items-center gap-2 group">
                <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                <span>Kembali Belanja</span>
            </a>
            
            <a href="{{ route('transaksi.library') }}"
               class="px-6 py-2.5 rounded-full border border-slate-700 bg-slate-800/50 hover:bg-slate-700 hover:border-indigo-500 text-slate-300 hover:text-white transition-all duration-300 flex items-center gap-2">
                <i class="fas fa-gamepad text-indigo-400"></i>
                <span>Library Saya</span>
            </a>

            <a href="{{ route('transaksi.transaksi') }}"
               class="px-6 py-2.5 rounded-full border border-slate-700 bg-slate-800/50 hover:bg-slate-700 hover:border-emerald-500 text-slate-300 hover:text-white transition-all duration-300 flex items-center gap-2">
                <i class="fas fa-history text-emerald-400"></i>
                <span>Riwayat Pembelian</span>
            </a>
        </div>

        @if(session('success'))
            <div class="mb-8 p-4 bg-emerald-500/10 border border-emerald-500/50 rounded-xl flex items-center gap-4 text-emerald-400 animate-fade-in-down">
                <div class="w-10 h-10 rounded-full bg-emerald-500/20 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-check"></i>
                </div>
                <div>
                    <h4 class="font-bold text-white">Berhasil!</h4>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <div class="space-y-4">
            @forelse($carts as $cart)
                <div class="group bg-slate-800 border border-slate-700 rounded-2xl p-5 md:p-6 flex flex-col md:flex-row items-start md:items-center justify-between hover:border-cyan-500/40 hover:shadow-lg hover:shadow-cyan-500/10 transition-all duration-300">
                    
                    <div class="flex items-start gap-5 w-full md:w-auto mb-4 md:mb-0">
                        <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-slate-700 to-slate-600 flex items-center justify-center flex-shrink-0 shadow-inner">
                            <i class="fas fa-receipt text-2xl text-slate-400"></i>
                        </div>
                        
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="bg-slate-700 text-slate-300 text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">
                                    {{ $cart->kode_produk }}
                                </span>
                                <span class="text-slate-500 text-xs">
                                    {{ $cart->created_at->format('d M Y, H:i') }}
                                </span>
                            </div>
                            <h3 class="text-xl font-bold text-white group-hover:text-cyan-400 transition-colors">
                                {{ $cart->nama_user }} </h3>
                            <div class="mt-1 md:hidden">
                                <p class="text-lg font-bold text-amber-400">Rp {{ number_format($cart->harga, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="hidden md:block text-center px-4">
                        @if($cart->status == 'Selesai')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Selesai
                            </span>
                        @elseif($cart->status == 'Pending')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span> Menunggu Pembayaran
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span> {{ $cart->status }}
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-col md:flex-row items-end md:items-center gap-4 w-full md:w-auto border-t md:border-t-0 border-slate-700 pt-4 md:pt-0 mt-2 md:mt-0">
                        
                        <div class="hidden md:block text-right mr-4">
                            <p class="text-xs text-slate-400">Total Harga</p>
                            <p class="text-xl font-bold text-amber-400">Rp {{ number_format($cart->harga, 0, ',', '.') }}</p>
                        </div>

                        <div class="md:hidden w-full flex justify-between items-center mb-2">
                             <p class="text-sm text-slate-400">Status</p>
                             @if($cart->status == 'Selesai')
                                <span class="text-xs font-bold text-emerald-400">Selesai</span>
                             @elseif($cart->status == 'Pending')
                                <span class="text-xs font-bold text-amber-400">Pending</span>
                             @else
                                <span class="text-xs font-bold text-rose-400">{{ $cart->status }}</span>
                             @endif
                         </div>

                        <div class="flex items-center gap-3 w-full md:w-auto">
                            @if($cart->status == 'Pending')
                                <form action="{{ route('transaksi.bayar') }}" method="POST" class="flex-1 md:flex-none">
                                    @csrf
                                    <input type="hidden" name="cart_id" value="{{ $cart->id }}">
                                    <button type="submit" 
                                        class="w-full md:w-auto px-5 py-2.5 bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 rounded-xl text-white font-bold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transition-all duration-300 transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                        <i class="fas fa-credit-card"></i> Bayar
                                    </button>
                                </form>
                                
                                <form action="{{ route('transaksi.clearcart', $cart->id) }}" method="GET" 
                                      class="flex-1 md:flex-none"
                                      onsubmit="return confirm('Yakin ingin menghapus item ini?');">
                                    @csrf
                                    <button type="submit"
                                        class="w-full md:w-auto px-4 py-2.5 bg-slate-700 hover:bg-rose-500/20 hover:text-rose-400 border border-slate-600 hover:border-rose-500/50 rounded-xl text-slate-300 font-medium transition-all duration-300 flex items-center justify-center gap-2">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>

                            @elseif($cart->status == 'Selesai')
                                <a href="{{ route('transaksi.cetak', $cart->id) }}" target="_blank"
                                   class="w-full md:w-auto px-5 py-2.5 bg-slate-700 hover:bg-slate-600 border border-slate-600 rounded-xl text-white font-medium transition-all duration-300 flex items-center justify-center gap-2">
                                    <i class="fas fa-print text-cyan-400"></i> Cetak Struk
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-20 bg-slate-800/50 rounded-3xl border border-slate-700 border-dashed backdrop-blur-sm">
                    <div class="w-20 h-20 bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                        <i class="fas fa-shopping-basket text-4xl text-slate-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-2">Keranjang Kosong</h3>
                    <p class="text-slate-400 mb-8 max-w-md mx-auto">Sepertinya Anda belum menambahkan game apapun. Yuk cari game favoritmu sekarang!</p>
                    <a href="{{ route('home') }}" 
                       class="px-8 py-3 bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 rounded-full text-white font-bold shadow-lg shadow-cyan-500/30 transition-all duration-300 transform hover:-translate-y-1 inline-flex items-center gap-2">
                        <i class="fas fa-search"></i> Jelajahi Game
                    </a>
                </div>
            @endforelse
        </div>

    </div>
</section>

@endsection