<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk — CrewRot')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        obsidian: '#09090B',
                        charcoal: {
                            950: '#111113',
                            900: '#18181B',
                            800: '#27272A',
                            700: '#3F3F46',
                        },
                        crimson: {
                            500: '#EF4444',
                            600: '#DC2626',
                            700: '#B91C1C',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #09090B; color: #FFFFFF; }
        .industrial-grid {
            background-image: linear-gradient(to right, rgba(255,255,255,0.03) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 28px 28px;
        }
    </style>
</head>
<body class="min-h-screen bg-obsidian text-white font-sans antialiased industrial-grid flex flex-col">
    <div class="flex-1 grid lg:grid-cols-12">
        {{-- Left Brand & Rotation Info Panel --}}
        <div class="lg:col-span-5 bg-charcoal-900 border-b lg:border-b-0 lg:border-r border-charcoal-800 p-8 lg:p-12 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-crimson-600/15 blur-3xl pointer-events-none"></div>

            <div>
                <div class="flex items-center justify-between mb-10">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-crimson-600 flex items-center justify-center shadow-lg shadow-crimson-600/30">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-xl font-extrabold tracking-tight text-white">CREW<span class="text-crimson-500">ROT</span></span>
                            <p class="text-[11px] font-mono uppercase tracking-widest text-zinc-400">Operations Portal</p>
                        </div>
                    </div>
                    <a href="{{ route('mockup') }}" class="px-3 py-1.5 rounded-lg bg-charcoal-800 hover:bg-charcoal-700 border border-charcoal-700 text-xs font-semibold text-white transition">
                        Lihat UI Mockup
                    </a>
                </div>

                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-crimson-600/15 border border-crimson-600/40 text-crimson-500 text-xs font-semibold mb-4">
                    <span class="w-2 h-2 rounded-full bg-crimson-500 animate-pulse"></span>
                    Sistem Rotasi Crew Lapangan
                </span>

                <h2 class="text-3xl lg:text-4xl font-extrabold tracking-tight text-white leading-tight">
                    Kendalikan Jadwal <span class="text-crimson-500">ON &amp; OFF</span> Crew Lapangan Secara Presisi.
                </h2>
                <p class="mt-4 text-sm text-zinc-400 leading-relaxed">
                    Platform monitoring rotasi pekerja lapangan dengan pola 4 minggu ON dan 2 minggu OFF,
                    pembagian 2 shift harian, serta analitik persentase kerja tahunan per karyawan.
                </p>

                <div class="mt-8 grid grid-cols-2 gap-3">
                    <div class="p-4 rounded-xl bg-charcoal-950 border border-charcoal-800">
                        <p class="text-xs font-mono uppercase text-zinc-400">Siklus Rotasi</p>
                        <p class="mt-1 text-lg font-bold text-white">4W ON / 2W OFF</p>
                        <p class="text-[11px] text-crimson-500 font-semibold mt-0.5">66.7% ON • 33.3% OFF</p>
                    </div>
                    <div class="p-4 rounded-xl bg-charcoal-950 border border-charcoal-800">
                        <p class="text-xs font-mono uppercase text-zinc-400">Kapasitas Harian</p>
                        <p class="mt-1 text-lg font-bold text-white">2 Shift × 3 Crew</p>
                        <p class="text-[11px] text-zinc-400 mt-0.5">6 Personel Aktif / Hari</p>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-charcoal-800 flex items-center justify-between text-xs text-zinc-400">
                <span>Role: <strong class="text-white">Admin</strong> &amp; <strong class="text-white">Karyawan</strong></span>
                <span class="font-mono text-zinc-500">Palette: #DC2626 • #09090B • #18181B • #FFFFFF</span>
            </div>
        </div>

        {{-- Right Auth Form Panel --}}
        <div class="lg:col-span-7 flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-md">
                @yield('content')
            </div>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
