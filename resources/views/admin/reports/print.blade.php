<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Jadwal CrewRot — Tahun {{ $year }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111; margin: 24px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #DC2626; padding-bottom: 12px; margin-bottom: 20px; }
        .badge { background: #DC2626; color: #fff; padding: 4px 10px; font-weight: bold; font-size: 12px; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; font-size: 12px; }
        th, td { border: 1px solid #d4d4d8; padding: 6px 8px; text-align: left; }
        th { background: #18181B; color: #fff; }
        .btn-print { background: #DC2626; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; font-weight: bold; cursor: pointer; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1 style="margin: 0; font-size: 20px;">CREWROT — Laporan Jadwal &amp; Persentase ON/OFF Crew Lapangan</h1>
            <p style="margin: 4px 0 0; font-size: 12px; color: #52525B;">
                Tahun {{ $year }} {{ $month ? "• Bulan {$month}" : '• Setahun Penuh' }} • Shift 1 (06:00–18:00) &amp; Shift 2 (18:00–06:00) • Maks 3 Orang/Shift
            </p>
        </div>
        <div class="no-print">
            <button class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
    </div>

    <h2 style="font-size: 15px; margin-bottom: 8px;">1. Rekap Persentase ON &amp; OFF Tahunan ({{ $year }})</h2>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Karyawan</th>
                <th>Grup</th>
                <th>Shift Utama</th>
                <th>Start ON</th>
                <th>Status Akun</th>
                <th>Hari ON</th>
                <th>Hari OFF</th>
                <th>% ON</th>
                <th>% OFF</th>
            </tr>
        </thead>
        <tbody>
            @foreach($summaries as $item)
                @php $emp = $item['user']; @endphp
                <tr>
                    <td>{{ $emp->employee_code }}</td>
                    <td>{{ $emp->name }}</td>
                    <td>{{ $emp->crew_group ?? '-' }}</td>
                    <td>{{ \App\Services\RotationScheduleService::shiftLabel($emp->shift_code) }}</td>
                    <td>{{ $emp->rotation_start_date?->toDateString() ?? '-' }}</td>
                    <td>{{ $emp->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td>{{ $item['on_days'] }}</td>
                    <td>{{ $item['off_days'] }}</td>
                    <td><strong>{{ $item['on_percent'] }}%</strong></td>
                    <td>{{ $item['off_percent'] }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2 style="font-size: 15px; margin-bottom: 8px;">2. Detail Jadwal Harian (Maks 250 baris)</h2>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kode</th>
                <th>Nama Karyawan</th>
                <th>Status</th>
                <th>Shift &amp; Jam Kerja</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($schedules as $row)
                <tr>
                    <td>{{ $row->schedule_date->toDateString() }}</td>
                    <td>{{ $row->user?->employee_code }}</td>
                    <td>{{ $row->user?->name }}</td>
                    <td><strong>{{ $row->status }}</strong></td>
                    <td>{{ $row->shift_number ? "Shift {$row->shift_number} (" . \App\Services\RotationScheduleService::shiftHours($row->shift_number) . ')' : '-' }}</td>
                    <td>{{ $row->notes }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
