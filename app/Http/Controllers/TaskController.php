<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = collect(); // Default kosong jika belum login
        
        if (Auth::check()) {
            // Ambil semua tugas user login
            $allTasks = Task::where('user_id', Auth::id())
                            ->orderBy('deadline', 'asc')
                            ->get();
            
            // Kita kirim semua tugas, nanti dipisah di View (Blade)
            $tasks = $allTasks;
        }

        return view('tugas.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course' => 'required|max:255',
            'title' => 'required|max:255',
            'deadline' => 'required|date',
            'category' => 'required',
        ]);

        Task::create([
            'user_id' => Auth::id(),
            'course' => $request->course,
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'category' => $request->category,
            'completed' => false,
        ]);

        return redirect()->back()->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function update(Request $request, Task $task)
    {
        // Pastikan tugas milik user yang login
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        // 1. Jika Request Toggle Completed (Selesai/Belum)
        if ($request->has('toggle_status')) {
            $task->update([
                'completed' => !$task->completed,
                'completed_at' => !$task->completed ? now() : null
            ]);
            
            $status = $task->completed ? 'diselesaikan!' : 'dikembalikan ke aktif!';
            return redirect()->back()->with('success', 'Tugas berhasil ' . $status);
        }

        // 2. Jika Request Edit Data (Judul, Deskripsi, dll)
        $request->validate([
            'course' => 'required|max:255',
            'title' => 'required|max:255',
            'deadline' => 'required|date',
            'category' => 'required',
        ]);

        $task->update($request->all());

        return redirect()->back()->with('success', 'Tugas berhasil diperbarui!');
    }

    public function destroy(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $task->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['message' => 'Tugas berhasil dihapus!'], 200);
        }

        return redirect()->back()->with('success', 'Tugas berhasil dihapus!');
    }
}