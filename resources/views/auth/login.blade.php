<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - E-Ticket KAI</title>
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
        .train-pattern {
            background-color: #2d3e98;
            background-image: radial-gradient(#ffffff 1px, transparent 1px);
            background-size: 20px 20px;
            opacity: 1;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex items-center justify-center py-10 px-4 sm:px-6 lg:px-8">

    <div class="max-w-4xl w-full bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row">
        
        <div class="w-full md:w-1/2 bg-kai-blue p-8 md:p-12 flex flex-col justify-between relative overflow-hidden text-white">
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px;"></div>
            <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-kai-orange rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>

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

            <div class="relative z-10 mt-12 md:mt-0">
                <h2 class="text-3xl font-bold mb-4">Selamat Datang Kembali!</h2>
                <p class="text-blue-100 leading-relaxed text-sm">
                    Silakan masuk untuk mengelola pemesanan tiket, cek jadwal kereta, dan atur perjalanan Anda dengan mudah.
                </p>
            </div>
            
            <div class="relative z-10 mt-8 hidden md:block">
                <div class="flex items-center gap-2 text-xs text-blue-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Sistem Terenkripsi & Aman</span>
                </div>
            </div>
        </div>

        <div class="w-full md:w-1/2 p-8 md:p-12 bg-white">
            <div class="text-center md:text-left mb-8">
                <h3 class="text-2xl font-bold text-slate-800">Masuk Akun</h3>
                <p class="text-sm text-slate-500 mt-1">Masukkan email dan password Anda.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700 font-medium">Kombinasi akun tidak sesuai.</p>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-500 uppercase mb-2 ml-1">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                               class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-kai-blue focus:border-kai-blue transition-all font-medium text-slate-700 placeholder-slate-400" 
                               placeholder="nama@email.com">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-500 uppercase mb-2 ml-1">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-kai-blue focus:border-kai-blue transition-all font-medium text-slate-700 placeholder-slate-400"
                               placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-kai-blue shadow-sm focus:border-kai-blue focus:ring focus:ring-kai-blue focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-slate-600">Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm font-bold text-kai-orange hover:text-orange-600 hover:underline" href="{{ route('password.request') }}">
                            Lupa Password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="w-full py-3.5 bg-kai-orange hover:bg-orange-600 text-white font-bold rounded-xl shadow-lg hover:shadow-orange-500/30 transition-all transform hover:-translate-y-0.5 flex justify-center items-center gap-2">
                    MASUK SEKARANG
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-sm text-slate-500">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="font-bold text-kai-blue hover:underline">Daftar disini</a>
                </p>
            </div>
        </div>

    </div>
    
    <div class="fixed bottom-4 text-xs text-slate-400">
        &copy; 2024 E-TIKET KA System
    </div>

</body>
</html>