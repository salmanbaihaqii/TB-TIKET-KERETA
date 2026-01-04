<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun - E-Ticket KAI</title>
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
<body class="antialiased min-h-screen flex items-center justify-center py-10 px-4 sm:px-6 lg:px-8">

    <div class="max-w-4xl w-full bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row">
        
        <div class="w-full md:w-5/12 bg-kai-blue p-8 md:p-12 flex flex-col justify-between relative overflow-hidden text-white">
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px;"></div>
            <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
            
            <div class="relative z-10">
                <div class="flex items-center gap-2 mb-2">
                    <div class="bg-white/20 p-2 rounded-lg backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="text-xl font-extrabold tracking-wide italic">E-TIKET <span class="text-kai-orange">KA</span></span>
                </div>
            </div>

            <div class="relative z-10 mt-10 md:mt-0">
                <h2 class="text-3xl font-bold mb-4">Buat Akun Baru</h2>
                <p class="text-blue-100 text-sm leading-relaxed">
                    Bergabunglah bersama kami untuk menikmati kemudahan pemesanan tiket kereta api ke seluruh Indonesia.
                </p>
            </div>
            
            <div class="relative z-10 mt-8 hidden md:block text-xs text-blue-200">
                &copy; 2024 PT Kereta Api Indonesia (Persero) Style
            </div>
        </div>

        <div class="w-full md:w-7/12 p-8 md:p-12 bg-white">
            <div class="mb-6">
                <h3 class="text-2xl font-bold text-slate-800">Registrasi</h3>
                <p class="text-sm text-slate-500">Isi data diri Anda untuk mendaftar.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-kai-blue font-medium text-slate-700" 
                           placeholder="Nama Anda">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-kai-blue font-medium text-slate-700" 
                           placeholder="nama@email.com">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Password</label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-kai-blue text-slate-700"
                               placeholder="******">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-kai-blue text-slate-700"
                               placeholder="******">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 bg-kai-orange hover:bg-orange-600 text-white font-bold rounded-xl shadow-lg hover:shadow-orange-500/30 transition-all transform hover:-translate-y-0.5">
                        DAFTAR SEKARANG
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-slate-500">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="font-bold text-kai-blue hover:underline">Masuk disini</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>