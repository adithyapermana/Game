@extends('layouts.admin')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-pink-600 via-pink-800 to-purple-900 px-4 py-10">
        <div
            class="w-full max-w-4xl bg-[#0e0e11] bg-opacity-80 border border-pink-600/40 rounded-3xl shadow-[0_0_25px_#ff2bd8] backdrop-blur-xl flex flex-col md:flex-row overflow-hidden">

            <!-- Left: Icon & Title -->
            <div class="md:w-1/2 p-10 flex flex-col justify-center items-center text-center">
                <i class="fas fa-gamepad text-6xl text-pink-400 mb-4 drop-shadow-[0_0_15px_#ff2bd8]"></i>
                <h2 class="text-3xl font-extrabold text-pink-300">Add New Game</h2>
                <p class="text-pink-200 mt-2 text-sm">Add a new downloadable game product</p>
            </div>

            <!-- Right: Form -->
            <div class="md:w-1/2 bg-[#18181b] bg-opacity-70 p-10">
                @if($errors->any())
                    <div class="mb-4 p-4 bg-pink-900/60 border-l-4 border-pink-500 text-pink-200 rounded-lg">
                        <ul class="list-disc ml-4">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Kode Produk -->
                    <div>
                        <input type="text" name="kode_produk" id="kode_produk"
                            class="w-full px-4 py-3 rounded-xl bg-[#242427] border border-pink-500 text-white placeholder-gray-400 focus:ring-2 focus:ring-pink-400"
                            value="{{ old('kode_produk') }}" placeholder="Product Code" required>
                    </div>

                    <!-- Nama -->
                    <div>
                        <input type="text" name="nama" id="nama"
                            class="w-full px-4 py-3 rounded-xl bg-[#242427] border border-pink-500 text-white placeholder-gray-400 focus:ring-2 focus:ring-pink-400"
                            value="{{ old('nama') }}" placeholder="Game Name" required>
                    </div>

                    <!-- Harga -->
                    <div>
                        <input type="number" name="harga" id="harga"
                            class="w-full px-4 py-3 rounded-xl bg-[#242427] border border-pink-500 text-white placeholder-gray-400 focus:ring-2 focus:ring-pink-400"
                            value="{{ old('harga') }}" placeholder="Price" required>
                    </div>

                    <!-- Stok -->
                    <div>
                        <input type="number" name="stok" id="stok"
                            class="w-full px-4 py-3 rounded-xl bg-[#242427] border border-pink-500 text-white placeholder-gray-400 focus:ring-2 focus:ring-pink-400"
                            value="{{ old('stok') }}" placeholder="Stock" required>
                    </div>

                    <!-- Kategori -->
                    <div>
                        <select name="kategori_id"
                            class="w-full px-4 py-3 rounded-xl bg-[#242427] border border-pink-500 text-white focus:ring-2 focus:ring-pink-400"
                            required>
                            <option value="">Select Category</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Platform -->
                    <div>
                        <select name="platform" id="platform"
                            class="w-full px-4 py-3 rounded-xl bg-[#242427] border border-pink-500 text-white focus:ring-2 focus:ring-pink-400"
                            required>
                            <option value="">Select Platform</option>
                            <option value="pc" {{ old('platform') == 'pc' ? 'selected' : '' }}>PC</option>
                            <option value="mobile" {{ old('platform') == 'mobile' ? 'selected' : '' }}>Mobile</option>
                            <option value="console" {{ old('platform') == 'console' ? 'selected' : '' }}>Console</option>
                        </select>
                    </div>

                    <!-- Game ZIP File -->
                    <div>
                        <label class="block mb-2 text-sm text-pink-300 font-semibold">Game File (ZIP)</label>
                        <input type="file" name="zip_file" id="file_game"
                            class="w-full px-4 py-3 rounded-xl bg-[#242427] border border-pink-500 text-white focus:ring-2 focus:ring-pink-400"
                            accept=".zip">
                    </div>

                    <!-- Product Image -->
                    <div>
                        <label class="block mb-2 text-sm text-pink-300 font-semibold">Product Image</label>
                        <input type="file" name="gambar" id="gambar"
                            class="w-full px-4 py-3 rounded-xl bg-[#242427] border border-pink-500 text-white focus:ring-2 focus:ring-pink-400"
                            accept="image/*">
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-pink-600 to-purple-700 hover:scale-105 text-white font-bold py-3 rounded-xl shadow-[0_0_12px_#ff2bd8] transition duration-300">
                            Save Game
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
