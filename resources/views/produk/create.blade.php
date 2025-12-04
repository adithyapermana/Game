@extends('layouts.admin')

@section('content')
    <div class="min-h-screen flex items-center justify-center p-6 relative overflow-hidden">
        
        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-indigo-600/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="w-full max-w-5xl bg-slate-800/80 backdrop-blur-xl border border-slate-700 rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row relative z-10">

            <div class="hidden md:flex md:w-1/3 bg-slate-900/50 relative flex-col items-center justify-center p-10 border-r border-slate-700/50 text-center">
                
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5"></div>
                
                <div class="relative z-10 mb-6 group">
                    <div class="absolute inset-0 bg-gradient-to-t from-cyan-500 to-indigo-500 rounded-2xl blur-xl opacity-40 group-hover:opacity-60 transition-opacity duration-500"></div>
                    <div class="relative w-28 h-28 bg-slate-800 rounded-2xl border border-slate-600 flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform duration-300">
                        <i class="fas fa-gamepad text-5xl text-white"></i>
                    </div>
                </div>

                <h2 class="text-2xl font-black text-white tracking-tight mb-2 z-10">Add New Game</h2>
                <p class="text-sm text-slate-400 z-10 leading-relaxed px-2">
                    Tambahkan game baru ke katalog. Pastikan gambar menarik dan file game aman.
                </p>
            </div>

            <div class="w-full md:w-2/3 p-8 md:p-10">
                
                <div class="mb-6 md:hidden text-center">
                    <h2 class="text-2xl font-bold text-white">Tambah Game</h2>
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

                <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        
                        <div class="group">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kode Produk</label>
                            <div class="relative">
                                <span class="absolute left-3 top-3.5 text-slate-500"><i class="fas fa-barcode"></i></span>
                                <input type="text" name="kode_produk" value="{{ old('kode_produk') }}" placeholder="Ex: GM-001"
                                    class="w-full pl-10 pr-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all">
                            </div>
                        </div>

                        <div class="group">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Nama Game</label>
                            <div class="relative">
                                <span class="absolute left-3 top-3.5 text-slate-500"><i class="fas fa-heading"></i></span>
                                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Ex: Elden Ring"
                                    class="w-full pl-10 pr-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all">
                            </div>
                        </div>

                        <div class="group">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kategori</label>
                            <div class="relative">
                                <span class="absolute left-3 top-3.5 text-slate-500"><i class="fas fa-tags"></i></span>
                                <select name="kategori_id" class="w-full pl-10 pr-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all appearance-none cursor-pointer">
                                    <option value="">Pilih Kategori</option>
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                                    @endforeach
                                </select>
                                <span class="absolute right-4 top-4 text-slate-500 pointer-events-none"><i class="fas fa-chevron-down text-xs"></i></span>
                            </div>
                        </div>

                        <div class="group">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Platform</label>
                            <div class="relative">
                                <span class="absolute left-3 top-3.5 text-slate-500"><i class="fas fa-desktop"></i></span>
                                <select name="platform" class="w-full pl-10 pr-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all appearance-none cursor-pointer">
                                    <option value="">Pilih Platform</option>
                                    <option value="pc" {{ old('platform') == 'pc' ? 'selected' : '' }}>PC (Steam/Epic)</option>
                                    <option value="mobile" {{ old('platform') == 'mobile' ? 'selected' : '' }}>Mobile</option>
                                    <option value="console" {{ old('platform') == 'console' ? 'selected' : '' }}>Console (PS/Xbox)</option>
                                </select>
                                <span class="absolute right-4 top-4 text-slate-500 pointer-events-none"><i class="fas fa-chevron-down text-xs"></i></span>
                            </div>
                        </div>

                        <div class="group">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Harga (IDR)</label>
                            <div class="relative">
                                <span class="absolute left-3 top-3.5 text-slate-500">Rp</span>
                                <input type="number" name="harga" value="{{ old('harga') }}" placeholder="0"
                                    class="w-full pl-10 pr-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all">
                            </div>
                        </div>

                        <div class="group">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Stok Key</label>
                            <div class="relative">
                                <span class="absolute left-3 top-3.5 text-slate-500"><i class="fas fa-layer-group"></i></span>
                                <input type="number" name="stok" value="{{ old('stok') }}" placeholder="0"
                                    class="w-full pl-10 pr-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        
                        <div class="group">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Cover Image</label>
                            <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-slate-700 border-dashed rounded-xl cursor-pointer bg-slate-900/50 hover:bg-slate-800 hover:border-cyan-500 transition-all group-hover:text-cyan-400">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <i class="fas fa-cloud-upload-alt text-2xl text-slate-500 mb-2 group-hover:text-cyan-400 transition-colors"></i>
                                    <p class="text-xs text-slate-400">Click to upload Image</p>
                                </div>
                                <input type="file" name="gambar" class="hidden" accept="image/*" />
                            </label>
                        </div>

                        <div class="group">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Game File (.ZIP)</label>
                            <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-slate-700 border-dashed rounded-xl cursor-pointer bg-slate-900/50 hover:bg-slate-800 hover:border-indigo-500 transition-all group-hover:text-indigo-400">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <i class="fas fa-file-archive text-2xl text-slate-500 mb-2 group-hover:text-indigo-400 transition-colors"></i>
                                    <p class="text-xs text-slate-400">Click to upload ZIP</p>
                                </div>
                                <input type="file" name="zip_file" class="hidden" accept=".zip" />
                            </label>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row gap-4 pt-4 border-t border-slate-700">
                        <a href="{{ route('adminHome') }}"
                            class="flex-1 px-6 py-3.5 bg-slate-700 hover:bg-slate-600 text-slate-200 font-bold rounded-xl transition-all duration-300 text-center flex items-center justify-center gap-2">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        
                        <button type="submit"
                            class="flex-[2] px-6 py-3.5 bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2">
                            <i class="fas fa-save"></i> Simpan Game
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection