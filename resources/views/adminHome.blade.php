@extends('layouts.admin')

@section('content')
    <section class="min-h-screen p-6 bg-gradient-to-br from-pink-700 via-pink-900 to-fuchsia-800">
        <div class="max-w-7xl mx-auto">
            <!-- Header Section -->
            <div class="flex justify-between items-center mb-8 bg-pink-100/10 backdrop-blur-xl p-6 rounded-xl shadow-lg border border-pink-400/30">
                <div>
                    <h2 class="text-4xl font-extrabold text-pink-300 drop-shadow-[0_0_10px_#ff4dff] mb-2">Game Management</h2>
                    <p class="text-pink-200 text-lg drop-shadow-[0_0_6px_#ff4dff]">Manage your game inventory</p>
                </div>
                <a href="{{ route('produk.create') }}"
                    class="px-6 py-3 bg-pink-600 hover:bg-fuchsia-600 transition-all duration-300 rounded-lg text-white font-semibold flex items-center gap-3 shadow-lg hover:shadow-pink-400/40 transform hover:scale-105 drop-shadow-[0_0_10px_#ff4dff]">
                    <i class="fas fa-plus-circle text-lg"></i>
                    <span>Add New Game</span>
                </a>
            </div>

            <!-- Table -->
            <div class="bg-pink-100/10 backdrop-blur-xl rounded-xl overflow-hidden shadow-xl border border-pink-500/30">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-white">
                        <thead class="bg-pink-800/50">
                            <tr>
                                <th class="px-6 py-4 text-left font-semibold">Image</th>
                                <th class="px-6 py-4 text-left font-semibold">Code</th>
                                <th class="px-6 py-4 text-left font-semibold">Name</th>
                                <th class="px-6 py-4 text-left font-semibold">Price</th>
                                <th class="px-6 py-4 text-left font-semibold">Category</th>
                                <th class="px-6 py-4 text-left font-semibold">Stock</th>
                                <th class="px-6 py-4 text-left font-semibold">Platform</th>
                                <th class="px-6 py-4 text-left font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-pink-500/20">
                            @forelse($produks as $produk)
                                <tr class="hover:bg-pink-900/30 transition">
                                    <td class="px-6 py-4">
                                        @if($produk->gambar)
                                            <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}"
                                                class="w-24 h-24 object-cover rounded-lg shadow-lg hover:scale-105 transition-transform duration-200"
                                                onerror="this.src='{{ asset('images/default-game.jpg') }}'">
                                        @else
                                            <div
                                                class="w-24 h-24 rounded-lg bg-gradient-to-r from-pink-500 to-fuchsia-600 flex items-center justify-center shadow-lg">
                                                <i class="fas fa-gamepad text-3xl text-white opacity-70"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">{{ $produk->kode_produk }}</td>
                                    <td class="px-6 py-4 font-medium">{{ $produk->nama }}</td>
                                    <td class="px-6 py-4 font-bold text-pink-300 text-lg drop-shadow-[0_0_6px_#ff4dff]">
                                        Rp {{ number_format($produk->harga, 2, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-4 py-1 bg-pink-600/40 border border-pink-400 rounded-full text-pink-200 capitalize font-medium">
                                            {{ $produk->kategori->nama ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-4 py-1 rounded-full text-sm font-medium
                                            @if($produk->stok > 10) bg-green-600/40 text-green-200
                                            @elseif($produk->stok > 0) bg-yellow-600/40 text-yellow-200
                                            @else bg-red-600/40 text-red-200 @endif">
                                            {{ $produk->stok }} units
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 uppercase font-medium">{{ $produk->platform }}</td>
                                    <td class="px-6 py-4 space-x-2">
                                        <a href="{{ route('produk.edit', ['id' => $produk->id]) }}"
                                            class="px-4 py-2 bg-fuchsia-600 hover:bg-fuchsia-700 transition duration-300 rounded-lg text-white inline-flex items-center gap-2 shadow-md hover:shadow-pink-500/40">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        <form action="{{ route('produk.destroy', $produk->id) }}" method="POST"
                                            class="inline-block" id="deleteForm{{ $produk->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete({{ $produk->id }})"
                                                class="px-4 py-2 bg-pink-700 hover:bg-pink-800 transition duration-300 rounded-lg text-white inline-flex items-center gap-2 shadow-md hover:shadow-red-500/40">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center px-6 py-8 text-pink-200">
                                        <i class="fas fa-gamepad text-4xl mb-3"></i>
                                        <p class="text-lg">No games available.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Script Popup Delete -->
    <script>
        function confirmDelete(id) {
            if (confirm('Are you sure you want to delete this game? This action cannot be undone.')) {
                document.getElementById('deleteForm' + id).submit();
                setTimeout(() => {
                    alert('Produk berhasil dihapus!');
                }, 300); 
            }
        }
    </script>

@endsection
