<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Selamat Datang - E-Ticket KAI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kai: {
                            blue: '#2d3e98',
                            orange: '#f26522',
                            light: '#f5f7fa',
                            dark: '#1e2b6e'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .hero-pattern {
            background-color: #2d3e98;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="antialiased font-sans text-slate-700 bg-white">

    <nav class="absolute w-full z-20 top-0 left-0 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-2">
                    <div class="bg-kai-orange p-1.5 rounded-lg rotate-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="text-2xl font-extrabold text-white tracking-wide italic">E-TIKET <span class="text-kai-orange">KA</span></span>
                </div>

                <div class="flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-white hover:text-kai-orange transition-colors">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-bold text-white hover:text-kai-orange transition-colors">Masuk</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-5 py-2.5 bg-kai-orange text-white text-sm font-bold rounded-full hover:bg-orange-600 transition-all shadow-lg hover:shadow-orange-500/50">
                                    Daftar Akun
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div class="relative hero-pattern min-h-screen flex items-center overflow-hidden">
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-96 h-96 bg-kai-orange rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full pt-20">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="text-center md:text-left">
                    <div class="inline-block px-4 py-1.5 rounded-full bg-white/10 border border-white/20 text-blue-100 text-xs font-bold tracking-widest uppercase mb-6">
                        Solusi Perjalanan Terbaik
                    </div>
                    <h1 class="text-4xl md:text-6xl font-black text-white leading-tight mb-6">
                        Jelajahi Indonesia <br>
                        Bersama <span class="text-kai-orange">Kami.</span>
                    </h1>
                    <p class="text-lg text-blue-100 mb-8 leading-relaxed max-w-lg mx-auto md:mx-0">
                        Pesan tiket kereta api antar kota dengan mudah, cepat, dan aman. Nikmati perjalanan nyaman tanpa antri di loket stasiun.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-8 py-4 bg-kai-orange hover:bg-orange-600 text-white font-bold rounded-xl transition-all shadow-lg shadow-orange-500/30 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                                Pesan Tiket Sekarang
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-8 py-4 bg-white text-kai-blue hover:bg-gray-100 font-bold rounded-xl transition-all shadow-lg flex items-center justify-center gap-2">
                                Mulai Perjalanan
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="hidden md:block relative">
                    <div class="absolute inset-0 bg-gradient-to-tr from-kai-orange to-pink-500 rounded-full blur-3xl opacity-20"></div>
                    <div class="relative bg-white p-6 rounded-3xl shadow-2xl transform rotate-6 hover:rotate-3 transition-transform duration-500">
                        <div class="flex justify-between items-center mb-6 border-b border-dashed border-slate-200 pb-4">
                            <span class="text-kai-blue font-extrabold italic text-xl">E-TIKET KA</span>
                            <span class="bg-blue-50 text-kai-blue px-3 py-1 rounded-full text-xs font-bold">EKSEKUTIF</span>
                        </div>
                        <div class="space-y-4">
                            <div class="flex justify-between">
                                <div>
                                    <div class="text-xs text-slate-400 uppercase">Asal</div>
                                    <div class="text-2xl font-bold text-slate-800">GMR</div>
                                    <div class="text-xs text-slate-500">Gambir</div>
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-8 h-8 text-kai-orange animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                </div>
                                <div class="text-right">
                                    <div class="text-xs text-slate-400 uppercase">Tujuan</div>
                                    <div class="text-2xl font-bold text-slate-800">BD</div>
                                    <div class="text-xs text-slate-500">Bandung</div>
                                </div>
                            </div>
                            <div class="bg-slate-50 p-4 rounded-xl flex justify-between items-center">
                                <div class="text-sm font-medium text-slate-600">Jadwal</div>
                                <div class="text-sm font-bold text-kai-blue">04 Jan 2026</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-kai-blue">Kenapa Memilih Kami?</h2>
                <div class="w-20 h-1 bg-kai-orange mx-auto mt-4 rounded-full"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center mb-6 group-hover:bg-kai-blue transition-colors">
                        <svg class="w-8 h-8 text-kai-blue group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Pemesanan Cepat</h3>
                    <p class="text-slate-500 leading-relaxed">Sistem booking yang real-time dan cepat tanpa perlu antri panjang di stasiun.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-orange-50 rounded-xl flex items-center justify-center mb-6 group-hover:bg-kai-orange transition-colors">
                        <svg class="w-8 h-8 text-kai-orange group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Pembayaran Aman</h3>
                    <p class="text-slate-500 leading-relaxed">Transaksi terjamin aman dengan berbagai metode pembayaran digital.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center mb-6 group-hover:bg-kai-blue transition-colors">
                        <svg class="w-8 h-8 text-kai-blue group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Harga Transparan</h3>
                    <p class="text-slate-500 leading-relaxed">Tidak ada biaya tersembunyi. Harga yang Anda lihat adalah harga yang Anda bayar.</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white py-8 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-slate-500 text-sm">&copy; 2024 E-TIKET KA. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>