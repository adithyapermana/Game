@extends('layouts.user')

@section('content')

<section id="games-section" class="py-20 bg-[#0f172a] text-white min-h-screen relative overflow-hidden">
    
    <div class="absolute top-0 left-0 w-96 h-96 bg-indigo-500/30 rounded-full blur-[120px] -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-cyan-500/20 rounded-full blur-[120px] translate-x-1/2 translate-y-1/2 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="flex flex-col md:flex-row justify-between items-end mb-16 border-b border-slate-700 pb-6">
            <div>
                <span class="text-cyan-400 font-bold tracking-wider uppercase text-sm mb-2 block">Premium Marketplace</span>
                <h2 class="text-5xl font-black text-white tracking-tight drop-shadow-lg">
                    GAMER<span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-500">SHOP</span>
                </h2>
            </div>

            <div class="flex gap-3 mt-6 md:mt-0">
                <a href="{{ route('transaksi.cart') }}"
                    class="group relative px-6 py-3 bg-slate-800 hover:bg-slate-700 border border-slate-600 rounded-full text-white font-medium transition-all duration-300 flex items-center gap-2 overflow-hidden shadow-lg">
                    <span class="absolute inset-0 w-0 bg-cyan-600 transition-all duration-[250ms] ease-out group-hover:w-full opacity-20"></span>
                    <i class="fas fa-shopping-cart text-cyan-400 group-hover:text-cyan-200"></i>
                    <span>Keranjang</span>
                </a>

                <a href="{{ route('transaksi.library') }}"
                    class="group relative px-6 py-3 bg-slate-800 hover:bg-slate-700 border border-slate-600 rounded-full text-white font-medium transition-all duration-300 flex items-center gap-2 overflow-hidden shadow-lg">
                    <span class="absolute inset-0 w-0 bg-indigo-600 transition-all duration-[250ms] ease-out group-hover:w-full opacity-20"></span>
                    <i class="fas fa-layer-group text-indigo-400 group-hover:text-indigo-200"></i>
                    <span>Library Saya</span>
                </a>
            </div>
        </div>

        @if($produks->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="game-grid">
                @foreach($produks as $index => $produk)
                    <div class="group relative h-[420px] rounded-2xl overflow-hidden bg-slate-800 border border-slate-700 shadow-xl transition-all duration-500 hover:shadow-cyan-500/20 hover:-translate-y-2 hover:border-cyan-500/50 {{ $index > 7 ? 'hidden more-games' : '' }}">

                        <div class="absolute inset-0 w-full h-full">
                            @if($produk->gambar)
                                <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}"
                                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-slate-700 to-slate-800 flex items-center justify-center">
                                    <i class="fas fa-gamepad text-6xl text-slate-600"></i>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/60 to-transparent opacity-90 group-hover:opacity-80 transition-opacity duration-300"></div>
                        </div>

                        <div class="absolute top-4 left-4 z-20">
                            <span class="px-3 py-1 bg-slate-900/80 backdrop-blur-md border border-slate-600 rounded-lg text-xs font-bold text-white flex items-center gap-1 shadow-sm">
                                @switch($produk->platform)
                                    @case('Steam') <i class="fab fa-steam text-cyan-400"></i>@break
                                    @case('Epic Games') <i class="fas fa-gamepad text-white"></i>@break
                                    @case('PlayStation') <i class="fab fa-playstation text-blue-400"></i>@break
                                    @case('Xbox') <i class="fab fa-xbox text-green-400"></i>@break
                                    @default <i class="fas fa-desktop text-slate-400"></i>
                                @endswitch
                                {{ $produk->platform }}
                            </span>
                        </div>

                        <div class="absolute top-4 right-4 z-20">
                            @if($produk->stok > 0)
                                <div class="w-3 h-3 rounded-full bg-emerald-400 shadow-[0_0_10px_#34d399]"></div>
                            @else
                                <div class="w-3 h-3 rounded-full bg-rose-500 shadow-[0_0_10px_#f43f5e]"></div>
                            @endif
                        </div>

                        <div class="absolute bottom-0 left-0 w-full p-6 z-20 transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                            <p class="text-cyan-300 text-xs font-bold uppercase tracking-wider mb-1">{{ $produk->kategori->nama ?? 'Game' }}</p>

                            <h3 class="text-xl font-bold text-white leading-tight mb-2 line-clamp-2 drop-shadow-md group-hover:text-cyan-100 transition-colors">
                                {{ $produk->nama }}
                            </h3>

                            <div class="flex justify-between items-end border-b border-slate-600 pb-4 mb-4">
                                <div>
                                    <p class="text-xs text-slate-300 mb-0.5">Harga Terbaik</p>
                                    <p class="text-2xl font-black text-amber-300 drop-shadow-sm">
                                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-slate-400">Sisa Stok</p>
                                    <p class="text-sm font-medium text-white">{{ $produk->stok }} Key</p>
                                </div>
                            </div>

                            @if($produk->stok > 0)
                                @auth
                                    <form action="{{ route('transaksi.beli') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                                        <button type="submit"
                                            class="w-full py-3 rounded-xl font-bold text-sm bg-white text-slate-900 hover:bg-cyan-400 hover:text-white transition-all duration-300 shadow-lg flex justify-center items-center gap-2 group-hover:shadow-cyan-400/50">
                                            <span>Beli Sekarang</span>
                                            <i class="fas fa-arrow-right -rotate-45 group-hover:rotate-0 transition-transform duration-300"></i>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}"
                                        class="block w-full py-3 rounded-xl font-bold text-sm bg-slate-700/50 backdrop-blur-md text-white border border-slate-500 hover:bg-white hover:text-slate-900 text-center transition-all duration-300">
                                        Login
                                    </a>
                                @endauth
                            @else
                                <button disabled class="w-full py-3 rounded-xl font-bold text-sm bg-slate-700 text-slate-400 cursor-not-allowed border border-slate-600">
                                    Stok Habis
                                </button>
                            @endif
                        </div>

                    </div>
                @endforeach
            </div>

            @if($produks->count() > 8)
                <div class="flex justify-center mt-20">
                    <button id="load-more"
                        class="px-10 py-4 bg-slate-800 border border-slate-600 rounded-full text-white font-semibold hover:border-cyan-400 hover:text-cyan-400 hover:bg-slate-700 transition-all duration-300 tracking-wide shadow-md">
                        MUAT LEBIH BANYAK
                    </button>
                </div>
            @endif

        @else
            <div class="min-h-[400px] flex flex-col items-center justify-center border-2 border-dashed border-slate-700 rounded-3xl bg-slate-800/50 backdrop-blur-sm">
                <div class="p-4 bg-slate-700 rounded-full mb-4">
                    <i class="fas fa-search text-3xl text-slate-400"></i>
                </div>
                <h3 class="text-xl font-bold text-white">Belum ada produk</h3>
                <p class="text-slate-400 mt-2">Cek kembali nanti untuk update game terbaru.</p>
            </div>
        @endif

    </div>
</section>

<script>
    const loadMoreButton = document.getElementById('load-more');
    if (loadMoreButton) {
        loadMoreButton.addEventListener('click', () => {
            document.querySelectorAll('.more-games').forEach(el => el.classList.remove('hidden'));
            loadMoreButton.classList.add('hidden');
        });
    }
</script>

@endsection