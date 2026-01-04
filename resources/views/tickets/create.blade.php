<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesan Tiket Baru - E-Ticket KAI</title>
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
                <div class="flex items-center">
                    <a href="{{ route('tickets.index') }}" class="text-blue-200 hover:text-white text-sm font-medium flex items-center gap-2 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-3xl mx-auto px-4 py-10 w-full">
        
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-kai-blue mb-2">Pemesanan Tiket Baru</h1>
            <p class="text-slate-500">Lengkapi formulir di bawah untuk menerbitkan tiket.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg flex items-start gap-3">
                <svg class="w-6 h-6 text-red-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <div class="text-red-700 text-sm">
                    <p class="font-bold mb-1">Perhatian:</p>
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-xl border-t-4 border-kai-blue overflow-hidden">
            <form action="{{ route('tickets.store') }}" method="POST" class="p-8">
                @csrf

                <div class="mb-8 border-b border-slate-100 pb-6">
                    <h2 class="text-sm font-bold text-kai-orange uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Identitas Penumpang
                    </h2>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Lengkap</label>
                        <input type="text" name="nama_penumpang" value="{{ old('nama_penumpang') }}"
                               placeholder="Masukan nama sesuai KTP..."
                               class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-kai-blue focus:border-kai-blue transition-all font-semibold text-slate-700 placeholder-slate-400" required>
                    </div>
                </div>

                @php
                    $kereta_list = ['Malabar', 'Argo Parahyangan'];
                    $stasiun_list = ['Gambir (GMR)', 'Pasar Senen (PSE)', 'Bandung (BD)', 'Semarang Tawang (SMT)', 'Yogyakarta (YK)', 'Surabaya Gubeng (SGU)', 'Malang (ML)'];
                @endphp

                <div class="mb-6">
                    <h2 class="text-sm font-bold text-kai-orange uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Rencana Perjalanan
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div class="md:col-span-1">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Pilih Kereta</label>
                            <div class="relative">
                                <select name="nomor_kereta" id="nomor_kereta" class="w-full appearance-none px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-kai-blue focus:border-kai-blue font-medium text-slate-700" required>
                                    <option value="" disabled selected>-- Pilih Armada --</option>
                                    @foreach($kereta_list as $kereta)
                                        <option value="{{ $kereta }}" {{ old('nomor_kereta') == $kereta ? 'selected' : '' }}>{{ $kereta }}</option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>

                        <div class="md:col-span-1">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Tanggal</label>
                            <input type="date" name="tanggal_berangkat" value="{{ old('tanggal_berangkat') }}"
                                   class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-kai-blue focus:border-kai-blue font-medium text-slate-700" required>
                        </div>

                        <div class="md:col-span-1">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2 flex justify-between">
                                <span>Pilih Jam Keberangkatan</span>
                            </label>
                            <div class="relative">
                                <select name="jam_berangkat" id="jam_berangkat" class="w-full appearance-none px-4 py-3 bg-blue-50 border border-blue-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-kai-blue focus:border-kai-blue font-bold text-kai-blue" required>
                                    <option value="" disabled selected>-- Pilih Rute Dulu --</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-kai-blue">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-blue-50/50 p-6 rounded-xl border border-blue-100 grid grid-cols-1 md:grid-cols-2 gap-8 relative">
                         <div class="hidden md:flex absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white p-2 rounded-full shadow-sm border border-slate-200 z-10 text-kai-blue">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-kai-blue uppercase mb-2">Stasiun Asal</label>
                            <select name="stasiun_asal" id="stasiun_asal" class="w-full px-3 py-2 bg-white border border-blue-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-kai-blue text-sm text-slate-700" required>
                                <option value="" disabled selected>Pilih Stasiun...</option>
                                @foreach($stasiun_list as $stasiun)
                                    <option value="{{ $stasiun }}" {{ old('stasiun_asal') == $stasiun ? 'selected' : '' }}>{{ $stasiun }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-kai-orange uppercase mb-2 text-right md:text-left">Stasiun Tujuan</label>
                            <select name="stasiun_tujuan" id="stasiun_tujuan" class="w-full px-3 py-2 bg-white border border-orange-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-kai-orange text-sm text-slate-700" required>
                                <option value="" disabled selected>Pilih Stasiun...</option>
                                @foreach($stasiun_list as $stasiun)
                                    <option value="{{ $stasiun }}" {{ old('stasiun_tujuan') == $stasiun ? 'selected' : '' }}>{{ $stasiun }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-900 text-white p-6 rounded-xl shadow-lg mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div>
                        <div class="text-xs text-slate-400 font-bold uppercase tracking-widest">Total Tagihan</div>
                        <div class="text-xs text-slate-500">Harga per penumpang</div>
                    </div>
                    <div class="text-right">
                        <span id="display_harga" class="text-3xl font-bold text-kai-orange tracking-tight">Rp 0</span>
                        <input type="hidden" name="harga" id="input_harga" value="{{ old('harga', 0) }}">
                    </div>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-kai-orange hover:bg-orange-600 text-white py-4 rounded-xl font-bold text-sm shadow-lg hover:shadow-orange-500/30 transition-all transform hover:-translate-y-0.5">
                        KONFIRMASI PEMESANAN
                    </button>
                    <a href="{{ route('tickets.index') }}" class="flex-none px-6 py-4 bg-white border border-slate-300 text-slate-600 hover:bg-slate-50 hover:text-slate-900 rounded-xl font-bold text-sm transition-colors">
                        BATAL
                    </a>
                </div>

            </form> 
        </div>
        
        <div class="mt-8 text-center text-xs text-slate-400">
            &copy; 2024 Sistem Pemesanan Tiket KA
        </div>
    </div>

    <script>
    // 1. Definisikan Element
    const selectKereta = document.getElementById('nomor_kereta');
    const selectAsal = document.getElementById('stasiun_asal');
    const selectTujuan = document.getElementById('stasiun_tujuan');
    const displayHarga = document.getElementById('display_harga');
    const inputHarga = document.getElementById('input_harga');
    const selectJam = document.getElementById('jam_berangkat'); // Ubah jadi Select Dropdown

    // 2. DATA UTAMA
    const urutanStasiun = [
        'Gambir (GMR)', 'Pasar Senen (PSE)', 'Bandung (BD)', 
        'Semarang Tawang (SMT)', 'Yogyakarta (YK)', 
        'Surabaya Gubeng (SGU)', 'Malang (ML)'
    ];

    // Jarak Menit dari Gambir (0)
    const travelMatrix = {
        'Gambir (GMR)': 0,
        'Pasar Senen (PSE)': 30,  
        'Bandung (BD)': 210,      
        'Semarang Tawang (SMT)': 390, 
        'Yogyakarta (YK)': 480,   
        'Surabaya Gubeng (SGU)': 720, 
        'Malang (ML)': 840        
    };

    // --- PERBAIKAN: JADWAL KERETA MULTI-JADWAL ---
    // Sekarang mendukung Array (Banyak jadwal)
    const jadwalDasar = {
        'Malabar': { 
            // Cuma 1 kali sehari
            timur: ['07:20'], 
            barat: ['16:00'] 
        },
        'Argo Parahyangan': { 
            // Ada 2 Jadwal (Pagi & Malam)
            timur: ['05:40', '20:20'], 
            barat: ['06:15', '15:30'] // Asumsi jadwal balik
        }
    };

    const masterHarga = {
        'Malang (ML)-Surabaya Gubeng (SGU)': 50000,
        'Malang (ML)-Yogyakarta (YK)': 260000,
        'Malang (ML)-Semarang Tawang (SMT)': 300000,
        'Malang (ML)-Bandung (BD)': 520000,
        'Malang (ML)-Pasar Senen (PSE)': 350000,
        'Malang (ML)-Gambir (GMR)': 650000,
        'Surabaya Gubeng (SGU)-Yogyakarta (YK)': 230000,
        'Surabaya Gubeng (SGU)-Semarang Tawang (SMT)': 210000,
        'Surabaya Gubeng (SGU)-Bandung (BD)': 450000,
        'Surabaya Gubeng (SGU)-Pasar Senen (PSE)': 320000,
        'Surabaya Gubeng (SGU)-Gambir (GMR)': 580000,
        'Yogyakarta (YK)-Semarang Tawang (SMT)': 120000,
        'Yogyakarta (YK)-Bandung (BD)': 240000,
        'Yogyakarta (YK)-Pasar Senen (PSE)': 290000,
        'Yogyakarta (YK)-Gambir (GMR)': 450000,
        'Semarang Tawang (SMT)-Bandung (BD)': 250000,
        'Semarang Tawang (SMT)-Pasar Senen (PSE)': 280000,
        'Semarang Tawang (SMT)-Gambir (GMR)': 350000,
        'Bandung (BD)-Pasar Senen (PSE)': 100000,
        'Bandung (BD)-Gambir (GMR)': 150000,
        'Pasar Senen (PSE)-Gambir (GMR)': 20000
    };

    function tambahMenit(waktuStr, menitTambah) {
        let [jam, menit] = waktuStr.split(':').map(Number);
        let date = new Date();
        date.setHours(jam);
        date.setMinutes(menit + menitTambah);
        return String(date.getHours()).padStart(2, '0') + ":" + String(date.getMinutes()).padStart(2, '0');
    }

    function updateForm() {
        const asal = selectAsal.value;
        const tujuan = selectTujuan.value;
        const kereta = selectKereta.value; 
        
        let hargaDasar = 0;
        let totalHarga = 0;

        // Reset Dropdown Jam
        selectJam.innerHTML = '<option value="" disabled selected>-- Hitung Jadwal --</option>';

        if (!asal || !tujuan || !kereta) {
            totalHarga = 0;
            selectJam.innerHTML = '<option value="" disabled selected>-- Lengkapi Data --</option>';
        } 
        else if (asal === tujuan) {
            totalHarga = 0;
            selectJam.innerHTML = '<option value="" disabled selected>-- Stasiun Sama --</option>';
        } 
        else {
            // 1. HARGA
            let ruteNormal = asal + "-" + tujuan;
            let ruteBalik = tujuan + "-" + asal;

            if (masterHarga[ruteNormal] !== undefined) hargaDasar = masterHarga[ruteNormal];
            else if (masterHarga[ruteBalik] !== undefined) hargaDasar = masterHarga[ruteBalik]; 
            else hargaDasar = 200000;

            if (kereta === 'Argo Parahyangan') totalHarga = hargaDasar + 100000;
            else totalHarga = hargaDasar;

            // 2. LOGIKA JADWAL MULTI-OPSI
            let indexAsal = urutanStasiun.indexOf(asal);
            let indexTujuan = urutanStasiun.indexOf(tujuan);
            let arah = (indexTujuan > indexAsal) ? 'timur' : 'barat';

            // Ambil Daftar Jam Dasar (Array)
            let jadwalList = jadwalDasar[kereta][arah];
            
            // Bersihkan Dropdown
            selectJam.innerHTML = '';

            // Looping setiap jadwal (Misal: 05:40 DAN 20:20)
            jadwalList.forEach((waktuStart) => {
                let jamTampil = "";
                
                if (arah === 'timur') {
                    // Start Awal + Jarak Stasiun Asal
                    let selisih = travelMatrix[asal];
                    jamTampil = tambahMenit(waktuStart, selisih);
                } else {
                    // Start Akhir + (JarakMax - Jarak Stasiun Asal)
                    let jarakMax = 840; 
                    let selisih = jarakMax - travelMatrix[asal];
                    jamTampil = tambahMenit(waktuStart, selisih);
                }

                // Masukkan ke Dropdown sebagai Option
                let option = document.createElement("option");
                option.value = jamTampil;
                option.text = `Keberangkatan: ${jamTampil} WIB`;
                selectJam.appendChild(option);
            });
        }

        displayHarga.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalHarga);
        inputHarga.value = totalHarga;
        
        displayHarga.classList.remove('animate-pulse');
        void displayHarga.offsetWidth; 
        displayHarga.classList.add('animate-pulse');
    }

    selectAsal.addEventListener('change', updateForm);
    selectTujuan.addEventListener('change', updateForm);
    selectKereta.addEventListener('change', updateForm);
</script>
</body>
</html>