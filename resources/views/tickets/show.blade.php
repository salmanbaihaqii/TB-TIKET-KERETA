<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Ticket: {{ $ticket->nama_penumpang }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kai: {
                            blue: '#2d3e98',
                            orange: '#f26522',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #e2e8f0; }
        @media print {
            body { background-color: white; }
            .no-print { display: none; }
            .ticket-shadow { box-shadow: none; border: 1px solid #ddd; }
        }
    </style>
</head>
<body class="antialiased min-h-screen py-10 px-4 font-sans text-slate-800">

    <div class="max-w-3xl mx-auto mb-6 flex justify-between items-center no-print">
        <a href="{{ route('tickets.index') }}" class="flex items-center text-slate-600 hover:text-kai-blue font-bold text-sm transition-colors">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar
        </a>
        <button onclick="window.print()" class="bg-kai-blue hover:bg-blue-900 text-white px-5 py-2 rounded-lg font-bold text-sm shadow-lg flex items-center gap-2 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak Tiket
        </button>
    </div>

    <div class="max-w-3xl mx-auto bg-white rounded-3xl overflow-hidden shadow-2xl ticket-shadow relative">
        
        <div class="bg-kai-blue p-6 flex justify-between items-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 10px 10px;"></div>
            
            <div class="relative z-10 flex items-center gap-3">
                <div class="bg-white/20 p-2 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-black text-white italic tracking-wide">E-BOARDING PASS</h1>
                    <p class="text-blue-200 text-xs tracking-wider uppercase">Dokumen Perjalanan Sah</p>
                </div>
            </div>
            <div class="relative z-10 text-right">
                <div class="bg-kai-orange text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider inline-block mb-1">
                    LUNAS
                </div>
                <div class="text-blue-200 text-xs font-mono">INV-{{ date('Ymd') }}-{{ $ticket->id }}</div>
            </div>
        </div>

        <div class="p-8">
            <div class="flex justify-between items-start mb-8 border-b border-dashed border-slate-200 pb-8">
                <div>
                    <div class="text-xs text-slate-400 font-bold uppercase tracking-widest mb-1">Kode Booking</div>
                    <div class="text-3xl font-mono font-bold text-kai-orange">KAI-{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</div>
                </div>
                <div class="bg-white p-1 border border-slate-200 rounded-lg">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=Ticket-{{ $ticket->id }}" alt="QR Code" class="w-20 h-20 opacity-80">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <div class="text-xs text-slate-400 font-bold uppercase mb-1">Nama Kereta</div>
                    <div class="text-xl font-bold text-slate-800">{{ $ticket->nomor_kereta }}</div>
                    <div class="text-xs text-kai-blue font-semibold mt-1 bg-blue-50 inline-block px-2 py-0.5 rounded">KELAS EKSEKUTIF</div>
                </div>
                <div>
                    <div class="text-xs text-slate-400 font-bold uppercase mb-1">Jadwal Berangkat</div>
                    <div class="text-xl font-bold text-slate-800">{{ \Carbon\Carbon::parse($ticket->tanggal_berangkat)->format('l, d F Y') }}</div>
                    <div class="text-sm text-slate-500">Pukul 08:00 WIB (Estimasi)</div>
                </div>
            </div>

            <div class="bg-slate-50 rounded-xl p-5 border border-slate-100 flex items-center justify-between mb-8 relative">
                <div class="text-center md:text-left">
                    <div class="text-xs text-slate-400 font-bold uppercase">Berangkat</div>
                    <div class="text-2xl font-bold text-kai-blue">{{ $ticket->stasiun_asal }}</div>
                </div>
                
                <div class="flex-1 px-4 flex justify-center">
                    <div class="w-full h-0.5 bg-slate-300 relative flex items-center justify-center">
                        <div class="bg-white p-1 rounded-full border border-slate-200 absolute">
                            <svg class="w-5 h-5 text-kai-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="text-center md:text-right">
                    <div class="text-xs text-slate-400 font-bold uppercase">Tujuan</div>
                    <div class="text-2xl font-bold text-kai-blue">{{ $ticket->stasiun_tujuan }}</div>
                </div>
            </div>

            <div class="flex justify-between items-end">
                <div>
                    <div class="text-xs text-slate-400 font-bold uppercase mb-1">Nama Penumpang</div>
                    <div class="text-lg font-bold text-slate-800 uppercase tracking-wide">{{ $ticket->nama_penumpang }}</div>
                    <div class="text-xs text-slate-400 mt-1">ID Penumpang: 327xxxxxxxxx</div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-slate-400 font-bold uppercase mb-1">Total Harga</div>
                    <div class="text-2xl font-bold text-kai-orange">Rp {{ number_format($ticket->harga, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <div class="bg-slate-100 px-8 py-4 border-t border-slate-200">
            <ul class="text-[10px] text-slate-500 list-disc pl-3 space-y-1">
                <li>Wajib menunjukkan kartu identitas asli (KTP/SIM/Paspor) saat boarding.</li>
                <li>Check-in dapat dilakukan mulai 7x24 jam sebelum jadwal keberangkatan.</li>
                <li>Boarding gate ditutup 5 menit sebelum keberangkatan.</li>
            </ul>
            <div class="mt-3 text-center text-[10px] text-slate-400 font-mono uppercase tracking-widest">
                PT KERETA API INDONESIA (PERSERO)
            </div>
        </div>
        
        <div class="absolute top-1/2 -left-3 w-6 h-6 bg-[#e2e8f0] rounded-full"></div>
        <div class="absolute top-1/2 -right-3 w-6 h-6 bg-[#e2e8f0] rounded-full"></div>

    </div>

</body>
</html>s