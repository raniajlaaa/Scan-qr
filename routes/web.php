<?php

use Illuminate\Support\Facades\Route;
// Import Controller agar dikenali
use App\Http\Controllers\ArtikelController; 

// Halaman form identitas (halaman utama)
Route::get('/', function () {
    return view('form-identity');
});

// Handle form submission
Route::post('/log-activity', function () {
    // Simpan data ke session
    request()->validate([
        'nama' => 'required|string',
        'role' => 'required|string',
        'nik' => 'required|string',
    ]);
    
    session([
        'nama' => request('nama'),
        'role' => request('role'),
        'nik' => request('nik'),
    ]);
    
    return redirect()->route('log-activity');
})->name('submit-identity');

// Halaman log activity
Route::get('/log-activity', [ArtikelController::class, 'index'])->name('log-activity');