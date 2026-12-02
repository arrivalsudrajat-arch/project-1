@extends('layouts.app')

@section('title', "Jadwal {$employee->name} — CrewRot")
@section('page_title', "Jadwal & Persentase 1 Tahun: {$employee->name}")
@section('page_subtitle', "{$employee->employee_code} • {$employee->crew_group} • " . ($employee->shift_code === 'shift_2' ? 'Shift 2 (Malam)' : 'Shift 1 (Pagi)') . " • Tahun {$year}")

@section('header_actions')
    <a href="{{ route('admin.dashboard', ['year' => $year]) }}"
       class="px-3.5 py-2 rounded-lg bg-charcoal-800 hover:bg-charcoal-700 border border-charcoal-700 text-xs font-semibold text-white transition">
        ← Kembali ke Dashboard Admin
    </a>
@endsection

@section('content')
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
            <p class="text-xs font-mono uppercase text-zinc-400">Total Hari Terjadwal</p>
            <p class="mt-2 text-3xl font-extrabold text-white">{{ $summary['total_days'] }}</p>
            <p class="mt-1 text-xs text-zinc-400">Siklus 42 Hari (4W ON / 2W OFF)</p>
        </div>
        <div class="p-5 rounded-2xl bg-charcoal-900 border border-charcoal-800">
            <p class="text-xs font-mono uppercase text-zinc-400">Status Hari Ini</p>
            <p class="mt-2 text-2xl font-extrabold {{ $summary['today_status'] === 'ON' ? 'text-crimson-500' : 'text-white' }}">
                {{ $summary['today_status'] }}
            </p>
            <p class="mt-1 text-xs text-zinc-400">
                {{ $summary['today_cycle_week'] ? "Minggu ke-{$summary['today_cycle_week']} dalam siklus" : 'Tidak terjadwal' }}
            </p>
        </div>
    </div>

    <div class="rounded-2xl bg-charcoal-900 border border-charcoal-800 p-6 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-white">Kalender Rotasi ON &amp; OFF 12 Bulan ({{ $year }})</h2>
                <p class="text-xs text-zinc-400">Merah = Hari ON (Shift Lapangan) • Charcoal = Hari OFF (Istirahat)</p>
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
                            <div title="{{ $day['date'] }} — {{ $day['status'] }} {{ $day['shift_number'] ? '(Shift '.$day['shift_number'].')' : '' }}"
                                 class="h-7 rounded text-[11px] font-mono flex items-center justify-center {{ $day['status'] === 'ON' ? 'bg-crimson-600 text-white font-bold' : 'bg-charcoal-800 text-zinc-400' }}">
                                {{ $day['day'] }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
