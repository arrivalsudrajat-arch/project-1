@extends('layouts.auth')

@section('title', 'Registrasi Akun — CrewRot')

@section('content')
<div class="bg-charcoal-900 border border-charcoal-800 rounded-2xl p-8 shadow-2xl">
    <div class="mb-6">
        <span class="text-xs font-mono uppercase tracking-widest text-crimson-500 font-semibold">Pendaftaran Baru</span>
        <h1 class="mt-1 text-2xl font-extrabold text-white tracking-tight">Buat Akun CrewRot</h1>
        <p class="mt-1 text-sm text-zinc-400">Pilih role <strong class="text-white">Admin</strong> atau <strong class="text-white">Karyawan</strong> dan jadwal rotasi otomatis disiapkan.</p>
    </div>

    @if ($errors->any())
        <div class="mb-5 p-3.5 rounded-lg bg-crimson-600/15 border border-crimson-600/50 text-xs text-red-200 space-y-1">
            @foreach ($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        {{-- Role Selector --}}
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-2">Pilih Role Akun</label>
            <div class="grid grid-cols-2 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="karyawan" class="peer sr-only" {{ old('role', 'karyawan') === 'karyawan' ? 'checked' : '' }} onchange="toggleCrewFields()">
                    <div class="p-3 rounded-xl bg-obsidian border border-charcoal-700 peer-checked:border-crimson-500 peer-checked:bg-crimson-600/10 transition">
                        <span class="block text-xs font-bold text-white uppercase">Karyawan</span>
                        <span class="block text-[11px] text-zinc-400 mt-0.5">Cek jadwal &amp; % ON/OFF</span>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="admin" class="peer sr-only" {{ old('role') === 'admin' ? 'checked' : '' }} onchange="toggleCrewFields()">
                    <div class="p-3 rounded-xl bg-obsidian border border-charcoal-700 peer-checked:border-crimson-500 peer-checked:bg-crimson-600/10 transition">
                        <span class="block text-xs font-bold text-crimson-500 uppercase">Admin</span>
                        <span class="block text-[11px] text-zinc-400 mt-0.5">Kelola &amp; pantau crew</span>
                    </div>
                </label>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-3.5">
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                       placeholder="Budi Santoso"
                       class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white placeholder-zinc-500 text-sm focus:outline-none focus:border-crimson-500 transition">
            </div>
            <div>
                <label for="employee_code" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Kode ID <span class="text-zinc-500 font-normal">(Opsional)</span></label>
                <input id="employee_code" type="text" name="employee_code" value="{{ old('employee_code') }}"
                       placeholder="Otomatis jika kosong"
                       class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white placeholder-zinc-500 text-sm font-mono focus:outline-none focus:border-crimson-500 transition">
            </div>
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                   placeholder="budi@crewrot.id"
                   class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white placeholder-zinc-500 text-sm focus:outline-none focus:border-crimson-500 transition">
        </div>

        <div id="crewFields" class="grid sm:grid-cols-2 gap-3.5">
            <div>
                <label for="crew_group" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Grup Rotasi</label>
                <select id="crew_group" name="crew_group"
                        class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-sm focus:outline-none focus:border-crimson-500 transition">
                    <option value="Group A" {{ old('crew_group') === 'Group A' ? 'selected' : '' }}>Group A (Mulai 1 Jan)</option>
                    <option value="Group B" {{ old('crew_group') === 'Group B' ? 'selected' : '' }}>Group B (Mulai 15 Jan)</option>
                    <option value="Group C" {{ old('crew_group') === 'Group C' ? 'selected' : '' }}>Group C (Mulai 29 Jan)</option>
                </select>
            </div>
            <div>
                <label for="shift_code" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Shift Penugasan</label>
                <select id="shift_code" name="shift_code"
                        class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-sm focus:outline-none focus:border-crimson-500 transition">
                    <option value="shift_1" {{ old('shift_code') === 'shift_1' ? 'selected' : '' }}>Shift 1 (07:00 - 19:00)</option>
                    <option value="shift_2" {{ old('shift_code') === 'shift_2' ? 'selected' : '' }}>Shift 2 (19:00 - 07:00)</option>
                </select>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-3.5">
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Password</label>
                <input id="password" type="password" name="password" required minlength="8"
                       placeholder="Min. 8 karakter"
                       class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white placeholder-zinc-500 text-sm focus:outline-none focus:border-crimson-500 transition">
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Konfirmasi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8"
                       placeholder="Ulangi password"
                       class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white placeholder-zinc-500 text-sm focus:outline-none focus:border-crimson-500 transition">
            </div>
        </div>

        <button type="submit"
                class="w-full py-3 px-4 rounded-lg bg-crimson-600 hover:bg-crimson-700 text-white font-bold text-sm tracking-wide shadow-lg shadow-crimson-600/25 transition">
            Daftar &amp; Masuk Dashboard
        </button>

        <p class="text-center text-xs text-zinc-400 pt-1">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-crimson-500 hover:text-red-400">Masuk di sini</a>
        </p>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function toggleCrewFields() {
        const selected = document.querySelector('input[name="role"]:checked')?.value;
        const crewFields = document.getElementById('crewFields');
        crewFields.style.display = selected === 'admin' ? 'none' : 'grid';
    }
    toggleCrewFields();
</script>
@endpush
