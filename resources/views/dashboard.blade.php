<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - E-Ticket KAI</title>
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
        body { background-color: #f5f7fa; }
    </style>
</head>
<body class="text-slate-700 antialiased min-h-screen flex flex-col">
    
    <nav class="bg-kai-blue shadow-lg border-b-4 border-kai-orange">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center gap-3">
                    <div class="bg-white/10 p-2 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="text-2xl font-extrabold text-white tracking-wide italic">E-TIKET <span class="text-kai-orange">KA</span></span>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-white text-sm font-medium hidden sm:block">Halo, {{ Auth::user()->name }}</span>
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

    <div class="bg-white relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-kai-blue to-blue-800 opacity-90"></div>
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>
        
        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="text-white text-center md:text-left">
                <h1 class="text-3xl md:text-4xl font-extrabold mb-2 tracking-tight">Selamat Datang di Dashboard</h1>
                <p class="text-blue-100 text-lg mb-6 max-w-xl">Sistem pengelolaan tiket Kereta Api Indonesia. Kelola perjalanan, pantau reservasi, dan atur jadwal dengan mudah.</p>
                <div class="inline-flex gap-1 bg-white/10 px-4 py-2 rounded-lg backdrop-blur-sm border border-white/20">
                    <span class="w-3 h-3 rounded-full bg-green-400 mt-1.5"></span>
                    <span class="text-sm font-medium">Status Sistem: Online</span>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="bg-white/10 p-6 rounded-full border-4 border-white/20 shadow-2xl">
                    <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10 pb-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <a href="{{ route('tickets.index') }}" class="bg-white p-6 rounded-2xl shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all border-b-4 border-transparent hover:border-kai-blue group">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-blue-50 p-3 rounded-xl group-hover:bg-kai-blue transition-colors">
                        <svg class="w-8 h-8 text-kai-blue group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <svg class="w-6 h-6 text-slate-300 group-hover:text-kai-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-1">Kelola Tiket</h3>
                <p class="text-sm text-slate-500">Lihat semua daftar tiket yang sudah dipesan, ubah jadwal, atau batalkan pesanan.</p>
            </a>

            <a href="{{ route('tickets.add') }}" class="bg-white p-6 rounded-2xl shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all border-b-4 border-transparent hover:border-kai-orange group">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-orange-50 p-3 rounded-xl group-hover:bg-kai-orange transition-colors">
                        <svg class="w-8 h-8 text-kai-orange group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <svg class="w-6 h-6 text-slate-300 group-hover:text-kai-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-1">Pesan Tiket Baru</h3>
                <p class="text-sm text-slate-500">Buat reservasi tiket perjalanan baru untuk penumpang. Proses cepat dan mudah.</p>
            </a>

            <div class="bg-white p-6 rounded-2xl shadow-xl border-b-4 border-slate-200 opacity-75 cursor-not-allowed">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-slate-100 p-3 rounded-xl">
                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                </div>
                <h3 class="text-lg font-bold text-slate-600 mb-1">Pengaturan Akun</h3>
                <p class="text-sm text-slate-400">Kelola profil admin dan pengaturan sistem (Segera Hadir).</p>
            </div>

        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <h2 class="text-lg font-bold text-kai-blue mb-4">Informasi Penting</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-blue-50 border-l-4 border-kai-blue p-4 rounded-r-lg">
                <p class="font-bold text-kai-blue text-sm">Jadwal Operasional</p>
                <p class="text-xs text-slate-600 mt-1">Sistem pemesanan dapat diakses 24 jam. Perubahan jadwal maksimal dilakukan H-1 keberangkatan.</p>
            </div>
            <div class="bg-orange-50 border-l-4 border-kai-orange p-4 rounded-r-lg">
                <p class="font-bold text-kai-orange text-sm">Bantuan Admin</p>
                <p class="text-xs text-slate-600 mt-1">Jika mengalami kendala teknis pada dashboard, silakan hubungi tim IT Support.</p>
            </div>
        </div>
    </div>

    <footer class="mt-auto bg-white border-t border-slate-200 py-6">
        <div class="text-center">
            <p class="text-xs text-slate-400 font-medium">&copy; 2024 Dashboard Sistem Tiket Kereta Api</p>
        </div>
    </footer>

</body>
</html>