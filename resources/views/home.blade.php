@extends('layouts.user')

@section('content')

<!-- Games Section -->
<section id="games-section" class="py-16 bg-gradient-to-br from-pink-700 via-pink-900 to-fuchsia-800 text-white min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="flex justify-between items-center mb-12 bg-pink-100/10 backdrop-blur-xl p-6 rounded-xl shadow-lg border border-pink-500/30">
            <div>
                <h2 class="text-4xl font-extrabold text-pink-300 drop-shadow-[0_0_10px_#ff4dff]">Game</h2>
                <p class="text-pink-200 text-lg drop-shadow-[0_0_6px_#ff4dff]">Terpopuler</p>
            </div>

            <div class="flex gap-4">
                <a href="{{ route('transaksi.cart') }}"
                    class="px-5 py-3 bg-pink-600 hover:bg-fuchsia-600 rounded-lg text-white font-semibold flex items-center gap-2 transition-all duration-300 shadow-lg hover:shadow-pink-400/40 hover:scale-105 drop-shadow-[0_0_10px_#ff4dff]">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Pembayaran</span>
                </a>

                <a href="{{ route('transaksi.library') }}"
                    class="px-5 py-3 bg-fuchsia-600 hover:bg-pink-600 rounded-lg text-white font-semibold flex items-center gap-2 transition-all duration-300 shadow-lg hover:shadow-pink-400/40 hover:scale-105 drop-shadow-[0_0_10px_#ff4dff]">
                    <i class="fas fa-book"></i>
                    <span>Library</span>
                </a>
            </div>
        </div>

        @if($produks->isNotEmpty())
            <!-- Game Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8" id="game-grid">
                @foreach($produks as $index => $produk)
                    <div
                        class="bg-pink-100/5 backdrop-blur-md rounded-xl overflow-hidden shadow-xl border border-pink-500/30 transform hover:scale-105 hover:shadow-pink-500/30 hover:drop-shadow-[0_0_12px_#ff4dff] transition-all duration-300 {{ $index > 5 ? 'hidden more-games' : '' }}">

                        <!-- IMG -->
                        <div class="relative h-52 bg-pink-900/30">
                            @if($produk->gambar)
                                <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full bg-gradient-to-r from-pink-600 to-fuchsia-700">
                                    <i class="fas fa-gamepad text-5xl text-white opacity-70"></i>
                                </div>
                            @endif

                            <!-- Platform -->
                            <span class="absolute top-3 left-3 bg-black/60 px-3 py-1 rounded-full text-xs flex items-center gap-1">
                                @switch($produk->platform)
                                    @case('Steam') <i class="fab fa-steam"></i>@break
                                    @case('Epic Games') <i class="fas fa-gamepad"></i>@break
                                    @case('PlayStation') <i class="fab fa-playstation"></i>@break
                                    @case('Xbox') <i class="fab fa-xbox"></i>@break
                                    @default <i class="fas fa-desktop"></i>
                                @endswitch
                                {{ $produk->platform }}
                            </span>

                            <!-- Stock -->
                            <span class="absolute top-3 right-3 text-xs px-3 py-1 rounded-full font-semibold
                                @if($produk->stok > 10) bg-green-600 @elseif($produk->stok > 0) bg-yellow-600 @else bg-red-600 @endif">
                                @if($produk->stok > 10)
                                    <i class="fas fa-check mr-1"></i>In Stock
                                @elseif($produk->stok > 0)
                                    <i class="fas fa-exclamation mr-1"></i>Low Stock
                                @else
                                    <i class="fas fa-times mr-1"></i>Out of Stock
                                @endif
                            </span>
                        </div>

                        <!-- Card Body -->
                        <div class="p-5">
                            <div class="flex justify-between mb-3">
                                <h3 class="text-xl font-bold text-pink-200">{{ $produk->nama }}</h3>
                                <span class="text-xs bg-pink-700/70 px-2 py-1 rounded">{{ $produk->kode_produk }}</span>
                            </div>

                            <p class="text-pink-300 text-sm mb-3">{{ $produk->kategori->nama ?? 'Uncategorized' }}</p>

                            <div class="flex justify-between items-center mb-4">
                                <div class="text-xl font-extrabold text-pink-300 drop-shadow-[0_0_8px_#ff4dff]">
                                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                </div>
                                <span class="text-sm text-pink-200">Stock: {{ $produk->stok }}</span>
                            </div>

                            <!-- BUY BUTTON -->
                            @if($produk->stok > 0)
                                @auth
                                    <form action="{{ route('transaksi.beli') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                                        <button type="submit"
                                            class="w-full px-4 py-2 bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 rounded-lg font-semibold text-white transition-all duration-300 shadow-lg hover:shadow-orange-500/40">
                                            <i class="fas fa-cart-plus mr-2"></i>Add to Cart
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}"
                                        class="block w-full px-4 py-2 bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 rounded-lg font-semibold text-white text-center shadow-lg">
                                        <i class="fas fa-sign-in-alt mr-2"></i>Login to Buy
                                    </a>
                                @endauth
                            @else
                                <button disabled class="w-full px-4 py-2 bg-gray-600 text-gray-300 rounded-lg cursor-not-allowed">
                                    <i class="fas fa-ban mr-1"></i>Out of Stock
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Load More -->
            @if($produks->count() > 6)
                <div class="text-center mt-10">
                    <button id="load-more"
                        class="px-8 py-3 bg-fuchsia-600 hover:bg-pink-600 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-pink-400/40 hover:scale-105 text-white drop-shadow-[0_0_10px_#ff4dff]">
                        View All Games
                    </button>
                </div>
            @endif

        @else
            <p class="text-center text-pink-200 text-lg">Belum ada produk tersedia.</p>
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
