<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun — Admin Universitas Universal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f0f5ff; }</style>
</head>
<body class="text-slate-800 antialiased">
    <nav class="bg-gradient-to-r from-blue-950 via-blue-900 to-indigo-900 text-white shadow-lg px-8 h-20 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <h1 class="text-lg font-bold">PANEL ADMIN — UNIVERSITAS UNIVERSAL</h1>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('tasks.index') }}" class="text-xs bg-blue-800 px-3 py-2 rounded-xl text-white hover:bg-blue-700">Kembali ke Tugas</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-xs bg-rose-600 hover:bg-rose-500 text-white px-3 py-2 rounded-xl font-semibold">Logout</button>
            </form>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-md p-6 mb-8 border border-blue-100">
            <h3 class="font-bold text-base mb-4 text-blue-950">Tambah Akun Dosen / Mahasiswa Baru</h3>
            <form action="{{ route('admin.users.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full rounded-xl border px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Email</label>
                    <input type="email" name="email" required class="w-full rounded-xl border px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Password</label>
                    <input type="password" name="password" required class="w-full rounded-xl border px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Peran (Role)</label>
                    <div class="flex gap-2">
                        <select name="role" class="rounded-xl border px-3 py-2 text-sm flex-1">
                            <option value="dosen">Dosen</option>
                            <option value="mahasiswa">Mahasiswa</option>
                        </select>
                        <button type="submit" class="bg-blue-900 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-blue-800">Simpan</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-blue-100">
            <div class="px-6 py-4 bg-blue-900 text-white font-semibold text-sm">Daftar Pengguna Sistem</div>
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-blue-50 text-blue-950 text-xs uppercase">
                        <th class="py-3 px-6">Nama</th>
                        <th class="py-3 px-6">Email</th>
                        <th class="py-3 px-6">Peran</th>
                        <th class="py-3 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($users as $user)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 px-6 font-semibold">{{ $user->name }}</td>
                        <td class="py-3 px-6 text-slate-600">{{ $user->email }}</td>
                        <td class="py-3 px-6">
                            <span class="px-2.5 py-1 text-xs font-bold rounded-full {{ $user->role == 'dosen' ? 'bg-indigo-100 text-indigo-700' : 'bg-emerald-100 text-emerald-700' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="py-3 px-6 text-center">
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus akun ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-rose-600 hover:text-rose-800 font-semibold bg-rose-50 px-3 py-1.5 rounded-lg">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>