<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RentalController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama (langsung diarahkan ke daftar rental)
Route::get('/', function () {
    return redirect('/rentals');
});

// Menampilkan semua data rental (Halaman Index)
Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');

// Menampilkan form tambah data
Route::get('/rentals/create', [RentalController::class, 'create'])->name('rentals.create');

// Memproses penyimpanan data baru dari form
Route::post('/rentals/store', [RentalController::class, 'store'])->name('rentals.store');

// Menampilkan form untuk edit data berdasarkan ID
Route::get('/rentals/edit/{id}', [RentalController::class, 'edit'])->name('rentals.edit');

// Memproses pembaruan data (Update)
Route::put('/rentals/update/{id}', [RentalController::class, 'update'])->name('rentals.update');

// Menghapus data rental
Route::delete('/rentals/delete/{id}', [RentalController::class, 'destroy'])->name('rentals.destroy');