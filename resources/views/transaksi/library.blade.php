@extends('layouts.user')

@section('content')

<section class="min-h-screen bg-[#0f172a] text-white py-12 relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-96 bg-gradient-to-b from-indigo-900/20 to-transparent pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-cyan-500/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="flex flex-col md:flex-row justify-between items-end mb-10 border-b border-slate-700/50 pb-6">
            <div>
                <h1 class="text-4xl font-black text-white tracking-tight mb-2">
                    My <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-500">Library</span>
                </h1>
                <p class="text-slate-400 flex items-center gap-2">
                    <i class="fas fa-layer-group text-indigo-400"></i>
                    <span>Koleksi Game Anda ({{ $transaksis->count() }})</span>
                </p>
            </div>
            
            <div class="mt-4 md:mt-0 flex gap-3">
                <div class="relative group">
                    <input type="text" placeholder="Cari game..." class="bg-slate-800/50 border border-slate-700 text-sm rounded-full py-2 px-4 pl-10 focus:outline-none focus:border-cyan-500 transition-all w-48 focus:w-64 text-slate-300 placeholder-slate-500">
                    <i class="fas fa-search absolute left-3.5 top-2.5 text-slate-500 group-focus-within:text-cyan-400 transition-colors"></i>
                </div>
            </div>
        </div>

        @if($transaksis->isNotEmpty())
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                @foreach($transaksis as $item)
                    <div class="group relative rounded-xl overflow-hidden bg-slate-800 shadow-xl transition-all duration-300 hover:shadow-cyan-500/20 hover:-translate-y-1 hover:ring-2 hover:ring-cyan-500/50">
                        
                        <div class="aspect-[3/4] relative overflow-hidden">
                            @if($item->produk->gambar)
                                <img src="{{ asset('storage/' . $item->produk->gambar) }}" alt="{{ $item->produk->nama }}" 
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110 group-hover:blur-[2px]">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-slate-700 to-slate-800 flex flex-col items-center justify-center group-hover:blur-[2px] transition-all">
                                    <i class="fas fa-gamepad text-5xl text-slate-600 mb-2"></i>
                                    <span class="text-xs text-slate-500 font-mono">NO IMAGE</span>
                                </div>
                            @endif

                            <div class="absolute top-2 left-2 z-20">
                                @if($item->status == 'Selesai')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500 text-white shadow-sm flex items-center gap-1">
                                        <i class="fas fa-check-circle"></i> OWNED
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500 text-black shadow-sm flex items-center gap-1">
                                        <i class="fas fa-clock"></i> {{ strtoupper($item->status) }}
                                    </span>
                                @endif
                            </div>

                            <div class="absolute inset-0 bg-slate-900/80 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col items-center justify-center gap-3 p-4 z-10 backdrop-blur-sm">
                                
                                <a href="{{ route('user.library.play', $item->id) }}" 
                                   class="w-full py-2.5 bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 rounded-lg text-white font-bold shadow-lg shadow-cyan-500/30 transform transition-transform hover:scale-105 flex items-center justify-center gap-2">
                                    <i class="fas fa-play"></i> Mainkan
                                </a>

                                <a href="{{ route('user.library.download', $item->id) }}" 
                                   class="w-full py-2 bg-slate-700 hover:bg-slate-600 border border-slate-600 rounded-lg text-slate-200 font-medium text-sm transition-colors flex items-center justify-center gap-2">
                                    <i class="fas fa-download"></i> Unduh
                                </a>

                                <form action="{{ route('user.library.delete', $item->id) }}" method="POST" 
                                      class="absolute top-2 right-2"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus game ini dari library?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-full bg-rose-500/20 hover:bg-rose-500 text-rose-400 hover:text-white transition-all flex items-center justify-center" title="Hapus dari Library">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="absolute bottom-0 left-0 w-full bg-slate-900/90 backdrop-blur-md p-3 border-t border-slate-700 transform translate-y-0 group-hover:translate-y-full transition-transform duration-300">
                            <h3 class="text-sm font-bold text-white truncate" title="{{ $item->produk->nama }}">
                                {{ $item->produk->nama }}
                            </h3>
                            <p class="text-[10px] text-slate-400 mt-0.5">
                                Dibeli: {{ $item->created_at->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

        @else
            <div class="flex flex-col items-center justify-center py-24 text-center border-2 border-dashed border-slate-800 rounded-3xl bg-slate-800/30">
                <div class="w-24 h-24 bg-slate-800 rounded-full flex items-center justify-center mb-6 shadow-inner relative group">
                    <i class="fas fa-ghost text-4xl text-slate-600 group-hover:text-cyan-400 transition-colors duration-300"></i>
                    <div class="absolute w-full h-full rounded-full border border-cyan-500/30 scale-110 opacity-0 group-hover:opacity-100 animate-ping"></div>
                </div>
                <h2 class="text-2xl font-bold text-white mb-2">Library Kosong</h2>
                <p class="text-slate-400 max-w-md mb-8">Anda belum memiliki game apapun. Jelajahi toko kami dan temukan petualangan baru!</p>
                <a href="{{ route('home') }}" 
                   class="px-8 py-3 bg-white text-slate-900 hover:bg-cyan-400 hover:text-white rounded-full font-bold transition-all duration-300 shadow-lg hover:shadow-cyan-500/40 flex items-center gap-2">
                    <i class="fas fa-store"></i> Belanja Game
                </a>
            </div>
        @endif
    </div>
</section>

@endsection