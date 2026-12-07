<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas — Universitas Universal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f0f5ff; }
    </style>
</head>
<body class="text-slate-800 antialiased">

    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-blue-950 via-blue-900 to-indigo-900 text-white shadow-lg border-b border-blue-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-3.5">
                <!-- Logo Resmi UVERS -->
                <div class="w-12 h-12 rounded-xl bg-white shadow-md border border-blue-200 flex items-center justify-center overflow-hidden p-1">
                    <img src="{{ asset('Logo-UVERS-2022-blue.png') }}" alt="Logo UVERS" class="w-full h-full object-contain">
                </div>
                <div>
                    <h1 class="text-lg font-bold tracking-tight leading-none text-white">UNIVERSITAS UNIVERSAL</h1>
                    <p class="text-xs text-sky-200 mt-1">Aplikasi Manajemen Tugas Otomatis</p>
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                <!-- Menu Navigasi Tab: Dashboard & Tugas -->
                <div class="hidden md:flex items-center space-x-2 bg-blue-900/60 p-1 rounded-xl border border-blue-700/50">
                    <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-blue-200 hover:text-white transition">Dashboard</a>
                    <a href="{{ route('tasks.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-600 text-white shadow">Daftar Tugas Kuliah</a>
                </div>

                <!-- Tombol Tambah Tugas (Hanya untuk Dosen & Admin) -->
                @if(Auth::user()->role !== 'mahasiswa')
                    <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" 
                            class="bg-sky-500 hover:bg-sky-400 text-slate-950 font-semibold text-sm px-4 py-2 rounded-xl shadow-md transition flex items-center gap-2">
                        <span>+ Tambah Tugas</span>
                    </button>
                @endif

                <!-- Logo Profil & Nama Sesuai Akun Login -->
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
                    <!-- Tombol Keluar / Logout -->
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

    <!-- Konten Utama -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Notifikasi Sukses -->
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 px-4 py-3 rounded-r-xl shadow-sm flex justify-between items-center">
                <span class="text-sm font-medium">{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-emerald-600 font-bold">&times;</button>
            </div>
        @endif

        <!-- Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-blue-100">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Tugas Kuliah</p>
                <p class="text-3xl font-bold text-blue-950 mt-2">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-blue-100">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Belum Selesai</p>
                <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $stats['pending'] }}</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-amber-200 bg-gradient-to-br from-white to-amber-50/40">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Auto-Reminder (&lt; 48 Jam)</p>
                <p class="text-3xl font-bold text-amber-600 mt-2">{{ $stats['urgent'] }}</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-emerald-100">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tugas Tuntas</p>
                <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $stats['completed'] }}</p>
            </div>
        </div>

        <!-- Filter & Pencarian -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-blue-100 mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
            <form method="GET" action="{{ route('tasks.index') }}" class="flex flex-wrap items-center gap-3 w-full">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama tugas atau mata kuliah..." 
                       class="flex-1 min-w-[220px] rounded-xl border border-slate-200 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <select name="status" class="rounded-xl border border-slate-200 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="Semua">Semua Status</option>
                    <option value="Belum Dikerjakan" {{ request('status') == 'Belum Dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                    <option value="Sedang Dikerjakan" {{ request('status') == 'Sedang Dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-5 py-2 rounded-xl transition">
                    Filter Data
                </button>
            </form>
        </div>

        <!-- Tabel Tugas -->
        <div class="bg-white rounded-2xl shadow-md border border-blue-100 overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-blue-900 to-blue-800 text-white flex justify-between items-center">
                <h2 class="font-semibold text-base tracking-wide">Daftar Tugas Kuliah & Sistem Pengingat Otomatis</h2>
                <span class="text-xs text-blue-200">Diurutkan otomatis berdasarkan prioritas deadline</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-blue-50/80 border-b border-blue-100 text-blue-950 text-xs uppercase tracking-wider">
                            <th class="py-3.5 px-6 font-bold">Mata Kuliah</th>
                            <th class="py-3.5 px-6 font-bold">Detail Tugas & Sub-Tugas</th>
                            <th class="py-3.5 px-6 font-bold">Deadline & Pengingat</th>
                            <th class="py-3.5 px-6 font-bold">Prioritas</th>
                            <th class="py-3.5 px-6 font-bold">Status Progres</th>
                            <th class="py-3.5 px-6 font-bold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($tasks as $task)
                            @php 
                                $reminder = $task->auto_reminder; 
                                $prioColors = [
                                    'Urgent' => 'bg-rose-100 text-rose-700 border-rose-200',
                                    'Tinggi' => 'bg-amber-100 text-amber-700 border-amber-200',
                                    'Sedang' => 'bg-blue-100 text-blue-700 border-blue-200',
                                    'Rendah' => 'bg-slate-100 text-slate-600 border-slate-200',
                                ];
                                $prioKey = array_key_exists($task->prioritas, $prioColors) ? $task->prioritas : 'Sedang';
                            @endphp
                            <tr class="hover:bg-blue-50/40 transition duration-150 {{ $task->status == 'Selesai' ? 'bg-slate-50/60 opacity-80' : '' }}">
                                <!-- Mata Kuliah -->
                                <td class="py-4 px-6 align-top">
                                    <span class="inline-block text-xs font-bold text-blue-700 bg-blue-100 border border-blue-200 px-2.5 py-1 rounded-md">
                                        {{ $task->kode_mk }}
                                    </span>
                                    <div class="font-bold text-blue-900 text-sm mt-1.5">{{ $task->mata_kuliah }}</div>
                                </td>

                                <!-- Detail -->
                                <td class="py-4 px-6 align-top max-w-md">
                                    <div class="font-bold text-blue-950 {{ $task->status == 'Selesai' ? 'line-through text-slate-500' : '' }}">
                                        {{ $task->judul_tugas }}
                                    </div>
                                    @if($task->deskripsi)
                                        <p class="text-xs text-slate-500 mt-1">{{ $task->deskripsi }}</p>
                                    @endif
                                    @if($task->sub_tugas)
                                        <div class="mt-2 flex flex-wrap gap-1.5">
                                            @foreach(explode(',', $task->sub_tugas) as $sub)
                                                <span class="text-[11px] bg-slate-100 text-slate-600 border border-slate-200 px-2 py-0.5 rounded-full">
                                                    ✓ {{ trim($sub) }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>

                                <!-- Deadline -->
                                <td class="py-4 px-6 align-top whitespace-nowrap">
                                    <div class="font-medium text-slate-800">{{ $task->deadline->format('d M Y, H:i') }}</div>
                                    <span class="inline-flex items-center mt-1 text-xs font-semibold px-2.5 py-0.5 rounded-full bg-{{ $reminder['color'] }}-100 text-{{ $reminder['color'] }}-700">
                                        {{ $reminder['urgent'] ? '🔔 ' : '' }}{{ $reminder['label'] }}
                                    </span>
                                </td>

                                <!-- Prioritas -->
                                <td class="py-4 px-6 align-top whitespace-nowrap">
                                    <span class="text-xs font-semibold px-3 py-1 rounded-full border {{ $prioColors[$prioKey] }}">
                                        {{ $task->prioritas ?: 'Sedang' }}
                                    </span>
                                </td>

                                <!-- Status Progres (Bisa diubah Mahasiswa, Dosen, & Admin) -->
                                <td class="py-4 px-6 align-top whitespace-nowrap">
                                    <form action="{{ route('tasks.status', $task->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" 
                                                class="text-xs font-semibold rounded-xl border border-slate-200 px-3 py-1.5 bg-white focus:ring-2 focus:ring-blue-500 cursor-pointer">
                                            <option value="Belum Dikerjakan" {{ $task->status == 'Belum Dikerjakan' ? 'selected' : '' }}>⏳ Belum Dikerjakan</option>
                                            <option value="Sedang Dikerjakan" {{ $task->status == 'Sedang Dikerjakan' ? 'selected' : '' }}>⚡ Sedang Dikerjakan</option>
                                            <option value="Selesai" {{ $task->status == 'Selesai' ? 'selected' : '' }}>✅ Selesai</option>
                                        </select>
                                    </form>
                                </td>

                                <!-- Aksi (Edit & Hapus) - HANYA UNTUK DOSEN & ADMIN -->
                                <td class="py-4 px-6 align-top text-center whitespace-nowrap">
                                    @if(Auth::user()->role === 'mahasiswa')
                                        <span class="text-xs text-slate-400 italic">Hanya melihat</span>
                                    @else
                                        <div class="flex items-center justify-center gap-2">
                                            <button onclick="bukaModalEdit({{ json_encode($task) }})" 
                                                    class="text-xs text-sky-600 hover:text-sky-800 font-semibold bg-sky-50 hover:bg-sky-100 px-3 py-1.5 rounded-lg transition">
                                                Edit
                                            </button>
                                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-rose-600 hover:text-rose-800 font-semibold bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-400">
                                    Belum ada tugas kuliah yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal Tambah Tugas (Hanya Dosen & Admin) -->
    @if(Auth::user()->role !== 'mahasiswa')
    <div id="modalTambah" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-blue-100 overflow-hidden">
            <div class="bg-blue-900 text-white px-6 py-4 flex justify-between items-center">
                <h3 class="font-bold text-base">Tambah Tugas Kuliah Baru</h3>
                <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-blue-200 hover:text-white text-xl">&times;</button>
            </div>
            <form action="{{ route('tasks.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kode MK</label>
                        <input type="text" name="kode_mk" required placeholder="IF401" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Mata Kuliah</label>
                        <input type="text" name="mata_kuliah" required placeholder="Pemrograman Web" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Tugas</label>
                    <input type="text" name="judul_tugas" required placeholder="Contoh: Laporan Praktikum Modul 4" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="2" placeholder="Catatan tambahan dari dosen..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Batas Waktu (Deadline)</label>
                        <input type="datetime-local" name="deadline" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tingkat Prioritas</label>
                        <select name="prioritas" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            <option value="Rendah">Rendah</option>
                            <option value="Sedang" selected>Sedang</option>
                            <option value="Tinggi">Tinggi</option>
                            <option value="Urgent">Urgent</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pembagian Sub-Tugas (Pisahkan dengan koma)</label>
                    <input type="text" name="sub_tugas" placeholder="Cari referensi, Buat codingan, Export PDF" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-sm font-semibold bg-blue-900 hover:bg-blue-800 text-white rounded-xl shadow">Simpan Tugas</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Tugas -->
    <div id="modalEdit" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-blue-100 overflow-hidden">
            <div class="bg-blue-900 text-white px-6 py-4 flex justify-between items-center">
                <h3 class="font-bold text-base">Edit Tugas Kuliah</h3>
                <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-blue-200 hover:text-white text-xl">&times;</button>
            </div>
            <form id="formEdit" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kode MK</label>
                        <input type="text" id="edit_kode_mk" name="kode_mk" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Mata Kuliah</label>
                        <input type="text" id="edit_mata_kuliah" name="mata_kuliah" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Tugas</label>
                    <input type="text" id="edit_judul_tugas" name="judul_tugas" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Singkat</label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Batas Waktu (Deadline)</label>
                        <input type="datetime-local" id="edit_deadline" name="deadline" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tingkat Prioritas</label>
                        <select id="edit_prioritas" name="prioritas" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            <option value="Rendah">Rendah</option>
                            <option value="Sedang">Sedang</option>
                            <option value="Tinggi">Tinggi</option>
                            <option value="Urgent">Urgent</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pembagian Sub-Tugas (Pisahkan dengan koma)</label>
                    <input type="text" id="edit_sub_tugas" name="sub_tugas" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-sm font-semibold bg-blue-900 hover:bg-blue-800 text-white rounded-xl shadow">Perbarui Tugas</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <script>
        function bukaModalEdit(task) {
            document.getElementById('formEdit').action = '/tasks/' + task.id;
            document.getElementById('edit_kode_mk').value = task.kode_mk;
            document.getElementById('edit_mata_kuliah').value = task.mata_kuliah;
            document.getElementById('edit_judul_tugas').value = task.judul_tugas;
            document.getElementById('edit_deskripsi').value = task.deskripsi || '';
            
            if(task.deadline) {
                let formattedDate = task.deadline.replace(' ', 'T').substring(0, 16);
                document.getElementById('edit_deadline').value = formattedDate;
            }
            
            document.getElementById('edit_prioritas').value = task.prioritas;
            document.getElementById('edit_sub_tugas').value = task.sub_tugas || '';
            
            document.getElementById('modalEdit').classList.remove('hidden');
        }
    </script>

</body>
</html>