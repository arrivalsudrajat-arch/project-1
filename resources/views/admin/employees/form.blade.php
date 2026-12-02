@extends('layouts.app')

@section('title', ($isEdit ? 'Edit Karyawan' : 'Tambah Karyawan') . ' — CrewRot')
@section('page_title', $isEdit ? "Edit Data & Status: {$employee->name}" : 'Tambah Karyawan / Akun Baru')
@section('page_subtitle', 'Atur role, status aktif/nonaktif, shift 12 jam, dan tanggal Start ON dengan validasi kuota 3 orang/shift')

@section('header_actions')
    <a href="{{ route('admin.employees.index') }}"
       class="px-3.5 py-2 rounded-lg bg-charcoal-800 hover:bg-charcoal-700 border border-charcoal-700 text-xs font-semibold text-white">
        ← Kembali ke Daftar
    </a>
@endsection

@section('content')
    <div class="max-w-3xl mx-auto rounded-2xl bg-charcoal-900 border border-charcoal-800 p-8">
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-crimson-600/15 border border-crimson-600/50 text-xs text-red-200 space-y-1">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST"
              action="{{ $isEdit ? route('admin.employees.update', $employee) : route('admin.employees.store') }}"
              class="space-y-5">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $employee?->name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-sm focus:outline-none focus:border-crimson-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Kode Karyawan</label>
                    <input type="text" name="employee_code" value="{{ old('employee_code', $employee?->employee_code) }}"
                           placeholder="Otomatis jika kosong"
                           class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-sm font-mono focus:outline-none focus:border-crimson-500">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email', $employee?->email) }}" required
                           class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-sm focus:outline-none focus:border-crimson-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Jabatan / Posisi</label>
                    <input type="text" name="position" value="{{ old('position', $employee?->position) }}"
                           placeholder="Operator Lapangan"
                           class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-sm focus:outline-none focus:border-crimson-500">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Role</label>
                    <select id="roleSelect" name="role" onchange="toggleCrewConfig()"
                            class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-sm focus:outline-none focus:border-crimson-500">
                        <option value="karyawan" {{ old('role', $employee?->role ?? 'karyawan') === 'karyawan' ? 'selected' : '' }}>Karyawan Lapangan</option>
                        <option value="admin" {{ old('role', $employee?->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Status Karyawan</label>
                    <select name="is_active"
                            class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-sm focus:outline-none focus:border-crimson-500">
                        <option value="1" {{ (string) old('is_active', $employee?->is_active ?? true ? '1' : '0') === '1' ? 'selected' : '' }}>Aktif (Beroperasi)</option>
                        <option value="0" {{ (string) old('is_active', $employee?->is_active ?? true ? '1' : '0') === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>

            {{-- Crew Rotation & Shift Config --}}
            <div id="crewConfigPanel" class="p-5 rounded-xl bg-obsidian border border-charcoal-800 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-mono uppercase tracking-wider text-crimson-500 font-bold">Pengaturan Shift (12 Jam) &amp; Hari Pertama Masuk (Start ON)</span>
                    <span class="text-[11px] font-mono text-zinc-400">Validasi kuota: Maks 3 orang/shift</span>
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Tanggal Start ON (Hari Pertama Masuk)</label>
                        <input type="date" name="rotation_start_date"
                               value="{{ old('rotation_start_date', $employee?->rotation_start_date?->toDateString() ?? now()->startOfYear()->toDateString()) }}"
                               class="w-full px-3.5 py-2.5 rounded-lg bg-charcoal-900 border border-charcoal-700 text-white text-sm font-mono focus:outline-none focus:border-crimson-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Shift (12 Jam / Shift)</label>
                        <select name="shift_code"
                                class="w-full px-3.5 py-2.5 rounded-lg bg-charcoal-900 border border-charcoal-700 text-white text-sm focus:outline-none focus:border-crimson-500">
                            <option value="shift_1" {{ old('shift_code', $employee?->shift_code) === 'shift_1' ? 'selected' : '' }}>Shift 1 (06:00 – 18:00)</option>
                            <option value="shift_2" {{ old('shift_code', $employee?->shift_code) === 'shift_2' ? 'selected' : '' }}>Shift 2 (18:00 – 06:00)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Grup Rotasi</label>
                        <select name="crew_group"
                                class="w-full px-3.5 py-2.5 rounded-lg bg-charcoal-900 border border-charcoal-700 text-white text-sm focus:outline-none focus:border-crimson-500">
                            <option value="Group A" {{ old('crew_group', $employee?->crew_group) === 'Group A' ? 'selected' : '' }}>Group A</option>
                            <option value="Group B" {{ old('crew_group', $employee?->crew_group) === 'Group B' ? 'selected' : '' }}>Group B</option>
                            <option value="Group C" {{ old('crew_group', $employee?->crew_group) === 'Group C' ? 'selected' : '' }}>Group C</option>
                        </select>
                    </div>
                </div>

                @if($isEdit)
                    <label class="inline-flex items-center gap-2 text-xs text-zinc-300 cursor-pointer">
                        <input type="checkbox" name="regenerate_schedule" value="1" checked class="rounded bg-charcoal-900 border-charcoal-700 text-crimson-600">
                        <span>Generate ulang jadwal 4W ON / 2W OFF 1 tahun berdasarkan Tanggal Start ON &amp; Shift di atas (dengan validasi kuota 3 orang/shift)</span>
                    </label>
                @endif
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">
                        Password {{ $isEdit ? '(Kosongkan jika tidak diubah)' : '' }}
                    </label>
                    <input type="password" name="password" {{ $isEdit ? '' : 'required' }} minlength="8"
                           class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-sm focus:outline-none focus:border-crimson-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" {{ $isEdit ? '' : 'required' }} minlength="8"
                           class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-sm focus:outline-none focus:border-crimson-500">
                </div>
            </div>

            <div class="pt-2 flex items-center justify-end gap-3">
                <a href="{{ route('admin.employees.index') }}" class="px-4 py-2.5 rounded-lg bg-charcoal-800 text-xs font-semibold text-zinc-300 hover:text-white">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-lg bg-crimson-600 hover:bg-crimson-700 text-xs font-bold text-white shadow-lg shadow-crimson-600/25 transition">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Karyawan Baru' }}
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function toggleCrewConfig() {
        const role = document.getElementById('roleSelect')?.value;
        const panel = document.getElementById('crewConfigPanel');
        if (panel) panel.style.display = role === 'admin' ? 'none' : 'block';
    }
    toggleCrewConfig();
</script>
@endpush
