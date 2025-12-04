@extends('layouts.admin')

@section('content')
    <section class="min-h-screen p-6 bg-[#0f172a] text-slate-100 relative overflow-hidden">
        
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-indigo-600/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="max-w-5xl mx-auto relative z-10">
            
            <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
                <div>
                    <h2 class="text-3xl font-black text-white tracking-tight mb-1">
                        Category <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-500">Management</span>
                    </h2>
                    <p class="text-slate-400 text-sm">Organisir genre dan jenis game Anda di sini.</p>
                </div>
                
                <a href="{{ route('kategori.create') }}"
                   class="px-6 py-3 bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 text-white rounded-xl font-bold shadow-lg shadow-indigo-500/25 transition-all duration-300 transform hover:-translate-y-1 flex items-center gap-2">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Kategori</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-5 rounded-2xl flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-purple-500/20 flex items-center justify-center text-purple-400 text-xl">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase font-bold">Total Kategori</p>
                        <p class="text-2xl font-black text-white">{{ $kategoris->count() }}</p>
                    </div>
                </div>
                <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-5 rounded-2xl flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/20 flex items-center justify-center text-emerald-400 text-xl">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase font-bold">Status Sistem</p>
                        <p class="text-sm font-bold text-white">Semua Kategori Aktif</p>
                    </div>
                </div>
            </div>

            <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden shadow-2xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-900/50 border-b border-slate-700">
                                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider w-16 text-center">#</th>
                                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider">Nama Kategori</th>
                                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700">
                            @forelse($kategoris as $index => $kategori)
                                <tr class="hover:bg-slate-700/30 transition-colors duration-200 group">
                                    <td class="px-6 py-4 text-center text-slate-500 text-sm">
                                        {{ $index + 1 }}
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-slate-700 flex items-center justify-center text-slate-400 group-hover:text-cyan-400 group-hover:bg-cyan-400/10 transition-colors">
                                                <i class="fas fa-folder"></i>
                                            </div>
                                            <span class="text-sm font-bold text-white group-hover:text-cyan-400 transition-colors">
                                                {{ $kategori->nama }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('kategori.edit', $kategori->id) }}"
                                               class="w-8 h-8 rounded-lg bg-indigo-500/10 hover:bg-indigo-500 text-indigo-400 hover:text-white flex items-center justify-center transition-all duration-200"
                                               title="Edit">
                                                <i class="fas fa-pencil-alt text-xs"></i>
                                            </a>

                                            <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST" id="deleteForm{{ $kategori->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDelete({{ $kategori->id }})"
                                                    class="w-8 h-8 rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white flex items-center justify-center transition-all duration-200"
                                                    title="Hapus">
                                                    <i class="fas fa-trash-alt text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center text-slate-500">
                                            <div class="w-16 h-16 bg-slate-700/50 rounded-full flex items-center justify-center mb-4">
                                                <i class="fas fa-folder-open text-2xl"></i>
                                            </div>
                                            <p class="text-lg font-medium text-white">Belum ada kategori.</p>
                                            <p class="text-sm">Silakan tambahkan kategori baru.</p>
                                        </div>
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
            if (confirm('PERINGATAN: Menghapus kategori mungkin akan mempengaruhi produk terkait. Apakah Anda yakin?')) {
                document.getElementById('deleteForm' + id).submit();
            }
        }
    </script>
@endsection