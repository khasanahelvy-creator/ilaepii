<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

// Menampilkan data (Tugas ila)
Route::get('/', [Controller::class, 'index'])->name('tasks.index');

// Menghapus data (Tugas ila)
Route::delete('/tasks/{id}', [Controller::class, 'destroy'])->name('tasks.destroy');

