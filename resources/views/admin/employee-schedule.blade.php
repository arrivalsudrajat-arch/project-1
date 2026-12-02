@extends('layouts.app')

@section('title', "Jadwal {$employee->name} — CrewRot")
@section('page_title', "Jadwal & Persentase 1 Tahun: {$employee->name}")
@section('page_subtitle', "{$employee->employee_code} • {$employee->crew_group} • " . ($employee->shift_code === 'shift_2' ? 'Shift 2 (18:00–06:00)' : 'Shift 1 (06:00–18:00)') . " • Tahun {$year}")

@section('header_actions')
    <a href="{{ route('admin.employees.edit', $employee) }}"
       class="px-3.5 py-2 rounded-lg bg-crimson-600 hover:bg-crimson-700 text-xs font-bold text-white transition">
        Edit Profil &amp; Status
    </a>
    <a href="{{ route('admin.dashboard', ['year' => $year]) }}"
       class="px-3.5 py-2 rounded-lg bg-charcoal-800 hover:bg-charcoal-700 border border-charcoal-700 text-xs font-semibold text-white transition">
        ← Dashboard Admin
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

    <div class="grid sm:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-charcoal-900 border border-crimson-600/50">
            <p class="text-xs font-mono uppercase text-crimson-500">Persentase ON ({{ $year }})</p>
            <p class="mt-2 text-3xl font-extrabold text-white">{{ $summary['on_percent'] }}%</p>
            <p class="mt-1 text-xs text-zinc-400">{{ $summary['on_days'] }} Hari Kerja Lapangan</p>
        </div>
        <div class="p-5 rounded-2xl bg-charcoal-900 border border-charcoal-800">
            <p class="text-xs font-mono uppercase text-zinc-400">Persentase OFF ({{ $year }})</p>
            <p class="mt-2 text-3xl font-extrabold text-white">{{ $summary['off_percent'] }}%</p>
            <p class="mt-1 text-xs text-zinc-400">{{ $summary['off_days'] }} Hari Istirahat</p>
        </div>
        <div class="p-5 rounded-2xl bg-charcoal-900 border border-charcoal-800">
            <p class="text-xs font-mono uppercase text-zinc-400">Tanggal Start ON</p>
            <p class="mt-2 text-xl font-extrabold font-mono text-white">
                {{ $employee->rotation_start_date ? $employee->rotation_start_date->format('d M Y') : '-' }}
            </p>
            <p class="mt-1 text-xs text-zinc-400">Hari pertama karyawan masuk ON</p>
        </div>
        <div class="p-5 rounded-2xl bg-charcoal-900 border border-charcoal-800">
            <p class="text-xs font-mono uppercase text-zinc-400">Status Akun &amp; Hari Ini</p>
            <p class="mt-2 text-2xl font-extrabold {{ $summary['today_status'] === 'ON' ? 'text-crimson-500' : 'text-white' }}">
                {{ $summary['today_status'] }}
            </p>
            <p class="mt-1 text-xs text-zinc-400">
                Akun: <strong class="text-white">{{ $employee->is_active ? 'Aktif' : 'Nonaktif' }}</strong>
            </p>
        </div>
    </div>

    {{-- Admin Schedule Controls: Edit Start ON Date & Single-Day Quota Override --}}
    <div class="grid lg:grid-cols-2 gap-6">
        <form method="POST" action="{{ route('admin.employees.start-date', $employee) }}"
              class="p-6 rounded-2xl bg-charcoal-900 border border-charcoal-800 space-y-4">
            @csrf
            @method('PATCH')
            <input type="hidden" name="year" value="{{ $year }}">
            <div>
                <h2 class="text-sm font-bold text-white uppercase tracking-wider">Atur Hari Pertama Masuk (Start ON)</h2>
                <p class="text-xs text-zinc-400 mt-0.5">Mengubah tanggal Start ON akan menghitung ulang siklus 4W ON / 2W OFF dengan validasi kuota maks 3 orang/shift.</p>
            </div>
            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-zinc-300 mb-1">Tanggal Start ON</label>
                    <input type="date" name="rotation_start_date" required
                           value="{{ old('rotation_start_date', $employee->rotation_start_date?->toDateString() ?? now()->startOfYear()->toDateString()) }}"
                           class="w-full px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs font-mono text-white">
                </div>
                <div>
                    <label class="block text-xs text-zinc-300 mb-1">Shift (12 Jam)</label>
                    <select name="shift_code" class="w-full px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs text-white">
                        <option value="shift_1" {{ old('shift_code', $employee->shift_code) === 'shift_1' ? 'selected' : '' }}>Shift 1 (06:00 – 18:00)</option>
                        <option value="shift_2" {{ old('shift_code', $employee->shift_code) === 'shift_2' ? 'selected' : '' }}>Shift 2 (18:00 – 06:00)</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="px-4 py-2 rounded-lg bg-crimson-600 hover:bg-crimson-700 text-xs font-bold text-white transition">
                Simpan Start ON &amp; Regenerate Jadwal
            </button>
        </form>

        <form method="POST" action="{{ route('admin.employees.schedule-day', $employee) }}"
              class="p-6 rounded-2xl bg-charcoal-900 border border-charcoal-800 space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <h2 class="text-sm font-bold text-white uppercase tracking-wider">Edit Jadwal Tanggal Tertentu (Validasi Kuota 3/Shift)</h2>
                <p class="text-xs text-zinc-400 mt-0.5">Klik tanggal di kalender bawah untuk memilih cepat, lalu ubah ON/OFF atau Shift.</p>
            </div>
            <div class="grid sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs text-zinc-300 mb-1">Tanggal</label>
                    <input id="overrideDateInput" type="date" name="schedule_date" required value="{{ old('schedule_date', now()->toDateString()) }}"
                           class="w-full px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs font-mono text-white">
                </div>
                <div>
                    <label class="block text-xs text-zinc-300 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs text-white">
                        <option value="ON">ON (Masuk Kerja)</option>
                        <option value="OFF">OFF (Istirahat)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-zinc-300 mb-1">Shift (jika ON)</label>
                    <select name="shift_number" class="w-full px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs text-white">
                        <option value="1">Shift 1 (06:00–18:00)</option>
                        <option value="2">Shift 2 (18:00–06:00)</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="px-4 py-2 rounded-lg bg-white hover:bg-zinc-200 text-obsidian text-xs font-extrabold transition">
                Terapkan Perubahan Harian
            </button>
        </form>
    </div>

    <div class="rounded-2xl bg-charcoal-900 border border-charcoal-800 p-6 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-white">Kalender Rotasi ON &amp; OFF 12 Bulan ({{ $year }})</h2>
                <p class="text-xs text-zinc-400">Merah = Hari ON • Charcoal = Hari OFF • Klik tanggal untuk edit cepat</p>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-crimson-600"></span> ON</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-charcoal-800 border border-charcoal-600"></span> OFF</span>
            </div>
        </div>

        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach($calendar as $month)
                <div class="p-4 rounded-xl bg-obsidian border border-charcoal-800">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-bold text-white">{{ $month['name'] }}</h3>
                        <span class="text-[11px] font-mono text-zinc-400">
                            <span class="text-crimson-500 font-bold">{{ $month['on_days'] }} ON</span> / {{ $month['off_days'] }} OFF
                        </span>
                    </div>
                    <div class="grid grid-cols-7 gap-1">
                        @foreach($month['days'] as $day)
                            <button type="button"
                                    onclick="document.getElementById('overrideDateInput').value='{{ $day['date'] }}'"
                                    title="{{ $day['date'] }} — {{ $day['status'] }} {{ $day['shift_number'] ? '(Shift '.$day['shift_number'].')' : '' }}"
                                    class="h-7 rounded text-[11px] font-mono flex items-center justify-center transition hover:ring-1 hover:ring-white {{ $day['status'] === 'ON' ? 'bg-crimson-600 text-white font-bold' : 'bg-charcoal-800 text-zinc-400' }}">
                                {{ $day['day'] }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
