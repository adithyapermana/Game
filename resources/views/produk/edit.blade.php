@extends('layouts.admin')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-pink-600 via-fuchsia-600 to-purple-700 px-4 py-10">
        <div
            class="w-full max-w-4xl bg-white bg-opacity-10 rounded-3xl shadow-[0_0_30px_rgba(255,0,150,0.7)] backdrop-blur-md flex flex-col md:flex-row overflow-hidden border border-pink-400/30">

            <!-- Left: Title -->
            <div class="md:w-1/2 p-10 flex flex-col justify-center items-center text-center">
                <h2 class="text-4xl font-extrabold text-pink-300 drop-shadow-[0_0_10px_#ff00ff]">Edit Game</h2>
                <p class="text-pink-200 mt-2 tracking-wide">Update game information</p>
            </div>

            <!-- Right: Form -->
            <div class="md:w-1/2 bg-white bg-opacity-10 rounded-3xl p-10">
                @if($errors->any())
                    <div class="mb-4 p-4 bg-pink-200 bg-opacity-20 border-l-4 border-pink-500 text-pink-100">
                        <ul class="list-disc ml-4">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Code -->
                    <input type="text" name="kode_produk" value="{{ old('kode_produk', $produk->kode_produk) }}"
                        class="w-full px-4 py-3 rounded-xl bg-white bg-opacity-20 text-pink-100 placeholder-pink-300 outline-none border border-pink-400/30 focus:ring-2 focus:ring-pink-400"
                        placeholder="Product Code" required>

                    <!-- Name -->
                    <input type="text" name="nama" value="{{ old('nama', $produk->nama) }}"
                        class="w-full px-4 py-3 rounded-xl bg-white bg-opacity-20 text-pink-100 placeholder-pink-300 outline-none border border-pink-400/30 focus:ring-2 focus:ring-pink-400"
                        placeholder="Game Name" required>

                    <!-- Price -->
                    <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}"
                        class="w-full px-4 py-3 rounded-xl bg-white bg-opacity-20 text-pink-100 placeholder-pink-300 outline-none border border-pink-400/30 focus:ring-2 focus:ring-pink-400"
                        placeholder="Price" required>

                    <!-- Stock -->
                    <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}"
                        class="w-full px-4 py-3 rounded-xl bg-white bg-opacity-20 text-pink-100 placeholder-pink-300 outline-none border border-pink-400/30 focus:ring-2 focus:ring-pink-400"
                        placeholder="Stock" required>

                    <!-- Category -->
                    <select name="kategori_id"
                        class="w-full px-4 py-3 rounded-xl bg-white bg-opacity-20 text-pink-100 outline-none border border-pink-400/30 focus:ring-2 focus:ring-pink-400"
                        required>
                        <option value="">Select Category</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $produk->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Platform -->
                    <select name="platform"
                        class="w-full px-4 py-3 rounded-xl bg-white bg-opacity-20 text-pink-100 outline-none border border-pink-400/30 focus:ring-2 focus:ring-pink-400"
                        required>
                        <option value="">Select Platform</option>
                        <option value="pc" {{ $produk->platform == 'pc' ? 'selected' : '' }}>PC</option>
                        <option value="mobile" {{ $produk->platform == 'mobile' ? 'selected' : '' }}>Mobile</option>
                        <option value="console" {{ $produk->platform == 'console' ? 'selected' : '' }}>Console</option>
                    </select>

                    <!-- ZIP Upload -->
                    <div>
                        <label class="block mb-2 text-sm text-pink-200">Game File (ZIP) - Optional</label>
                        <input type="file" name="zip_file"
                            class="w-full px-4 py-3 rounded-xl bg-white bg-opacity-20 text-pink-100 outline-none border border-pink-400/30 focus:ring-2 focus:ring-pink-400"
                            accept=".zip">
                        @if($produk->zip_file)
                            <p class="text-xs text-pink-200 mt-1">Current file: {{ $produk->zip_file }}</p>
                        @endif
                    </div>

                    <!-- Image -->
                    <div>
                        <label class="block mb-2 text-sm text-pink-200">Product Image</label>
                        <input type="file" name="gambar" accept="image/*"
                            class="w-full px-4 py-3 rounded-xl bg-white bg-opacity-20 text-pink-100 outline-none border border-pink-400/30 focus:ring-2 focus:ring-pink-400">
                        @if($produk->gambar)
                            <div class="mt-4 rounded-xl overflow-hidden w-32 h-32 shadow-[0_0_15px_rgba(255,0,200,0.6)]">
                                <img src="{{ asset('storage/' . $produk->gambar) }}" class="w-full h-full object-cover">
                            </div>
                        @endif
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-pink-500 via-fuchsia-500 to-purple-600 hover:shadow-[0_0_20px_rgba(255,0,200,1)] text-white font-bold py-3 rounded-xl transition-all duration-300">
                        Update Game
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
