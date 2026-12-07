<!-- Bagian Profil & Logo di Pojok Kanan Atas Navbar -->
<div class="flex items-center space-x-3 bg-white/10 px-3 py-1.5 rounded-full border border-white/20">
    <!-- Inisial Logo Bulat Berdasarkan Nama User -->
    <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs uppercase shadow-inner">
        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
    </div>
    <div class="text-left text-xs hidden sm:block">
        <p class="font-bold text-white leading-tight">{{ Auth::user()->name }}</p>
        <span class="text-[10px] text-blue-200 capitalize bg-blue-950/60 px-1.5 py-0.5 rounded">
            {{ Auth::user()->role }}
        </span>
    </div>
    <!-- Tombol Logout -->
    <form action="{{ route('logout') }}" method="POST" class="inline ml-2">
        @csrf
        <button type="submit" title="Keluar Sistem" class="text-rose-300 hover:text-white transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
        </button>
    </form>
</div>