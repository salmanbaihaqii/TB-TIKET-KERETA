<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Ticket KAI Style Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kai: {
                            blue: '#2d3e98',   /* Biru KAI */
                            orange: '#f26522', /* Oranye KAI */
                            light: '#f5f7fa',
                            dark: '#1e2b6e'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #f5f7fa; }
        .train-gradient { background: linear-gradient(135deg, #2d3e98 0%, #1e2b6e 100%); }
    </style>
</head>
<body class="text-slate-700 antialiased min-h-screen flex flex-col">
    
    <nav class="bg-kai-blue shadow-lg border-b-4 border-kai-orange">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center gap-3">
                    <div class="bg-white/10 p-2 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="text-2xl font-extrabold text-white tracking-wide italic">E-TIKET <span class="text-kai-orange">KA</span></span>
                </div>
                <div class="flex items-center gap-6">
                    <span class="text-sm text-blue-100 font-medium hidden sm:block">Halo, {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-full transition-all shadow-md border border-red-500">
                            KELUAR
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="relative bg-white pb-12">
        <div class="absolute w-full h-1/2 bg-gray-100 bottom-0 z-0"></div>
        
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-6 gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-kai-blue mb-1">Daftar Tiket Perjalanan</h1>
                    <p class="text-sm text-slate-500">Kelola jadwal dan pemesanan tiket kereta api.</p>
                </div>
                <a href="{{ route('tickets.add') }}" class="group inline-flex items-center px-6 py-3 bg-kai-orange hover:bg-orange-600 text-white text-sm font-bold rounded-full transition-all shadow-lg hover:shadow-orange-500/30 transform hover:-translate-y-0.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 group-hover:rotate-90 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    PESAN TIKET BARU
                </a>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-xl border border-slate-100">
                <form action="{{ route('tickets.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-center">
                    <div class="flex-1 w-full">
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1 ml-1">Cari Data</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-slate-400 group-focus-within:text-kai-blue transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Nama Penumpang / Nama Kereta..." 
                                   class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-kai-blue focus:border-kai-blue outline-none text-slate-700 font-medium transition-all">
                        </div>
                    </div>
                    <div class="w-full md:w-auto mt-5">
                        <button type="submit" class="w-full md:w-auto px-8 py-3 bg-kai-blue text-white font-bold rounded-xl hover:bg-blue-900 transition-all shadow-lg hover:shadow-blue-900/30">
                            CARI TIKET
                        </button>
                    </div>
                </form>
                @if(request('search'))
                    <div class="mt-3">
                        <a href="{{ route('tickets.index') }}" class="inline-flex items-center text-xs font-bold text-red-500 hover:text-red-700 bg-red-50 px-3 py-1 rounded-full">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            Reset Pencarian
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="flex-grow bg-gray-100">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            
            <div class="grid gap-5">
                @forelse($tickets as $ticket)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 hover:shadow-md transition-all overflow-hidden group">
                    <div class="flex flex-col md:flex-row">
                        <div class="p-6 flex-1">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="px-2 py-0.5 rounded bg-blue-50 text-kai-blue text-[10px] font-bold tracking-wider uppercase border border-blue-100">Eksekutif</span>
                                        <span class="text-xs text-slate-400 font-mono">#{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-800">{{ $ticket->nomor_kereta }}</h3>
                                    <div class="text-sm text-slate-500 font-medium">{{ $ticket->nama_penumpang }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold text-kai-orange">Rp {{ number_format($ticket->harga, 0, ',', '.') }}</div>
                                    <div class="text-xs text-slate-400">/ pax</div>
                                </div>
                            </div>

                            <div class="flex items-center gap-4 bg-slate-50 p-4 rounded-xl border border-slate-100 relative">
                                <div class="absolute top-1/2 left-4 right-4 h-0.5 border-t-2 border-dashed border-slate-300 -z-0 hidden md:block"></div>
                                
                                <div class="relative z-10 flex-1 text-center md:text-left bg-slate-50 pr-2">
                                    <div class="text-xs text-slate-400 uppercase font-bold">Berangkat</div>
                                    <div class="text-lg font-bold text-kai-blue">{{ $ticket->stasiun_asal }}</div>
                                    <div class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($ticket->tanggal_berangkat)->format('d M Y') }}</div>
                                </div>
                                
                                <div class="relative z-10 bg-white p-1.5 rounded-full border border-slate-200 text-slate-400 shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </div>

                                <div class="relative z-10 flex-1 text-center md:text-right bg-slate-50 pl-2">
                                    <div class="text-xs text-slate-400 uppercase font-bold">Tujuan</div>
                                    <div class="text-lg font-bold text-kai-blue">{{ $ticket->stasiun_tujuan }}</div>
                                    <div class="text-xs text-slate-500">Estimasi Tiba</div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-50 border-t md:border-t-0 md:border-l border-slate-200 p-4 flex md:flex-col justify-center gap-2 min-w-[140px]">
                            <a href="{{ route('tickets.show', $ticket->id) }}" class="flex-1 flex items-center justify-center px-4 py-2 text-xs font-bold text-kai-blue bg-white border border-blue-200 rounded-lg hover:bg-blue-50 transition-colors gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                  </svg>
                                DETAIL
                            </a>
                            <a href="{{ route('tickets.edit', $ticket->id) }}" class="flex-1 flex items-center justify-center px-4 py-2 text-xs font-bold text-amber-600 bg-white border border-amber-200 rounded-lg hover:bg-amber-50 transition-colors gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                  </svg>
                                UBAH
                            </a>
                            <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" class="flex-1 w-full" onsubmit="return confirm('Batalkan tiket ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full h-full flex items-center justify-center px-4 py-2 text-xs font-bold text-red-600 bg-white border border-red-200 rounded-lg hover:bg-red-50 hover:border-red-300 transition-colors gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                      </svg>
                                    BATAL
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-16 bg-white rounded-2xl border border-dashed border-slate-300">
                    <div class="bg-slate-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-700">Tidak ada tiket ditemukan</h3>
                    <p class="text-slate-500 text-sm mt-1">Silakan tambah pemesanan tiket baru.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <footer class="bg-white border-t border-slate-200 py-6">
        <div class="max-w-5xl mx-auto px-4 text-center text-xs text-slate-400">
            &copy; 2024 PT Kereta Api Indonesia (Persero) Style Project.
        </div>
    </footer>

    @if(session('success'))
    <div id="toast" class="fixed bottom-6 right-6 bg-slate-800 text-white px-6 py-4 rounded-xl shadow-2xl border-l-4 border-kai-orange flex items-center gap-4 animate-bounce">
        <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        <div>
            <div class="font-bold text-sm">Berhasil!</div>
            <div class="text-xs text-slate-300">{{ session('success') }}</div>
        </div>
    </div>
    <script>
        setTimeout(function(){
            document.getElementById('toast').style.display = 'none';
        }, 3000);
    </script>
    @endif

</body>
</html>