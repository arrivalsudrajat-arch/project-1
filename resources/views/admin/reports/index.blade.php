@extends('layouts.app')

@section('title', 'Ekspor Laporan Jadwal — CrewRot')
@section('page_title', 'Ekspor Laporan Jadwal & Rekap Tahunan')
@section('page_subtitle', 'Unduh jadwal rotasi harian (CSV/Excel), rekap persentase ON/OFF 1 tahun, atau cetak laporan PDF')

@section('content')
    {{-- Filter & Export Controls --}}
    <div class="p-6 rounded-2xl bg-charcoal-900 border border-charcoal-800 space-y-5">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="grid sm:grid-cols-4 gap-3 items-end">
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Tahun</label>
                <select name="year" class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-xs font-mono text-white">
                    @foreach([now()->year - 1, now()->year, now()->year + 1] as $y)
                        <option value="{{ $y }}" {{ $year === $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Bulan (Opsional)</label>
                <select name="month" class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-xs text-white">
                    <option value="">Setahun Penuh (Jan–Des)</option>
                    @foreach([1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'] as $mNum => $mName)
                        <option value="{{ $mNum }}" {{ $month === $mNum ? 'selected' : '' }}>{{ $mName }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Karyawan (Opsional)</label>
                <select name="user_id" class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-xs text-white">
                    <option value="">Semua Karyawan</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ $userId === $emp->id ? 'selected' : '' }}>{{ $emp->employee_code }} — {{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="py-2.5 px-4 rounded-lg bg-charcoal-800 hover:bg-charcoal-700 border border-charcoal-700 text-xs font-bold text-white transition">
                Terapkan Filter Preview
            </button>
        </form>

        <div class="pt-4 border-t border-charcoal-800 flex flex-wrap gap-3">
            <a href="{{ route('admin.reports.export-csv', ['year' => $year, 'month' => $month, 'user_id' => $userId]) }}"
               class="px-4 py-2.5 rounded-lg bg-crimson-600 hover:bg-crimson-700 text-xs font-bold text-white shadow-md transition">
                ⬇ Ekspor Jadwal Harian (CSV / Excel)
            </a>
            <a href="{{ route('admin.reports.export-summary-csv', ['year' => $year]) }}"
               class="px-4 py-2.5 rounded-lg bg-white hover:bg-zinc-200 text-obsidian text-xs font-extrabold transition">
                ⬇ Ekspor Rekap % ON/OFF {{ $year }} (CSV)
            </a>
            <a href="{{ route('admin.reports.print', ['year' => $year, 'month' => $month, 'user_id' => $userId]) }}" target="_blank"
               class="px-4 py-2.5 rounded-lg bg-charcoal-800 hover:bg-charcoal-700 border border-charcoal-700 text-xs font-semibold text-white transition">
                🖨 Buka Mode Cetak / PDF
            </a>
        </div>
    </div>

    {{-- Preview Table --}}
    <div class="rounded-2xl bg-charcoal-900 border border-charcoal-800 overflow-hidden">
        <div class="p-6 border-b border-charcoal-800 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-white">Preview Data Jadwal (Maks 60 baris pertama)</h2>
                <p class="text-xs text-zinc-400">Ekspor CSV akan mengunduh seluruh baris sesuai filter tahun/bulan/karyawan.</p>
            </div>
            <span class="text-xs font-mono text-zinc-400">{{ $previewRows->count() }} baris ditampilkan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-charcoal-950 text-[11px] font-mono uppercase text-zinc-400 border-b border-charcoal-800">
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-4 py-3">Karyawan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Shift &amp; Jam Kerja</th>
                        <th class="px-6 py-3">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-charcoal-800 text-xs">
                    @forelse($previewRows as $row)
                        <tr>
                            <td class="px-6 py-3 font-mono text-white">{{ $row->schedule_date->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">
                                <span class="font-mono text-crimson-500 font-bold mr-1.5">{{ $row->user?->employee_code }}</span>
                                <span class="text-white font-semibold">{{ $row->user?->name }}</span>
                            </td>
                            <td class="px-4 py-3">
                                @if($row->status === 'ON')
                                    <span class="px-2 py-0.5 rounded bg-crimson-600/20 text-crimson-500 font-bold">ON</span>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-charcoal-800 text-zinc-300">OFF</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono text-zinc-300">
                                {{ $row->shift_number ? "Shift {$row->shift_number} (" . \App\Services\RotationScheduleService::shiftHours($row->shift_number) . ')' : '-' }}
                            </td>
                            <td class="px-6 py-3 text-zinc-400">{{ $row->notes }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-zinc-400">Tidak ada jadwal untuk filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
