<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Universitas Universal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f0f5ff; }</style>
</head>
<body class="text-slate-800 antialiased">

    <!-- Navbar / Header Utama -->
    <nav class="bg-gradient-to-r from-blue-950 via-blue-900 to-indigo-900 text-white shadow-lg border-b border-blue-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-3.5">
                <div class="w-12 h-12 rounded-xl bg-white shadow-md border border-blue-200 flex items-center justify-center overflow-hidden p-1">
                    <img src="{{ asset('Logo-UVERS-2022-blue.png') }}" alt="Logo UVERS" class="w-full h-full object-contain">
                </div>
                <div>
                    <h1 class="text-lg font-bold tracking-tight leading-none text-white">UNIVERSITAS UNIVERSAL</h1>
                    <p class="text-xs text-sky-200 mt-1">Portal Akademik & Manajemen Tugas</p>
                </div>
            </div>

            <!-- Menu Navigasi & Profil -->
            <div class="flex items-center space-x-4">
                <div class="hidden md:flex items-center space-x-2 bg-blue-900/60 p-1 rounded-xl border border-blue-700/50">
                    <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-600 text-white shadow">Dashboard</a>
                    <a href="{{ route('tasks.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-blue-200 hover:text-white transition">Daftar Tugas Kuliah</a>
                </div>

                <!-- Profil Akun -->
                <div class="flex items-center space-x-3 bg-white/10 px-3 py-1.5 rounded-full border border-white/20">
                    <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs uppercase shadow-inner">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <div class="text-left text-xs hidden sm:block">
                        <p class="font-bold text-white leading-tight">{{ Auth::user()->name }}</p>
                        <span class="text-[10px] text-blue-200 capitalize bg-blue-950/60 px-1.5 py-0.5 rounded">
                            {{ Auth::user()->role }}
                        </span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="inline ml-1">
                        @csrf
                        <button type="submit" title="Keluar Sistem" class="text-rose-300 hover:text-white transition p-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Dashboard -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        @if(session('success'))
            <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 px-4 py-3 rounded-r-xl shadow-sm flex justify-between items-center">
                <span class="text-sm font-medium">{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-emerald-600 font-bold">&times;</button>
            </div>
        @endif

        <!-- Banner Selamat Datang dengan Foto Kampus -->
        <div class="bg-gradient-to-r from-blue-900 to-indigo-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden flex flex-col lg:flex-row justify-between items-center gap-6">
            <div class="space-y-3 z-10 max-w-xl">
                <span class="bg-blue-800 text-sky-200 text-xs font-semibold px-3 py-1 rounded-full border border-blue-600">Semester Ganjil 2026/2027</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
                <p class="text-xs sm:text-sm text-blue-200 leading-relaxed">
                    Sistem Otomasi Manajemen Tugas Kuliah Universitas Universal. Pantau tenggat waktu, progres belajar, dan pengingat otomatis Anda di sini.
                </p>
                <div class="pt-2">
                    <a href="{{ route('tasks.index') }}" class="inline-flex items-center gap-2 bg-sky-400 hover:bg-sky-300 text-slate-950 font-bold px-6 py-2.5 rounded-2xl shadow-lg transition text-sm">
                        <span>Kelola Daftar Tugas</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Foto Eksterior Kampus Universitas Universal -->
            <div class="z-10 w-full lg:w-auto flex justify-center">
                <div class="w-full sm:w-80 h-44 sm:h-48 rounded-2xl overflow-hidden shadow-2xl border-4 border-white/20 bg-white/10 backdrop-blur-sm">
                    <img src="{{ asset('TAMPAK-EXTERIOR-UNIVERSITAS-UNIVERSAL-REV-1_page-0001-scaled-1-e1756981340375.webp') }}" alt="Gedung Universitas Universal" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                </div>
            </div>
        </div>

        <!-- Kartu Statistik Utama -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-blue-100">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Tugas Kuliah</p>
                <p class="text-3xl font-bold text-blue-950 mt-2">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-blue-100">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Belum Selesai</p>
                <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $stats['pending'] }}</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-amber-200 bg-gradient-to-br from-white to-amber-50/40">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Auto-Reminder (&lt; 48 Jam)</p>
                <p class="text-3xl font-bold text-amber-600 mt-2">{{ $stats['urgent'] }}</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-emerald-100">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tugas Tuntas</p>
                <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $stats['completed'] }}</p>
            </div>
        </div>

        <!-- Ringkasan Tugas Mendesak -->
        <div class="bg-white rounded-2xl shadow-md border border-blue-100 overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-blue-900 to-blue-800 text-white flex justify-between items-center">
                <h3 class="font-semibold text-sm">📅 Ringkasan Tugas Deadline Terdekat</h3>
                <a href="{{ route('tasks.index') }}" class="text-xs text-sky-200 hover:underline">Lihat Semua Tugas &rarr;</a>
            </div>
            <div class="p-6">
                @if($recentTasks->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentTasks as $task)
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center p-4 rounded-xl bg-blue-50/50 border border-blue-100 gap-3">
                                <div>
                                    <span class="text-[10px] font-bold text-blue-700 bg-blue-100 px-2 py-0.5 rounded">{{ $task->kode_mk }} — {{ $task->mata_kuliah }}</span>
                                    <h4 class="font-bold text-blue-950 text-sm mt-1">{{ $task->judul_tugas }}</h4>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-medium text-slate-600">⏰ {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y, H:i') }}</span>
                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full 
                                        {{ $task->status == 'Selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ $task->status }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-center text-slate-400 py-6 text-sm">Belum ada tugas kuliah yang terdaftar.</p>
                @endif
            </div>
        </div>

        <!-- Tabel Daftar Anggota Kelompok / Mahasiswa -->
        <div class="bg-white rounded-2xl shadow-md border border-blue-100 overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-blue-900 to-blue-800 text-white flex justify-between items-center">
                <div>
                    <h3 class="font-semibold text-sm">👥 Daftar Anggota Kelompok 4 — Literasi Teknologi dan Pemanfaatan AI</h3>
                    <p class="text-xs text-blue-200 mt-0.5">Total 13 Anggota Mahasiswa Aktif Universitas Universal</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-blue-50/80 border-b border-blue-100 text-blue-950 text-xs uppercase tracking-wider">
                            <th class="py-3 px-6 font-bold w-16 text-center">No</th>
                            <th class="py-3 px-6 font-bold">Mahasiswa</th>
                            <th class="py-3 px-6 font-bold">NIM</th>
                            <th class="py-3 px-6 font-bold text-center">Peran / Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($mahasiswaList as $index => $mhs)
                            <tr class="hover:bg-blue-50/40 transition duration-150">
                                <td class="py-3.5 px-6 text-center font-semibold text-slate-500">
                                    {{ $index + 1 }}
                                </td>
                                <td class="py-3.5 px-6">
                                    <div class="flex items-center gap-3">
                                        <!-- Avatar Inisial Bulat -->
                                        <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-800 flex items-center justify-center font-bold text-xs border border-blue-200 shadow-inner">
                                            {{ strtoupper(substr($mhs['nama'], 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-blue-950">{{ $mhs['nama'] }}</div>
                                            <div class="text-[11px] text-slate-400">Universitas Universal</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-6 font-mono font-medium text-slate-700">
                                    {{ $mhs['nim'] }}
                                </td>
                                <td class="py-3.5 px-6 text-center">
                                    @if($mhs['role'] === 'Ketua')
                                        <span class="inline-block bg-teal-100 text-teal-800 text-xs font-semibold px-3 py-1 rounded-full border border-teal-200">
                                            ⭐ Ketua Kelompok
                                        </span>
                                    @else
                                        <span class="inline-block bg-slate-100 text-slate-600 text-xs font-semibold px-3 py-1 rounded-full border border-slate-200">
                                            Anggota
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </main>

</body>
</html>