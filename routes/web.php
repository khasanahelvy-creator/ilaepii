<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

// Halaman utama: Menampilkan daftar tugas (Tugas Ila)
Route::get('/', [Controller::class, 'index'])->name('tasks.index');

// Menambah tugas baru (Tugas Epi)
Route::post('/tasks', [Controller::class, 'store'])->name('tasks.store');

// Menghapus tugas (Tugas Ila)
Route::delete('/tasks/{id}', [Controller::class, 'destroy'])->name('tasks.destroy');