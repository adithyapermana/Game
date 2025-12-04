@extends('layouts.user')

@section('content')

<section class="min-h-screen bg-[#0f172a] text-white py-12 relative overflow-hidden">
    <div class="absolute top-0 right-1/4 w-96 h-96 bg-indigo-500/10 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-cyan-500/10 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-black text-white mb-2 tracking-tight">
                Riwayat <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-500">Transaksi</span>
            </h1>
            <p class="text-slate-400">Pantau status pesanan dan riwayat belanja Anda.</p>
        </div>

        <div class="flex justify-center gap-3 mb-10">
            <a href="{{ route('home') }}"
               class="px-5 py-2 rounded-full border border-slate-700 bg-slate-800/50 hover:bg-slate-700 text-slate-300 hover:text-white transition-all text-sm font-medium flex items-center gap-2">
                <i class="fas fa-home"></i> Beranda
            </a>
            <a href="{{ route('transaksi.cart') }}"
               class="px-5 py-2 rounded-full border border-slate-700 bg-slate-800/50 hover:bg-slate-700 text-slate-300 hover:text-white transition-all text-sm font-medium flex items-center gap-2">
                <i class="fas fa-shopping-cart"></i> Keranjang
            </a>
        </div>

        @if(session('success'))
            <div class="mb-8 p-4 bg-emerald-500/10 border border-emerald-500/50 rounded-xl flex items-center gap-3 text-emerald-400 shadow-lg shadow-emerald-900/20">
                <i class="fas fa-check-circle text-xl"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden shadow-2xl">
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900/50 border-b border-slate-700">
                            <th class="p-5 text-xs font-bold text-slate-400 uppercase tracking-wider">Kode Produk</th>
                            <th class="p-5 text-xs font-bold text-slate-400 uppercase tracking-wider">Nama Pembeli</th>
                            <th class="p-5 text-xs font-bold text-slate-400 uppercase tracking-wider">Harga</th>
                            <th class="p-5 text-xs font-bold text-slate-400 uppercase tracking-wider">Status</th>
                            <th class="p-5 text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                            <th class="p-5 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700">
                        @forelse($transaksis as $transaksi)
                            <tr class="hover:bg-slate-700/30 transition-colors duration-200 group">
                                
                                <td class="p-5">
                                    <span class="font-mono text-sm text-cyan-400 bg-cyan-900/20 px-2 py-1 rounded">
                                        {{ $transaksi->kode_produk }}
                                    </span>
                                </td>

                                <td class="p-5">
                                    <div class="text-sm font-semibold text-white">{{ $transaksi->nama_user }}</div>
                                </td>

                                <td class="p-5">
                                    <div class="text-sm font-bold text-amber-400">
                                        Rp {{ number_format($transaksi->harga, 0, ',', '.') }}
                                    </div>
                                </td>

                                <td class="p-5">
                                    @if($transaksi->status == 'Selesai')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Selesai
                                        </span>
                                    @elseif($transaksi->status == 'Pending')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span> Pending
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span> {{ $transaksi->status }}
                                        </span>
                                    @endif
                                </td>

                                <td class="p-5">
                                    <div class="text-sm text-slate-400">
                                        {{ $transaksi->created_at->format('d M Y') }}
                                        <span class="text-slate-600 text-xs block">{{ $transaksi->created_at->format('H:i') }} WIB</span>
                                    </div>
                                </td>

                                <td class="p-5 text-center">
                                    @if($transaksi->status == 'Pending')
                                        <form id="cancelForm{{ $transaksi->id }}"
                                              action="{{ route('transaksi.clear', $transaksi->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" 
                                                class="inline-flex items-center px-3 py-1.5 border border-rose-500/50 text-rose-400 hover:bg-rose-500 hover:text-white rounded-lg text-xs font-medium transition-all duration-300"
                                                onclick="if(confirm('Apakah Anda yakin ingin membatalkan transaksi ini?')) { document.getElementById('cancelForm{{ $transaksi->id }}').submit(); }">
                                                <i class="fas fa-times mr-1.5"></i> Batal
                                            </button>
                                        </form>
                                    @elseif($transaksi->status == 'Selesai')
                                        <a href="{{ route('transaksi.cetak', $transaksi->id) }}" target="_blank"
                                           class="inline-flex items-center px-4 py-1.5 bg-gradient-to-r from-cyan-600 to-indigo-600 hover:from-cyan-500 hover:to-indigo-500 text-white rounded-lg text-xs font-bold shadow-lg shadow-indigo-500/20 transition-all duration-300 hover:-translate-y-0.5">
                                            <i class="fas fa-print mr-1.5"></i> Cetak
                                        </a>
                                    @else
                                        <span class="text-slate-600 text-xs">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-500">
                                        <div class="w-16 h-16 bg-slate-700/50 rounded-full flex items-center justify-center mb-4">
                                            <i class="fas fa-file-invoice text-2xl"></i>
                                        </div>
                                        <p class="text-lg font-medium text-white">Belum ada riwayat transaksi.</p>
                                        <p class="text-sm mb-6">Mulai belanja game favoritmu sekarang!</p>
                                        <a href="{{ route('home') }}" class="text-cyan-400 hover:text-cyan-300 text-sm font-bold hover:underline">
                                            Ke Halaman Utama &rarr;
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-slate-900/50 p-4 border-t border-slate-700 text-xs text-slate-500 flex justify-between items-center">
                <span>Total Transaksi: {{ $transaksis->count() }}</span>
                <span><i class="fas fa-info-circle mr-1"></i> Data diurutkan dari yang terbaru</span>
            </div>
        </div>

    </div>
</section>

@endsection