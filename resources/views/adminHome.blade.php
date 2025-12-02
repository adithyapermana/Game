@extends('layouts.admin')

@section('content')
    <section class="min-h-screen p-6">
        <div class="max-w-7xl mx-auto">
            <!-- Header Section -->
            <div class="flex justify-between items-center mb-8 bg-white p-6 rounded-xl shadow-md border border-gray-200">
                <div>
                    <h2 class="text-4xl font-bold text-gray-800 mb-2">Game Management</h2>
                    <p class="text-gray-600 text-lg">Manage your game inventory</p>
                </div>
                <a href="{{ route('produk.create') }}"
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-700 transition-all duration-300 rounded-lg text-white font-semibold flex items-center gap-3 shadow hover:shadow-md transform hover:scale-105">
                    <i class="fas fa-plus-circle text-lg"></i>
                    <span>Add New Game</span>
                </a>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-xl overflow-hidden shadow-lg border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-gray-800 font-semibold">Image</th>
                                <th class="px-6 py-4 text-left text-gray-800 font-semibold">Code</th>
                                <th class="px-6 py-4 text-left text-gray-800 font-semibold">Name</th>
                                <th class="px-6 py-4 text-left text-gray-800 font-semibold">Price</th>
                                <th class="px-6 py-4 text-left text-gray-800 font-semibold">Category</th>
                                <th class="px-6 py-4 text-left text-gray-800 font-semibold">Stock</th>
                                <th class="px-6 py-4 text-left text-gray-800 font-semibold">Platform</th>
                                <th class="px-6 py-4 text-left text-gray-800 font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($produks as $produk)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        @if($produk->gambar)
                                            <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}"
                                                class="w-24 h-24 object-cover rounded-lg shadow hover:scale-105 transition-transform duration-200"
                                                onerror="this.src='{{ asset('images/default-game.jpg') }}'">
                                        @else
                                            <div
                                                class="w-24 h-24 rounded-lg bg-gradient-to-r from-blue-400 to-purple-500 flex items-center justify-center shadow">
                                                <i class="fas fa-gamepad text-3xl text-white opacity-70"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-gray-700">{{ $produk->kode_produk }}</td>
                                    <td class="px-6 py-4 text-gray-800 font-medium capitalize">{{ $produk->nama }}</td>
                                    <td class="px-6 py-4 font-medium">
                                        <span class="text-blue-600 font-bold text-lg">
                                            Rp {{ number_format($produk->harga, 2, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-4 py-1 bg-blue-100 rounded-full text-blue-700 capitalize font-medium">
                                            {{ $produk->kategori->nama ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-4 py-1 rounded-full text-sm font-medium
                                            @if($produk->stok > 10) bg-green-100 text-green-700
                                            @elseif($produk->stok > 0) bg-yellow-100 text-yellow-700
                                            @else bg-red-100 text-red-700 @endif">
                                            {{ $produk->stok }} units
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-gray-800 uppercase font-medium">{{ $produk->platform }}</span>
                                    </td>
                                    <td class="px-6 py-4 space-x-2">
                                        <a href="{{ route('produk.edit', ['id' => $produk->id]) }}"
                                            class="px-4 py-2 bg-blue-500 hover:bg-blue-600 transition duration-300 rounded-lg text-white inline-flex items-center gap-2 hover:shadow">
                                            <i class="fas fa-edit"></i>
                                            <span>Edit</span>
                                        </a>
                                        <form action="{{ route('produk.destroy', $produk->id) }}" method="POST"
                                            class="inline-block" id="deleteForm{{ $produk->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete({{ $produk->id }})"
                                                class="px-4 py-2 bg-red-600 hover:bg-red-700 transition duration-300 rounded-lg text-white inline-flex items-center gap-2 hover:shadow">
                                                <i class="fas fa-trash-alt"></i>
                                                <span>Delete</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center px-6 py-8 text-gray-400">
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

    
        <script>
            function confirmDelete(id) {
                if (confirm('Are you sure you want to delete this game? This action cannot be undone.')) {
                    document.getElementById('deleteForm' + id).submit();
                }
            }
        </script>
 

@endsection