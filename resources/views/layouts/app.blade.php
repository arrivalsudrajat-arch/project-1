<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CrewRot — Rotasi Crew Lapangan')</title>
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
                            600: '#52525B',
                        },
                        crimson: {
                            500: '#EF4444',
                            600: '#DC2626',
                            700: '#B91C1C',
                            900: '#7F1D1D',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #09090B;
            color: #FFFFFF;
        }
        .industrial-grid {
            background-image: linear-gradient(to right, rgba(255,255,255,0.03) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 32px 32px;
        }
    </style>
    @stack('head')
</head>
<body class="min-h-screen bg-obsidian text-white font-sans antialiased">
<div class="min-h-screen flex flex-col lg:flex-row">
    {{-- Sidebar --}}
    <aside class="w-full lg:w-72 bg-charcoal-900 border-b lg:border-b-0 lg:border-r border-charcoal-800 flex flex-col justify-between shrink-0">
        <div>
            {{-- Brand --}}
            <div class="px-6 py-5 border-b border-charcoal-800 flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-lg bg-crimson-600 flex items-center justify-center shadow-lg shadow-crimson-900/40 border border-crimson-500/40">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-lg font-extrabold tracking-tight text-white">CREW<span class="text-crimson-500">ROT</span></span>
                        <p class="text-[11px] uppercase tracking-widest text-zinc-400">Field Crew System</p>
                    </div>
                </a>
                <span class="px-2 py-0.5 text-[10px] font-mono uppercase rounded bg-charcoal-800 text-zinc-300 border border-charcoal-700">
                    Sprint 2
                </span>
            </div>

            {{-- User Role Badge --}}
            @auth
                <div class="px-6 py-4 border-b border-charcoal-800 bg-charcoal-950/60">
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs font-mono text-zinc-400 truncate">{{ auth()->user()->employee_code ?? auth()->user()->email }}</p>
                        </div>
                        @if(auth()->user()->isAdmin())
                            <span class="px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider rounded-full bg-crimson-600 text-white shadow-sm">
                                ADMIN
                            </span>
                        @else
                            <span class="px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider rounded-full bg-white text-obsidian">
                                KARYAWAN
                            </span>
                        @endif
                    </div>
                    @if(auth()->user()->crew_group || auth()->user()->shift_code)
                        <div class="mt-2.5 flex items-center gap-2 text-[11px] font-mono text-zinc-300">
                            @if(auth()->user()->crew_group)
                                <span class="px-2 py-0.5 rounded bg-charcoal-800 border border-charcoal-700">{{ auth()->user()->crew_group }}</span>
                            @endif
                            @if(auth()->user()->shift_code)
                                <span class="px-2 py-0.5 rounded bg-charcoal-800 border border-charcoal-700">
                                    {{ auth()->user()->shift_code === 'shift_1' ? 'Shift 1 (06:00–18:00)' : 'Shift 2 (18:00–06:00)' }}
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            @endauth

            {{-- Navigation --}}
            <nav class="p-4 space-y-1.5">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-crimson-600 text-white shadow-md shadow-crimson-950/50' : 'text-zinc-300 hover:bg-charcoal-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                            </svg>
                            <span>Dashboard Admin</span>
                        </a>

                        <a href="{{ route('admin.employees.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.employees.*') ? 'bg-crimson-600 text-white shadow-md shadow-crimson-950/50' : 'text-zinc-300 hover:bg-charcoal-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>CRUD Karyawan &amp; Status</span>
                        </a>

                        <a href="{{ route('admin.requests.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.requests.*') ? 'bg-crimson-600 text-white shadow-md shadow-crimson-950/50' : 'text-zinc-300 hover:bg-charcoal-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                            </svg>
                            <span>Tukar Shift &amp; Cuti (Admin)</span>
                        </a>

                        <a href="{{ route('admin.reports.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.reports.*') ? 'bg-crimson-600 text-white shadow-md shadow-crimson-950/50' : 'text-zinc-300 hover:bg-charcoal-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Ekspor Laporan Jadwal</span>
                        </a>
                    @endif

                    <a href="{{ route('karyawan.dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('karyawan.dashboard') ? 'bg-crimson-600 text-white shadow-md shadow-crimson-950/50' : 'text-zinc-300 hover:bg-charcoal-800 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                        </svg>
                        <span>Persentase ON / OFF (1 Tahun)</span>
                    </a>

                    <a href="{{ route('karyawan.requests.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('karyawan.requests.*') ? 'bg-crimson-600 text-white shadow-md shadow-crimson-950/50' : 'text-zinc-300 hover:bg-charcoal-800 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Ajukan Tukar Shift / Cuti</span>
                    </a>
                @endauth

                <a href="{{ route('mockup') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('mockup') ? 'bg-crimson-600 text-white shadow-md shadow-crimson-950/50' : 'text-zinc-300 hover:bg-charcoal-800 hover:text-white' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm0 8a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zm12 0a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                    </svg>
                    <span>UI/UX Mockup &amp; Theme</span>
                </a>
            </nav>
        </div>

        {{-- Rotation Standard Spec + Logout --}}
        <div class="p-4 border-t border-charcoal-800 space-y-3">
            <div class="p-3.5 rounded-lg bg-charcoal-950 border border-charcoal-800">
                <p class="text-[11px] font-bold uppercase tracking-wider text-crimson-500 mb-1.5">Standar Rotasi Crew</p>
                <ul class="text-xs text-zinc-300 space-y-1 font-mono">
                    <li class="flex justify-between"><span>Siklus ON:</span><span class="text-white font-semibold">4 Minggu (28h)</span></li>
                    <li class="flex justify-between"><span>Siklus OFF:</span><span class="text-white font-semibold">2 Minggu (14h)</span></li>
                    <li class="flex justify-between"><span>Shift 1 (12j):</span><span class="text-white font-semibold">06:00 – 18:00</span></li>
                    <li class="flex justify-between"><span>Shift 2 (12j):</span><span class="text-white font-semibold">18:00 – 06:00</span></li>
                    <li class="flex justify-between"><span>Kuota / Shift:</span><span class="text-white font-semibold">Maks 3 Orang</span></li>
                </ul>
            </div>

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-charcoal-800 hover:bg-crimson-600 text-zinc-200 hover:text-white border border-charcoal-700 hover:border-crimson-500 text-sm font-semibold transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar (Logout)</span>
                    </button>
                </form>
            @endauth
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col min-w-0 industrial-grid">
        <header class="px-6 py-4 bg-charcoal-900/80 backdrop-blur border-b border-charcoal-800 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">@yield('page_title', 'Dashboard')</h1>
                <p class="text-xs text-zinc-400">@yield('page_subtitle', 'Monitoring rotasi crew pekerja lapangan')</p>
            </div>
            <div class="flex items-center gap-3">
                @yield('header_actions')
            </div>
        </header>

        <main class="flex-1 p-6 space-y-6">
            @if (session('status'))
                <div class="px-4 py-3 rounded-lg bg-charcoal-900 border-l-4 border-crimson-600 text-sm text-white flex items-center justify-between shadow-lg">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-crimson-500"></span>
                        <span>{{ session('status') }}</span>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
