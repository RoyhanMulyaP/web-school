<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClassController;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::prefix('kelas')->group(function () {
    Route::get('/data/json', [ClassController::class, 'getData'])->name('kelas.data');

    Route::get('/', [ClassController::class, 'index'])->name('kelas.index');
    Route::get('/create', [ClassController::class, 'create'])->name('kelas.create');
    Route::post('/', [ClassController::class, 'store'])->name('kelas.store');
    Route::get('/{id}', [ClassController::class, 'show'])->name('kelas.show');
    Route::get('/{id}/edit', [ClassController::class, 'edit'])->name('kelas.edit');
    Route::put('/{id}', [ClassController::class, 'update'])->name('kelas.update');
    Route::delete('/{id}', [ClassController::class, 'destroy'])->name('kelas.destroy');
});
