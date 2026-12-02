@extends('layouts.app')

@section('title', 'Persetujuan Tukar Shift & Cuti — CrewRot')
@section('page_title', 'Persetujuan Tukar Shift & Pengajuan Cuti')
@section('page_subtitle', 'Validasi kuota 3 orang/shift otomatis dijalankan saat Admin menyetujui pertukaran shift')

@section('content')
    @if ($errors->any())
        <div class="p-4 rounded-xl bg-crimson-600/15 border border-crimson-600/50 text-xs text-red-200 space-y-1">
            @foreach ($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid sm:grid-cols-3 gap-4">
        <div class="p-5 rounded-2xl bg-charcoal-900 border border-crimson-600/50">
            <p class="text-xs font-mono uppercase text-crimson-500">Menunggu Persetujuan</p>
            <p class="mt-1 text-3xl font-extrabold text-white">{{ $counts['pending'] }}</p>
        </div>
        <div class="p-5 rounded-2xl bg-charcoal-900 border border-charcoal-800">
            <p class="text-xs font-mono uppercase text-zinc-400">Disetujui</p>
            <p class="mt-1 text-3xl font-extrabold text-white">{{ $counts['approved'] }}</p>
        </div>
        <div class="p-5 rounded-2xl bg-charcoal-900 border border-charcoal-800">
            <p class="text-xs font-mono uppercase text-zinc-400">Ditolak</p>
            <p class="mt-1 text-3xl font-extrabold text-white">{{ $counts['rejected'] }}</p>
        </div>
    </div>

    <div class="rounded-2xl bg-charcoal-900 border border-charcoal-800 overflow-hidden">
        <div class="p-6 border-b border-charcoal-800 flex flex-wrap items-center justify-between gap-4">
            <h2 class="text-base font-bold text-white">Daftar Pengajuan Crew</h2>
            <form method="GET" action="{{ route('admin.requests.index') }}" class="flex flex-wrap gap-2">
                <select name="type" class="px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs text-white">
                    <option value="">Semua Jenis</option>
                    <option value="shift_swap" {{ $typeFilter === 'shift_swap' ? 'selected' : '' }}>Tukar Shift</option>
                    <option value="leave" {{ $typeFilter === 'leave' ? 'selected' : '' }}>Pengajuan Cuti</option>
                </select>
                <select name="status" class="px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs text-white">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ $statusFilter === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ $statusFilter === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ $statusFilter === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-lg bg-crimson-600 text-xs font-bold text-white">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-charcoal-950 text-[11px] font-mono uppercase text-zinc-400 border-b border-charcoal-800">
                        <th class="px-6 py-3.5">Pemohon</th>
                        <th class="px-4 py-3.5">Jenis &amp; Tanggal</th>
                        <th class="px-4 py-3.5">Detail &amp; Alasan</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Keputusan Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-charcoal-800 text-sm">
                    @forelse($requests as $req)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-white">{{ $req->user->name }}</p>
                                <p class="text-xs font-mono text-zinc-400">{{ $req->user->employee_code }} • {{ $req->user->crew_group }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <span class="px-2 py-0.5 rounded bg-charcoal-800 text-xs font-bold text-white">{{ $req->typeLabel() }}</span>
                                <p class="text-xs font-mono text-zinc-300 mt-1">
                                    {{ $req->start_date->format('d M Y') }}
                                    @if($req->end_date && $req->end_date->ne($req->start_date))
                                        – {{ $req->end_date->format('d M Y') }}
                                    @endif
                                </p>
                            </td>
                            <td class="px-4 py-4 text-xs text-zinc-300 max-w-md">
                                @if($req->request_type === 'shift_swap')
                                    <p class="font-mono text-white">
                                        Shift {{ $req->current_shift }} → Shift {{ $req->target_shift }}
                                        @if($req->targetUser)
                                            (Tukar 1-on-1 dengan {{ $req->targetUser->name }})
                                        @endif
                                    </p>
                                @else
                                    <p class="font-semibold text-white">{{ $req->leave_category }}</p>
                                @endif
                                <p class="text-zinc-400 mt-0.5">{{ $req->reason }}</p>
                                @if($req->admin_notes)
                                    <p class="text-[11px] text-zinc-400 mt-1">Catatan: {{ $req->admin_notes }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                @if($req->status === 'approved')
                                    <span class="px-2.5 py-1 rounded-full bg-white text-obsidian text-xs font-bold uppercase">Approved</span>
                                @elseif($req->status === 'rejected')
                                    <span class="px-2.5 py-1 rounded-full bg-crimson-600/20 border border-crimson-500 text-crimson-500 text-xs font-bold uppercase">Rejected</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-charcoal-800 border border-charcoal-700 text-zinc-300 text-xs font-semibold uppercase">Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($req->isPending())
                                    <div class="inline-flex flex-col sm:flex-row gap-2 justify-end">
                                        <form method="POST" action="{{ route('admin.requests.approve', $req) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-crimson-600 hover:bg-crimson-700 text-xs font-bold text-white">
                                                Setujui
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.requests.reject', $req) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-charcoal-800 hover:bg-charcoal-700 border border-charcoal-700 text-xs font-semibold text-zinc-200">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs font-mono text-zinc-500">{{ $req->reviewed_at?->format('d M H:i') }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-zinc-400">Belum ada pengajuan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
