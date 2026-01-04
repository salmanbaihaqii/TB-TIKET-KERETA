<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Middleware: Pastikan hanya user yang login yang bisa akses
     */


    /**
     * READ: Menampilkan data milik user yang sedang login
     */
    public function index(Request $request) {
        $search = $request->query('search');
        
        // Filter tiket berdasarkan user_id yang sedang login
        $tickets = Ticket::where('user_id', Auth::id())
            ->when($search, function($query) use ($search) {
                return $query->where(function($q) use ($search) {
                    $q->where('nama_penumpang', 'like', "%{$search}%")
                      ->orWhere('nomor_kereta', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->get(); 

        return view('tickets.index', compact('tickets'));
    }

    public function create() {
        return view('tickets.create');
    }

    private function getDaftarHarga() {
        return [
            'Gambir (GMR)' => 150000,
            'Pasar Senen (PSE)' => 120000,
            'Bandung (BD)' => 140000,
            'Semarang Tawang (SMT)' => 300000,
            'Yogyakarta (YK)' => 350000,
            'Surabaya Gubeng (SGU)' => 500000,
            'Malang (ML)' => 550000,
        ];
    }

    /**
     * CREATE: Menyimpan tiket dengan user_id otomatis
     */
    public function store(Request $request) {
        $validated = $request->validate([
            'nama_penumpang' => 'required|min:3',
            'nomor_kereta'   => 'required',
            'stasiun_asal'   => 'required',
            'stasiun_tujuan' => 'required',
            'tanggal_berangkat' => 'required|date',
        ]);

        $daftarHarga = $this->getDaftarHarga();
        $validated['harga'] = $daftarHarga[$request->stasiun_tujuan] ?? 0;
        
        // Masukkan ID user yang sedang login ke dalam data tiket
        $validated['user_id'] = Auth::id();

        Ticket::create($validated); 

        return redirect()->route('tickets.index')->with('success', 'Tiket berhasil dipesan!');
    }

    /**
     * EDIT: Hanya bisa edit tiket milik sendiri
     */
    public function edit($id) {
        // Menggunakan where user_id untuk keamanan agar tidak bisa edit tiket orang lain via URL
        $ticket = Ticket::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('tickets.edit', compact('ticket'));
    }

    /**
     * UPDATE: Memperbarui tiket milik sendiri
     */
    public function update(Request $request, $id) {
        $ticket = Ticket::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        $validated = $request->validate([
            'nama_penumpang' => 'required|min:3',
            'nomor_kereta'   => 'required',
            'stasiun_asal'   => 'required',
            'stasiun_tujuan' => 'required',
            'tanggal_berangkat' => 'required|date',
        ]);

        $daftarHarga = $this->getDaftarHarga();
        $validated['harga'] = $daftarHarga[$request->stasiun_tujuan] ?? 0;

        $ticket->update($validated);
        
        return redirect()->route('tickets.index')->with('success', 'Data tiket diperbarui!');
    }

    /**
     * DELETE: Menghapus tiket milik sendiri
     */
    public function destroy($id) {
        $ticket = Ticket::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Tiket berhasil dibatalkan!');
    }

    /**
     * SHOW: Menampilkan Boarding Pass milik sendiri
     */
    public function show($id)
    {
        $ticket = Ticket::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('tickets.show', compact('ticket'));
    }
}