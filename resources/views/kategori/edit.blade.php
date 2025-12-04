@extends('layouts.admin')

@section('content')
    <div class="min-h-screen flex items-center justify-center p-6 relative overflow-hidden">
        
        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-indigo-600/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="w-full max-w-4xl bg-slate-800/80 backdrop-blur-xl border border-slate-700 rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row relative z-10">

            <div class="hidden md:flex md:w-5/12 bg-slate-900/50 relative flex-col items-center justify-center p-10 border-r border-slate-700/50 text-center">
                
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5"></div>
                
                <div class="relative z-10 mb-6 group">
                    <div class="absolute inset-0 bg-gradient-to-tr from-orange-500 to-rose-500 rounded-2xl blur-xl opacity-40 group-hover:opacity-60 transition-opacity duration-500"></div>
                    <div class="relative w-24 h-24 bg-slate-800 rounded-2xl border border-slate-600 flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform duration-300">
                        <i class="fas fa-edit text-4xl text-orange-400"></i>
                    </div>
                </div>

                <h2 class="text-2xl font-black text-white tracking-tight mb-2 z-10">Edit Category</h2>
                <p class="text-sm text-slate-400 z-10 leading-relaxed px-4">
                    Perbarui informasi kategori game. Pastikan nama kategori tetap relevan dengan produk di dalamnya.
                </p>
                
                <div class="mt-8 z-10">
                    <span class="text-xs font-mono text-slate-500 uppercase">Current ID: {{ $kategori->id }}</span>
                </div>
            </div>

            <div class="w-full md:w-7/12 p-8 md:p-12">
                
                <div class="mb-8 md:hidden text-center">
                    <h2 class="text-2xl font-bold text-white">Edit Kategori</h2>
                    <p class="text-slate-400 text-sm">Perbarui data kategori.</p>
                </div>

                @if($errors->any())
                    <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/50 rounded-xl flex items-start gap-3 text-rose-400 animate-fade-in-down">
                        <i class="fas fa-exclamation-circle mt-1"></i>
                        <div class="text-sm">
                            <ul class="list-disc ml-2 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-8 group">
                        <label for="nama" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 group-focus-within:text-cyan-400 transition-colors">
                            Nama Kategori
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-tag text-slate-500 group-focus-within:text-cyan-400 transition-colors"></i>
                            </div>
                            <input type="text" name="nama" id="nama"
                                class="w-full pl-11 pr-4 py-3.5 bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all duration-300"
                                value="{{ old('nama', $kategori->nama) }}" 
                                placeholder="Contoh: RPG, FPS" required autofocus>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Ubah nama kategori sesuai kebutuhan.</p>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row gap-4 pt-4">
                        <a href="{{ route('kategori.index') }}"
                            class="flex-1 px-6 py-3.5 bg-slate-700 hover:bg-slate-600 text-slate-200 font-bold rounded-xl transition-all duration-300 text-center flex items-center justify-center gap-2">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        
                        <button type="submit"
                            class="flex-[2] px-6 py-3.5 bg-gradient-to-r from-orange-500 to-rose-600 hover:from-orange-400 hover:to-rose-500 text-white font-bold rounded-xl shadow-lg shadow-rose-500/25 hover:shadow-rose-500/40 transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2">
                            <i class="fas fa-sync-alt"></i> Update Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection