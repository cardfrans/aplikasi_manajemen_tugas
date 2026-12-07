<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Task::count(),
            'pending' => Task::where('status', '!=', 'Selesai')->count(),
            'completed' => Task::where('status', 'Selesai')->count(),
            'urgent' => Task::where('status', '!=', 'Selesai')
                            ->where('deadline', '<=', Carbon::now()->addHours(48))
                            ->count(),
        ];

        // Ambil 5 tugas terdekat untuk widget ringkasan
        $recentTasks = Task::orderBy('deadline', 'asc')->limit(5)->get();

        // Data Anggota Mahasiswa / Kelompok
        $mahasiswaList = [
            ['nama' => 'ANGELO WIJAYA HUANG', 'nim' => '2025131051', 'role' => 'Anggota'],
            ['nama' => 'CARDINO FRANSISCO', 'nim' => '2023132029', 'role' => 'Anggota'],
            ['nama' => 'CINDY CLAUDIA', 'nim' => '2023132035', 'role' => 'Anggota'],
            ['nama' => 'DIXON', 'nim' => '2025131033', 'role' => 'Anggota'],
            ['nama' => 'FERNANDES ANDEL', 'nim' => '2025131047', 'role' => 'Anggota'],
            ['nama' => 'HANSEN', 'nim' => '2025131007', 'role' => 'Ketua'],
            ['nama' => 'JULYANA', 'nim' => '2025131030', 'role' => 'Anggota'],
            ['nama' => 'KHORY YUVEN CHANTHOLIUS', 'nim' => '2025131016', 'role' => 'Anggota'],
            ['nama' => 'NELVINA', 'nim' => '2025131009', 'role' => 'Anggota'],
            ['nama' => 'RICKY NOVIANDRI', 'nim' => '2025131029', 'role' => 'Anggota'],
            ['nama' => 'SELVI', 'nim' => '2023132008', 'role' => 'Anggota'],
            ['nama' => 'TICHA JUNITA SARI', 'nim' => '2025131041', 'role' => 'Anggota'],
            ['nama' => 'YUKIKO', 'nim' => '2023121017', 'role' => 'Anggota'],
        ];

        return view('dashboard', compact('stats', 'recentTasks', 'mahasiswaList'));
    }
}