<?php

use App\Http\Controllers\TicketController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Perbaikan rute utama untuk mencegah looping redirect
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('tickets.index');
    }
    return redirect()->route('login');
});

// Grup rute yang diproteksi (Hanya untuk yang sudah login)
Route::middleware('auth')->group(function () {
    
    // Halaman Daftar Tiket
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    
    // Fitur Tambah Tiket
    Route::get('/tickets/add', [TicketController::class, 'create'])->name('tickets.add');
    Route::post('/tickets/add', [TicketController::class, 'store'])->name('tickets.store');
    
    // Route untuk MENAMPILKAN halaman edit (Hanya GET)
    Route::get('/tickets/edit/{id}', [TicketController::class, 'edit'])->name('tickets.edit');

    // Route untuk MEMPROSES update data (Harus PUT/PATCH)
    Route::put('/tickets/update/{id}', [TicketController::class, 'update'])->name('tickets.update');

    // Fitur Hapus Tiket
    Route::post('/tickets/delete/{id}', [TicketController::class, 'destroy'])->name('tickets.destroy');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Menampilkan Boarding Pass Digital
    Route::get('/tickets/print/{id}', [TicketController::class, 'show'])->name('tickets.show');

});

require __DIR__.'/auth.php';