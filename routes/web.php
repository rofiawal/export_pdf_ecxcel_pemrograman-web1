<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// ROUTE YANG MEMBUTUHKAN LOGIN (CRUD AKSES)
Route::middleware('auth')->group(function () {
    
    // --- Route Dashboard ---
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'count_mahasiswa' => \App\Models\Mahasiswa::count(),
            'count_jurusan' => \App\Models\Jurusan::count(),
            'count_matakuliah' => \App\Models\Matakuliah::count(),
        ]);
    })->name('dashboard');

    // --- Route Profile ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- Custom Route Mahasiswa (Export & Print) ---
    Route::get('/mahasiswa/export-csv', [MahasiswaController::class, 'exportCsv'])->name('mahasiswa.export-csv');
    Route::get('/mahasiswa/export-excel', [MahasiswaController::class, 'exportExcel'])->name('mahasiswa.export-excel');
    Route::get('/mahasiswa/print', [MahasiswaController::class, 'print'])->name('mahasiswa.print');

    // --- Custom Route Jurusan (Export & Print) ---
    Route::get('/jurusan/export-excel', [JurusanController::class, 'exportExcel'])->name('jurusan.export-excel');
    Route::get('/jurusan/print', [JurusanController::class, 'print'])->name('jurusan.print');

    // --- Custom Route Matakuliah (Export & Print) ---
    Route::get('/matakuliah/export-excel', [MatakuliahController::class, 'exportExcel'])->name('matakuliah.export-excel');
    Route::get('/matakuliah/print', [MatakuliahController::class, 'print'])->name('matakuliah.print');

    // --- Rute CRUD sesuai UTS ---
    Route::resource('jurusan', JurusanController::class);
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('matakuliah', MatakuliahController::class);
    
}); 

require __DIR__ . '/auth.php';