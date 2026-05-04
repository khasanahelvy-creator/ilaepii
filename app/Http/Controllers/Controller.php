<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class Controller extends \Illuminate\Routing\Controller
{
    // --- TUGAS ILA (READ): Menampilkan semua tugas ---
    public function index()
    {
        // Mengambil semua data dari tabel tasks
        $tasks = Task::all(); 
        
        // Menampilkan ke file resources/views/tasks.blade.php
        return view('tasks', compact('tasks'));
    }

    // --- TUGAS EPI (CREATE): Menambah tugas baru ---
    public function store(Request $request)
    {
        // Validasi agar input tidak kosong
        $request->validate([
            'task_name' => 'required|max:255',
        ]);

        // Simpan ke database
        Task::create([
            'task_name' => $request->task_name,
            'is_completed' => false,
        ]);

        // Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Tugas berhasil ditambahkan!');
    }

    // --- TUGAS ILA (DELETE): Menghapus tugas ---
    public function destroy($id)
    {
        // Cari data berdasarkan ID dan hapus
        $task = Task::findOrFail($id);
        $task->delete();

        // Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Tugas berhasil dihapus!');
    }
}