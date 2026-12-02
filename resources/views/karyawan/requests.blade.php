@extends('layouts.app')

@section('title', 'Pengajuan Tukar Shift & Cuti — CrewRot')
@section('page_title', 'Pengajuan Tukar Shift & Cuti')
@section('page_subtitle', 'Ajukan pertukaran shift 12 jam (06:00–18:00 ↔ 18:00–06:00) atau cuti/izin OFF ke Admin')

@section('content')
    @if ($errors->any())
        <div class="p-4 rounded-xl bg-crimson-600/15 border border-crimson-600/50 text-xs text-red-200 space-y-1">
            @foreach ($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid lg:grid-cols-2 gap-6">
        {{-- Form 1: Tukar Shift --}}
        <form method="POST" action="{{ route('karyawan.requests.shift-swap') }}"
              class="p-6 rounded-2xl bg-charcoal-900 border border-charcoal-800 space-y-4">
            @csrf
            <div>
                <span class="text-xs font-mono uppercase tracking-wider text-crimson-500 font-bold">Form 01</span>
                <h2 class="text-lg font-bold text-white mt-0.5">Ajukan Tukar Shift</h2>
                <p class="text-xs text-zinc-400">Pilih tanggal ketika Anda berstatus ON dan tentukan shift tujuan.</p>
            </div>

            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Tanggal Tukar Shift</label>
                    <input type="date" name="start_date" value="{{ old('start_date', now()->toDateString()) }}" required
                           class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Shift Tujuan</label>
                    <select name="target_shift" required
                            class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-xs">
                        <option value="1" {{ old('target_shift') == '1' ? 'selected' : '' }}>Shift 1 (06:00 – 18:00)</option>
                        <option value="2" {{ old('target_shift') == '2' ? 'selected' : '' }}>Shift 2 (18:00 – 06:00)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Rekan Tukar Shift (Opsional — untuk tukar 1-on-1)</label>
                <select name="target_user_id"
                        class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-xs">
                    <option value="">-- Tanpa rekan (cek kuota maks 3/shift) --</option>
                    @foreach($coworkers as $cw)
                        <option value="{{ $cw->id }}" {{ old('target_user_id') == $cw->id ? 'selected' : '' }}>
                            {{ $cw->employee_code }} • {{ $cw->name }} ({{ $cw->crew_group }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Alasan Tukar Shift</label>
                <textarea name="reason" rows="2" required placeholder="Contoh: Keperluan keluarga mendadak..."
                          class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-xs">{{ old('reason') }}</textarea>
            </div>

            <button type="submit" class="w-full py-2.5 rounded-lg bg-crimson-600 hover:bg-crimson-700 text-xs font-bold text-white transition">
                Kirim Pengajuan Tukar Shift
            </button>
        </form>

        {{-- Form 2: Pengajuan Cuti --}}
        <form method="POST" action="{{ route('karyawan.requests.leave') }}"
              class="p-6 rounded-2xl bg-charcoal-900 border border-charcoal-800 space-y-4">
            @csrf
            <div>
                <span class="text-xs font-mono uppercase tracking-wider text-white font-bold">Form 02</span>
                <h2 class="text-lg font-bold text-white mt-0.5">Ajukan Cuti / Izin OFF</h2>
                <p class="text-xs text-zinc-400">Jika disetujui Admin, tanggal tersebut otomatis berubah menjadi status OFF.</p>
            </div>

            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ old('start_date', now()->toDateString()) }}" required
                           class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ old('end_date', now()->toDateString()) }}" required
                           class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-xs font-mono">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Kategori</label>
                <select name="leave_category" required
                        class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-xs">
                    <option value="Cuti Tahunan">Cuti Tahunan</option>
                    <option value="Izin Khusus">Izin Khusus</option>
                    <option value="Sakit">Sakit</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Alasan / Keterangan</label>
                <textarea name="reason" rows="2" required placeholder="Jelaskan keperluan cuti/izin Anda..."
                          class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-xs">{{ old('reason') }}</textarea>
            </div>

            <button type="submit" class="w-full py-2.5 rounded-lg bg-white hover:bg-zinc-200 text-obsidian text-xs font-extrabold transition">
                Kirim Pengajuan Cuti
            </button>
        </form>
    </div>

    {{-- Request History --}}
    <div class="rounded-2xl bg-charcoal-900 border border-charcoal-800 overflow-hidden">
        <div class="p-6 border-b border-charcoal-800">
            <h2 class="text-base font-bold text-white">Riwayat Pengajuan Saya ({{ $requests->count() }})</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-charcoal-950 text-[11px] font-mono uppercase text-zinc-400 border-b border-charcoal-800">
                        <th class="px-6 py-3">Jenis</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Detail</th>
                        <th class="px-4 py-3">Alasan &amp; Catatan Admin</th>
                        <th class="px-6 py-3 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-charcoal-800 text-sm">
                    @forelse($requests as $req)
                        <tr>
                            <td class="px-6 py-3.5 font-semibold text-white">{{ $req->typeLabel() }}</td>
                            <td class="px-4 py-3.5 font-mono text-xs text-zinc-300">
                                {{ $req->start_date->format('d M Y') }}
                                @if($req->end_date && $req->end_date->ne($req->start_date))
                                    – {{ $req->end_date->format('d M Y') }}
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-xs text-zinc-300">
                                @if($req->request_type === 'shift_swap')
                                    Shift {{ $req->current_shift }} → <strong class="text-white">Shift {{ $req->target_shift }}</strong>
                                    @if($req->targetUser)
                                        <span class="block text-zinc-400">Dengan: {{ $req->targetUser->name }}</span>
                                    @endif
                                @else
                                    {{ $req->leave_category }}
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-xs text-zinc-300">
                                <p>{{ $req->reason }}</p>
                                @if($req->admin_notes)
                                    <p class="text-[11px] text-zinc-400 mt-1">Admin: {{ $req->admin_notes }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                @if($req->status === 'approved')
                                    <span class="px-2.5 py-1 rounded-full bg-white text-obsidian text-xs font-bold uppercase">Disetujui</span>
                                @elseif($req->status === 'rejected')
                                    <span class="px-2.5 py-1 rounded-full bg-crimson-600/20 border border-crimson-500 text-crimson-500 text-xs font-bold uppercase">Ditolak</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-charcoal-800 border border-charcoal-700 text-zinc-300 text-xs font-semibold uppercase">Menunggu</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-zinc-400">Belum ada pengajuan tukar shift atau cuti.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
