<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::query();

        if ($request->filled('search')) {
            $query->where('judul_tugas', 'like', '%' . $request->search . '%')
                  ->orWhere('mata_kuliah', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_mk', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('status', $request->status);
        }

        $tasks = $query->orderByRaw("FIELD(status, 'Sedang Dikerjakan', 'Belum Dikerjakan', 'Selesai')")
                       ->orderBy('deadline', 'asc')
                       ->get();

        $stats = [
            'total' => Task::count(),
            'pending' => Task::where('status', '!=', 'Selesai')->count(),
            'completed' => Task::where('status', 'Selesai')->count(),
            'urgent' => Task::where('status', '!=', 'Selesai')
                            ->where('deadline', '<=', Carbon::now()->addHours(48))
                            ->count(),
        ];

        return view('tasks.index', compact('tasks', 'stats'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role === 'mahasiswa') {
            abort(403, 'Mahasiswa tidak memiliki izin membuat tugas.');
        }

        $validated = $request->validate([
            'kode_mk'     => 'required|string|max:20',
            'mata_kuliah' => 'required|string|max:100',
            'judul_tugas' => 'required|string|max:150',
            'deskripsi'   => 'nullable|string',
            'deadline'    => 'required|date',
            'prioritas'   => 'required|in:Rendah,Sedang,Tinggi,Urgent',
            'sub_tugas'   => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();
        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function update(Request $request, Task $task)
    {
        if (auth()->user()->role === 'mahasiswa') {
            abort(403, 'Mahasiswa tidak memiliki izin mengubah tugas.');
        }

        $validated = $request->validate([
            'kode_mk'     => 'required|string|max:20',
            'mata_kuliah' => 'required|string|max:100',
            'judul_tugas' => 'required|string|max:150',
            'deskripsi'   => 'nullable|string',
            'deadline'    => 'required|date',
            'prioritas'   => 'required|in:Rendah,Sedang,Tinggi,Urgent',
            'sub_tugas'   => 'nullable|string',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui!');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:Belum Dikerjakan,Sedang Dikerjakan,Selesai'
        ]);

        $task->update(['status' => $request->status]);

        return redirect()->route('tasks.index')->with('success', 'Status progres tugas diperbarui!');
    }

    public function destroy(Task $task)
    {
        if (auth()->user()->role === 'mahasiswa') {
            abort(403, 'Mahasiswa tidak memiliki izin menghapus tugas.');
        }

        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }
}