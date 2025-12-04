@extends('layouts.admin')

@section('content')
    <div class="min-h-screen flex items-center justify-center p-6 relative overflow-hidden">
        
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-indigo-600/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="w-full max-w-6xl bg-slate-800/80 backdrop-blur-xl border border-slate-700 rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row relative z-10">

            <div class="hidden md:flex md:w-1/3 bg-slate-900/50 relative flex-col items-center justify-center p-8 border-r border-slate-700/50 text-center">
                
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-6">Current Preview</h3>

                <div class="relative group w-48 aspect-[3/4] rounded-2xl overflow-hidden shadow-2xl shadow-black/50 mb-6 border border-slate-600">
                    @if($produk->gambar)
                        <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                    @else
                        <div class="w-full h-full bg-slate-800 flex items-center justify-center">
                            <i class="fas fa-image text-4xl text-slate-600"></i>
                        </div>
                    @endif
                    
                    <div class="absolute bottom-4 left-0 w-full px-4">
                        <span class="text-xs font-mono text-cyan-400 bg-black/50 px-2 py-1 rounded backdrop-blur-sm">
                            {{ $produk->kode_produk }}
                        </span>
                    </div>
                </div>

                <h2 class="text-xl font-bold text-white mb-1">{{ $produk->nama }}</h2>
                <p class="text-sm text-slate-400">{{ $produk->kategori->nama ?? 'No Category' }} &bull; {{ ucfirst($produk->platform) }}</p>
            </div>

            <div class="w-full md:w-2/3 p-8 md:p-10">
                
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-white">Edit Game</h2>
                        <p class="text-slate-400 text-sm">Perbarui informasi produk.</p>
                    </div>
                    <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" onsubmit="return confirm('Hapus permanen produk ini?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-10 h-10 rounded-xl bg-rose-500/10 hover:bg-rose-500 text-rose-500 hover:text-white transition-all flex items-center justify-center">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>

                @if($errors->any())
                    <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/50 rounded-xl flex items-start gap-3 text-rose-400 text-sm">
                        <i class="fas fa-exclamation-circle mt-0.5"></i>
                        <ul class="list-disc ml-2 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        
                        <div class="group">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kode Produk</label>
                            <input type="text" name="kode_produk" value="{{ old('kode_produk', $produk->kode_produk) }}"
                                class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all placeholder-slate-600">
                        </div>

                        <div class="group">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Nama Game</label>
                            <input type="text" name="nama" value="{{ old('nama', $produk->nama) }}"
                                class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all placeholder-slate-600">
                        </div>

                        <div class="group">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kategori</label>
                            <div class="relative">
                                <select name="kategori_id" class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                                    <option value="">Pilih Kategori</option>
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ old('kategori_id', $produk->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="absolute right-4 top-4 text-slate-500 pointer-events-none"><i class="fas fa-chevron-down text-xs"></i></span>
                            </div>
                        </div>

                        <div class="group">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Platform</label>
                            <div class="relative">
                                <select name="platform" class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all appearance-none">
                                    <option value="pc" {{ old('platform', $produk->platform) == 'pc' ? 'selected' : '' }}>PC</option>
                                    <option value="mobile" {{ old('platform', $produk->platform) == 'mobile' ? 'selected' : '' }}>Mobile</option>
                                    <option value="console" {{ old('platform', $produk->platform) == 'console' ? 'selected' : '' }}>Console</option>
                                </select>
                                <span class="absolute right-4 top-4 text-slate-500 pointer-events-none"><i class="fas fa-chevron-down text-xs"></i></span>
                            </div>
                        </div>

                        <div class="group">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Harga (IDR)</label>
                            <div class="relative">
                                <span class="absolute left-3 top-3 text-slate-500">Rp</span>
                                <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}"
                                    class="w-full pl-10 pr-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all">
                            </div>
                        </div>

                        <div class="group">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Stok</label>
                            <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}"
                                class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="group">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Update Cover (Optional)</label>
                            <label class="flex flex-col items-center justify-center w-full h-24 border-2 border-slate-700 border-dashed rounded-xl cursor-pointer bg-slate-900/50 hover:bg-slate-800 hover:border-cyan-500 transition-all group-hover:text-cyan-400">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-image text-slate-500 group-hover:text-cyan-400"></i>
                                    <span class="text-sm text-slate-400">Choose new image</span>
                                </div>
                                <input type="file" name="gambar" class="hidden" accept="image/*" />
                            </label>
                        </div>

                        <div class="group">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Update File (Optional)</label>
                            <label class="flex flex-col items-center justify-center w-full h-24 border-2 border-slate-700 border-dashed rounded-xl cursor-pointer bg-slate-900/50 hover:bg-slate-800 hover:border-indigo-500 transition-all group-hover:text-indigo-400">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-file-archive text-slate-500 group-hover:text-indigo-400"></i>
                                    <span class="text-sm text-slate-400">Choose new ZIP</span>
                                </div>
                                <input type="file" name="zip_file" class="hidden" accept=".zip" />
                            </label>
                            @if($produk->zip_file)
                                <p class="text-[10px] text-emerald-400 mt-1 flex items-center gap-1">
                                    <i class="fas fa-check-circle"></i> File saat ini tersedia
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row gap-4 pt-4 border-t border-slate-700">
                        <a href="{{ route('adminHome') }}"
                            class="flex-1 px-6 py-3.5 bg-slate-700 hover:bg-slate-600 text-slate-200 font-bold rounded-xl transition-all duration-300 text-center flex items-center justify-center gap-2">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        
                        <button type="submit"
                            class="flex-[2] px-6 py-3.5 bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection