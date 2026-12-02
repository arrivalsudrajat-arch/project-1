@extends('layouts.app')

@section('title', 'Manajemen Karyawan — CrewRot')
@section('page_title', 'Manajemen CRUD Karyawan & Status')
@section('page_subtitle', 'Atur status aktif/nonaktif, shift 12 jam (06:00–18:00 / 18:00–06:00), dan tanggal Start ON hari pertama masuk')

@section('header_actions')
    <a href="{{ route('admin.employees.create') }}"
       class="px-4 py-2 rounded-lg bg-crimson-600 hover:bg-crimson-700 text-xs font-bold text-white shadow-md shadow-crimson-950/50 transition">
        + Tambah Karyawan
    </a>
@endsection

@section('content')
    @if ($errors->any())
        <div class="p-4 rounded-xl bg-crimson-600/15 border border-crimson-600/50 text-xs text-red-200 space-y-1">
            @foreach ($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Today Shift Quota Banner --}}
    <div class="grid md:grid-cols-3 gap-4">
        <div class="p-5 rounded-2xl bg-charcoal-900 border border-charcoal-800">
            <div class="flex items-center justify-between">
                <span class="text-xs font-mono uppercase text-crimson-500 font-bold">Kuota Shift 1 Hari Ini</span>
                <span class="text-[11px] font-mono text-zinc-400">06:00 – 18:00</span>
            </div>
            <p class="mt-2 text-2xl font-extrabold text-white">
                {{ $todayCoverage['shift_1_count'] }} <span class="text-sm text-zinc-400 font-normal">/ {{ $todayCoverage['max_per_shift'] }} Orang</span>
            </p>
            <p class="mt-1 text-xs {{ $todayCoverage['shift_1_count'] >= 3 ? 'text-crimson-500 font-semibold' : 'text-zinc-400' }}">
                {{ $todayCoverage['shift_1_count'] >= 3 ? 'Kuota Shift 1 PENUH (3/3)' : 'Sisa ' . (3 - $todayCoverage['shift_1_count']) . ' slot tersedia hari ini' }}
            </p>
        </div>

        <div class="p-5 rounded-2xl bg-charcoal-900 border border-charcoal-800">
            <div class="flex items-center justify-between">
                <span class="text-xs font-mono uppercase text-white font-bold">Kuota Shift 2 Hari Ini</span>
                <span class="text-[11px] font-mono text-zinc-400">18:00 – 06:00</span>
            </div>
            <p class="mt-2 text-2xl font-extrabold text-white">
                {{ $todayCoverage['shift_2_count'] }} <span class="text-sm text-zinc-400 font-normal">/ {{ $todayCoverage['max_per_shift'] }} Orang</span>
            </p>
            <p class="mt-1 text-xs {{ $todayCoverage['shift_2_count'] >= 3 ? 'text-crimson-500 font-semibold' : 'text-zinc-400' }}">
                {{ $todayCoverage['shift_2_count'] >= 3 ? 'Kuota Shift 2 PENUH (3/3)' : 'Sisa ' . (3 - $todayCoverage['shift_2_count']) . ' slot tersedia hari ini' }}
            </p>
        </div>

        <div class="p-5 rounded-2xl bg-charcoal-900 border border-charcoal-800">
            <div class="flex items-center justify-between">
                <span class="text-xs font-mono uppercase text-zinc-400 font-bold">Sedang OFF Hari Ini</span>
                <span class="text-[11px] font-mono text-zinc-400">{{ $todayCoverage['date'] }}</span>
            </div>
            <p class="mt-2 text-2xl font-extrabold text-white">{{ $todayCoverage['off_count'] }} <span class="text-sm text-zinc-400 font-normal">Orang</span></p>
            <p class="mt-1 text-xs text-zinc-400">Validasi aktif: maks 3 orang/shift/hari</p>
        </div>
    </div>

    {{-- Filter Bar & Table --}}
    <div class="rounded-2xl bg-charcoal-900 border border-charcoal-800 overflow-hidden">
        <div class="p-6 border-b border-charcoal-800 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-white">Daftar Seluruh Akun &amp; Crew ({{ $employees->count() }})</h2>
                <p class="text-xs text-zinc-400">Edit status aktif/nonaktif, shift, atau tanggal Start ON karyawan.</p>
            </div>

            <form method="GET" action="{{ route('admin.employees.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari nama / ID / email..."
                       class="px-3.5 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs text-white placeholder-zinc-500 focus:outline-none focus:border-crimson-500">
                <select name="role" class="px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs text-white">
                    <option value="">Semua Role</option>
                    <option value="karyawan" {{ $filters['role'] === 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                    <option value="admin" {{ $filters['role'] === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                <select name="status" class="px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs text-white">
                    <option value="">Semua Status</option>
                    <option value="active" {{ $filters['status'] === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ $filters['status'] === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                <select name="shift" class="px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs text-white">
                    <option value="">Semua Shift</option>
                    <option value="shift_1" {{ $filters['shift'] === 'shift_1' ? 'selected' : '' }}>Shift 1 (06:00–18:00)</option>
                    <option value="shift_2" {{ $filters['shift'] === 'shift_2' ? 'selected' : '' }}>Shift 2 (18:00–06:00)</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-lg bg-crimson-600 hover:bg-crimson-700 text-xs font-bold text-white">Filter</button>
                @if(array_filter($filters))
                    <a href="{{ route('admin.employees.index') }}" class="px-3 py-2 rounded-lg bg-charcoal-800 text-xs text-zinc-300 hover:text-white">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-charcoal-950 text-[11px] font-mono uppercase tracking-wider text-zinc-400 border-b border-charcoal-800">
                        <th class="px-6 py-3.5">Karyawan</th>
                        <th class="px-4 py-3.5">Role</th>
                        <th class="px-4 py-3.5">Grup &amp; Shift (12 Jam)</th>
                        <th class="px-4 py-3.5">Tanggal Start ON</th>
                        <th class="px-4 py-3.5">Status Akun</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-charcoal-800 text-sm">
                    @forelse($employees as $emp)
                        <tr class="hover:bg-charcoal-950/60 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="px-2 py-1 rounded bg-charcoal-800 border border-charcoal-700 text-[11px] font-mono font-bold text-white">
                                        {{ $emp->employee_code ?? 'USR' }}
                                    </span>
                                    <div>
                                        <p class="font-semibold text-white">{{ $emp->name }}</p>
                                        <p class="text-xs text-zinc-400">{{ $emp->email }} • {{ $emp->position ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                @if($emp->isAdmin())
                                    <span class="px-2.5 py-0.5 rounded-full bg-crimson-600 text-[11px] font-bold uppercase text-white">ADMIN</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-white text-obsidian text-[11px] font-bold uppercase">KARYAWAN</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 font-mono text-xs text-zinc-300">
                                @if($emp->isKaryawan())
                                    <span class="text-white font-semibold">{{ $emp->crew_group ?? '-' }}</span>
                                    <span class="block text-zinc-400">
                                        {{ $emp->shift_code === 'shift_2' ? 'Shift 2 (18:00 - 06:00)' : 'Shift 1 (06:00 - 18:00)' }}
                                    </span>
                                @else
                                    <span class="text-zinc-500">Koordinator</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 font-mono text-xs text-white">
                                {{ $emp->rotation_start_date ? $emp->rotation_start_date->format('d M Y') : '-' }}
                            </td>
                            <td class="px-4 py-4">
                                <form method="POST" action="{{ route('admin.employees.toggle-status', $emp) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="px-2.5 py-1 rounded-full text-xs font-bold border transition {{ $emp->is_active ? 'bg-crimson-600/20 border-crimson-500/60 text-crimson-500 hover:bg-crimson-600 hover:text-white' : 'bg-charcoal-800 border-charcoal-700 text-zinc-400 hover:text-white' }}">
                                        {{ $emp->is_active ? '● AKTIF' : '○ NONAKTIF' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    @if($emp->isKaryawan())
                                        <a href="{{ route('admin.employees.schedule', $emp) }}"
                                           class="px-2.5 py-1.5 rounded-lg bg-charcoal-800 hover:bg-charcoal-700 border border-charcoal-700 text-xs font-semibold text-white">
                                            Jadwal
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.employees.edit', $emp) }}"
                                       class="px-2.5 py-1.5 rounded-lg bg-charcoal-800 hover:bg-crimson-600 border border-charcoal-700 hover:border-crimson-500 text-xs font-semibold text-white transition">
                                        Edit
                                    </a>
                                    @if($emp->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.employees.destroy', $emp) }}" onsubmit="return confirm('Hapus karyawan {{ $emp->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-obsidian hover:bg-crimson-700 border border-charcoal-700 text-xs font-semibold text-zinc-300 hover:text-white transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-zinc-400">Tidak ada data karyawan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
