<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Universitas Universal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f0f5ff; }</style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl shadow-xl border border-blue-100 max-w-md w-full p-8">
        <div class="text-center mb-6">
            <h1 class="text-xl font-bold text-blue-950">UNIVERSITAS UNIVERSAL</h1>
            <p class="text-xs text-slate-500 mt-1">Silakan masuk ke Portal Akademik</p>
        </div>

        @if($errors->any())
            <div class="mb-4 bg-rose-50 border-l-4 border-rose-500 text-rose-700 p-3 rounded text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email Kampus</label>
                <input type="email" name="email" required placeholder="admin@uvers.ac.id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <button type="submit" class="w-full bg-blue-900 hover:bg-blue-800 text-white font-semibold py-2.5 rounded-xl shadow transition text-sm">
                Masuk Sistem
            </button>
        </form>
    </div>
</body>
</html>