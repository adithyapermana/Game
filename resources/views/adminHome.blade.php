@extends('layouts.admin')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <section class="min-h-screen p-6 bg-[#0f172a] text-slate-100 relative overflow-hidden">
        
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-indigo-600/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
                <div>
                    <h2 class="text-3xl font-black text-white tracking-tight mb-1">
                        Game <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-500">Management</span>
                    </h2>
                    <p class="text-slate-400 text-sm">Kelola inventaris dan katalog produk game Anda.</p>
                </div>
                <a href="{{ route('produk.create') }}" class="px-6 py-3 bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 text-white rounded-xl font-bold shadow-lg shadow-indigo-500/25 transition-all duration-300 transform hover:-translate-y-1 flex items-center gap-2">
                    <i class="fas fa-plus"></i> <span>Tambah Game</span>
                </a>
            </div>

            <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden shadow-2xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-900/50 border-b border-slate-700">
                                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider">Game Info</th>
                                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider">Harga</th>
                                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider">Stok</th>
                                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider">Platform</th>
                                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700">
                            @forelse($produks as $produk)
                                <tr class="hover:bg-slate-700/30 transition-colors duration-200 group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-16 h-20 rounded-lg overflow-hidden flex-shrink-0 border border-slate-600 bg-slate-700">
                                                @if($produk->gambar)
                                                    <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center"><i class="fas fa-image text-slate-500"></i></div>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-white group-hover:text-cyan-400 transition-colors">{{ $produk->nama }}</div>
                                                <span class="text-xs font-mono text-slate-500 bg-slate-900 px-1.5 py-0.5 rounded border border-slate-700 mt-1 inline-block">{{ $produk->kode_produk }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4"><span class="text-sm font-bold text-amber-400">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span></td>
                                    <td class="px-6 py-4"><span class="px-3 py-1 bg-slate-700 text-slate-300 rounded-full text-xs font-medium border border-slate-600">{{ $produk->kategori->nama ?? 'Uncategorized' }}</span></td>
                                    <td class="px-6 py-4">
                                        @if($produk->stok > 0)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> {{ $produk->stok }}</span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20"><span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span> Habis</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2 text-sm text-slate-300">
                                            <i class="fas fa-desktop"></i> {{ $produk->platform }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('produk.edit', ['id' => $produk->id]) }}" class="w-8 h-8 rounded-lg bg-indigo-500/10 hover:bg-indigo-500 text-indigo-400 hover:text-white flex items-center justify-center transition-all duration-200" title="Edit">
                                                <i class="fas fa-pencil-alt text-xs"></i>
                                            </a>

                                            <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" id="deleteForm{{ $produk->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDelete('{{ $produk->id }}', '{{ $produk->nama }}')" class="w-8 h-8 rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white flex items-center justify-center transition-all duration-200" title="Hapus">
                                                    <i class="fas fa-trash-alt text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                        <i class="fas fa-box-open text-2xl mb-2"></i>
                                        <p>Tidak ada data produk.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmDelete(id, productName) {
            Swal.fire({
                title: 'Hapus Game?',
                text: "Anda akan menghapus \"" + productName + "\". Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                
                // Styling Dark Mode Custom
                background: '#1e293b', // Slate 800
                color: '#f8fafc',      // Slate 50
                iconColor: '#f43f5e',  // Rose 500
                
                showCancelButton: true,
                confirmButtonColor: '#e11d48', // Rose 600
                cancelButtonColor: '#475569',  // Slate 600
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                
                // Animasi
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                },
                
                // Custom Rounded Corners
                customClass: {
                    popup: 'rounded-2xl border border-slate-700 shadow-2xl',
                    confirmButton: 'rounded-xl px-6 py-2.5 font-bold shadow-lg',
                    cancelButton: 'rounded-xl px-6 py-2.5 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit form jika dikonfirmasi
                    document.getElementById('deleteForm' + id).submit();
                }
            })
        }

        // Optional: Flash Message Success dengan SweetAlert Toast
        @if(session('success'))
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#1e293b',
                color: '#fff',
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })

            Toast.fire({
                icon: 'success',
                title: '{{ session('success') }}',
                iconColor: '#34d399' // Emerald 400
            })
        @endif
    </script>
@endsection