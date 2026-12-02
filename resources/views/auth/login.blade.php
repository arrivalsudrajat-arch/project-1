@extends('layouts.auth')

@section('title', 'Login — CrewRot')

@section('content')
<div class="bg-charcoal-900 border border-charcoal-800 rounded-2xl p-8 shadow-2xl">
    <div class="mb-6">
        <span class="text-xs font-mono uppercase tracking-widest text-crimson-500 font-semibold">Autentikasi Sistem</span>
        <h1 class="mt-1 text-2xl font-extrabold text-white tracking-tight">Masuk ke Akun Anda</h1>
        <p class="mt-1 text-sm text-zinc-400">Akses dashboard Admin atau pantau persentase ON/OFF Anda.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 p-3.5 rounded-lg bg-charcoal-950 border-l-4 border-crimson-600 text-xs text-white">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 p-3.5 rounded-lg bg-crimson-600/15 border border-crimson-600/50 text-xs text-red-200 space-y-1">
            @foreach ($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   placeholder="nama@crewrot.id"
                   class="w-full px-4 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white placeholder-zinc-500 text-sm focus:outline-none focus:border-crimson-500 focus:ring-1 focus:ring-crimson-500 transition">
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Password</label>
            <input id="password" type="password" name="password" required
                   placeholder="••••••••"
                   class="w-full px-4 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white placeholder-zinc-500 text-sm focus:outline-none focus:border-crimson-500 focus:ring-1 focus:ring-crimson-500 transition">
        </div>

        <div class="flex items-center justify-between pt-1">
            <label class="inline-flex items-center gap-2 text-xs text-zinc-300 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded bg-obsidian border-charcoal-700 text-crimson-600 focus:ring-crimson-500">
                <span>Ingat sesi saya</span>
            </label>
            <a href="{{ route('register') }}" class="text-xs font-semibold text-crimson-500 hover:text-red-400">
                Belum punya akun? Daftar
            </a>
        </div>

        <button type="submit"
                class="w-full py-3 px-4 rounded-lg bg-crimson-600 hover:bg-crimson-700 text-white font-bold text-sm tracking-wide shadow-lg shadow-crimson-600/25 transition">
            Masuk Sekarang
        </button>
    </form>

    {{-- Quick Demo Accounts --}}
    <div class="mt-6 pt-5 border-t border-charcoal-800">
        <p class="text-[11px] font-mono uppercase tracking-wider text-zinc-400 mb-2.5">Akun Demo Seeder (Klik untuk isi cepat)</p>
        <div class="grid grid-cols-2 gap-2.5">
            <button type="button" onclick="fillDemo('admin@crewrot.id', 'password123')"
                    class="p-2.5 rounded-lg bg-charcoal-950 hover:bg-charcoal-800 border border-charcoal-800 text-left transition">
                <span class="block text-[10px] font-bold uppercase text-crimson-500">Role Admin</span>
                <span class="block text-xs font-mono text-white truncate mt-0.5">admin@crewrot.id</span>
            </button>
            <button type="button" onclick="fillDemo('karyawan@crewrot.id', 'password123')"
                    class="p-2.5 rounded-lg bg-charcoal-950 hover:bg-charcoal-800 border border-charcoal-800 text-left transition">
                <span class="block text-[10px] font-bold uppercase text-white">Role Karyawan</span>
                <span class="block text-xs font-mono text-zinc-300 truncate mt-0.5">karyawan@crewrot.id</span>
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fillDemo(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endpush
