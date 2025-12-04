@extends('layouts.admin')

@section('content')
    <section class="min-h-screen p-6 bg-[#0f172a] text-slate-100 relative overflow-hidden">
        
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-indigo-600/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            
            <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
                <div>
                    <h2 class="text-3xl font-black text-white tracking-tight mb-1">
                        Transaction <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-500">Manager</span>
                    </h2>
                    <p class="text-slate-400 text-sm">Pantau dan kelola semua transaksi pembelian game.</p>
                </div>
                
                <a href="{{ route('adminHome') }}"
                   class="px-6 py-3 bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 rounded-xl font-bold transition-all duration-300 flex items-center gap-2 shadow-lg">
                    <i class="fas fa-chart-line"></i>
                    <span>Kembali ke Dashboard</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-5 rounded-2xl flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-500/20 flex items-center justify-center text-amber-400 text-xl">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase font-bold">Menunggu Konfirmasi</p>
                        <p class="text-2xl font-black text-white">
                            {{ $transaksis->where('status', 'Pending')->count() }}
                        </p>
                    </div>
                </div>

                <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-5 rounded-2xl flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/20 flex items-center justify-center text-emerald-400 text-xl">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase font-bold">Transaksi Sukses</p>
                        <p class="text-2xl font-black text-white">
                            {{ $transaksis->where('status', 'Selesai')->count() }}
                        </p>
                    </div>
                </div>

                <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-5 rounded-2xl flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-cyan-500/20 flex items-center justify-center text-cyan-400 text-xl">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase font-bold">Total Pendapatan</p>
                        <p class="text-2xl font-black text-white">
                            Rp {{ number_format($transaksis->where('status', 'Selesai')->sum('harga'), 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden shadow-2xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-900/50 border-b border-slate-700">
                                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider">Ticket Code</th>
                                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider">Buyer</th>
                                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider">Harga</th>
                                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-5 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700">
                            @forelse($transaksis as $transaksi)
                                <tr class="hover:bg-slate-700/30 transition-colors duration-200 group">
                                    
                                    <td class="px-6 py-4">
                                        <span class="text-sm font-mono text-cyan-400 bg-cyan-900/20 px-2 py-1 rounded border border-cyan-900/30">
                                            {{ $transaksi->kode_produk }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-slate-400">
                                                <i class="fas fa-user text-xs"></i>
                                            </div>
                                            <span class="text-sm font-bold text-white">
                                                {{ $transaksi->nama_user }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="text-sm font-bold text-amber-400">
                                            Rp {{ number_format($transaksi->harga, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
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

                                    <td class="px-6 py-4">
                                        <div class="text-sm text-slate-300">
                                            {{ $transaksi->created_at->format('d M Y') }}
                                        </div>
                                        <div class="text-xs text-slate-500">
                                            {{ $transaksi->created_at->format('H:i') }} WIB
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            
                                            <form action="{{ route('transaksi.konfirmasi', $transaksi->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" 
                                                    class="w-8 h-8 rounded-lg bg-emerald-500/10 hover:bg-emerald-500 text-emerald-400 hover:text-white flex items-center justify-center transition-all duration-200"
                                                    title="Konfirmasi Pesanan">
                                                    <i class="fas fa-check text-xs"></i>
                                                </button>
                                            </form>

                                            <form action="{{ route('transaksi.batal', $transaksi->id) }}" method="POST">
                                                @csrf
                                                <button type="button" onclick="confirmCancel(this)"
                                                    class="w-8 h-8 rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white flex items-center justify-center transition-all duration-200"
                                                    title="Batalkan Pesanan">
                                                    <i class="fas fa-times text-xs"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center text-slate-500">
                                            <div class="w-16 h-16 bg-slate-700/50 rounded-full flex items-center justify-center mb-4">
                                                <i class="fas fa-receipt text-2xl"></i>
                                            </div>
                                            <p class="text-lg font-medium text-white">Belum ada transaksi.</p>
                                            <p class="text-sm">Semua pesanan akan muncul di sini.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="bg-slate-900/50 p-4 border-t border-slate-700 flex justify-between items-center text-xs text-slate-500">
                    <span>Menampilkan {{ $transaksis->count() }} transaksi terbaru</span>
                </div>
            </div>

        </div>
    </section>

    @push('scripts')
        <script>
            function confirmCancel(button) {
                if (confirm('PERINGATAN: Apakah Anda yakin ingin membatalkan transaksi ini? Tindakan ini tidak dapat dibatalkan.')) {
                    button.closest('form').submit();
                }
            }
        </script>
    @endpush

@endsection