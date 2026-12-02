<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UI/UX Mockup &amp; Design System — CrewRot</title>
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
            background-size: 32px 32px;
        }
    </style>
</head>
<body class="min-h-screen bg-obsidian text-white font-sans antialiased industrial-grid">
    {{-- Top Navbar --}}
    <header class="sticky top-0 z-30 bg-charcoal-900/90 backdrop-blur border-b border-charcoal-800">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-crimson-600 flex items-center justify-center font-extrabold text-white">CR</div>
                <div>
                    <h1 class="text-base font-extrabold tracking-tight">CREW<span class="text-crimson-500">ROT</span> — UI/UX Mockup &amp; Design System</h1>
                    <p class="text-[11px] font-mono text-zinc-400">Sprint 1 Blueprint • Merah • Hitam • Abu-abu Charcoal • Putih</p>
                </div>
            </div>
            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg bg-crimson-600 hover:bg-crimson-700 text-xs font-bold text-white transition">
                        Kembali ke Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-charcoal-800 hover:bg-charcoal-700 border border-charcoal-700 text-xs font-semibold text-white transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-crimson-600 hover:bg-crimson-700 text-xs font-bold text-white transition">
                        Register
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8 space-y-10">
        {{-- Section 1: Color Palette & Tokens --}}
        <section class="bg-charcoal-900 border border-charcoal-800 rounded-2xl p-6">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div>
                    <span class="text-xs font-mono uppercase tracking-widest text-crimson-500 font-semibold">01 / Design Tokens</span>
                    <h2 class="text-xl font-bold text-white mt-0.5">Palet Warna Resmi Aplikasi</h2>
                </div>
                <span class="px-3 py-1 rounded-full bg-charcoal-800 border border-charcoal-700 text-xs font-mono text-zinc-300">
                    High-Contrast Industrial Dark Mode
                </span>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="rounded-xl overflow-hidden border border-charcoal-800 bg-obsidian">
                    <div class="h-24 bg-[#DC2626] flex items-end p-3">
                        <span class="px-2 py-0.5 rounded bg-black/50 text-[11px] font-mono text-white">#DC2626 / #EF4444</span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm font-bold text-white">Merah (Crimson)</h3>
                        <p class="text-xs text-zinc-400 mt-1">CTA utama, badge status <strong class="text-white">ON</strong>, highlight aktif, grafik kerja.</p>
                    </div>
                </div>

                <div class="rounded-xl overflow-hidden border border-charcoal-800 bg-obsidian">
                    <div class="h-24 bg-[#09090B] border-b border-charcoal-800 flex items-end p-3">
                        <span class="px-2 py-0.5 rounded bg-charcoal-800 text-[11px] font-mono text-white">#09090B</span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm font-bold text-white">Hitam (Obsidian)</h3>
                        <p class="text-xs text-zinc-400 mt-1">Background utama kanvas, input fields, dan kontainer gelap.</p>
                    </div>
                </div>

                <div class="rounded-xl overflow-hidden border border-charcoal-800 bg-obsidian">
                    <div class="h-24 bg-[#18181B] border-b border-charcoal-700 flex items-end justify-between p-3">
                        <span class="px-2 py-0.5 rounded bg-black/60 text-[11px] font-mono text-white">#18181B</span>
                        <span class="px-2 py-0.5 rounded bg-[#27272A] text-[11px] font-mono text-zinc-200">#27272A</span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm font-bold text-white">Abu-abu Charcoal</h3>
                        <p class="text-xs text-zinc-400 mt-1">Surface card, sidebar, tabel, border, dan indikator <strong class="text-white">OFF</strong>.</p>
                    </div>
                </div>

                <div class="rounded-xl overflow-hidden border border-charcoal-800 bg-obsidian">
                    <div class="h-24 bg-[#FFFFFF] flex items-end p-3">
                        <span class="px-2 py-0.5 rounded bg-obsidian text-[11px] font-mono text-white">#FFFFFF</span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm font-bold text-white">Putih (Crisp White)</h3>
                        <p class="text-xs text-zinc-400 mt-1">Tipografi utama, angka KPI besar, badge role Karyawan, kontras baca.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 2: Interactive Screen Mockup Switcher --}}
        <section class="bg-charcoal-900 border border-charcoal-800 rounded-2xl p-6 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-mono uppercase tracking-widest text-crimson-500 font-semibold">02 / Interactive UI Mockups</span>
                    <h2 class="text-xl font-bold text-white mt-0.5">Preview Layar Sprint 1 &amp; Skema Rotasi</h2>
                </div>

                <div class="flex flex-wrap gap-2" id="mockupTabs">
                    <button type="button" onclick="switchMockup('auth', this)"
                            class="mockup-tab px-3.5 py-2 rounded-lg text-xs font-bold bg-crimson-600 text-white transition">
                        1. Auth (Login &amp; Register)
                    </button>
                    <button type="button" onclick="switchMockup('admin', this)"
                            class="mockup-tab px-3.5 py-2 rounded-lg text-xs font-bold bg-charcoal-800 text-zinc-300 hover:text-white transition">
                        2. Dashboard Admin
                    </button>
                    <button type="button" onclick="switchMockup('yearly', this)"
                            class="mockup-tab px-3.5 py-2 rounded-lg text-xs font-bold bg-charcoal-800 text-zinc-300 hover:text-white transition">
                        3. Persentase ON/OFF (1 Tahun)
                    </button>
                    <button type="button" onclick="switchMockup('rotation', this)"
                            class="mockup-tab px-3.5 py-2 rounded-lg text-xs font-bold bg-charcoal-800 text-zinc-300 hover:text-white transition">
                        4. Matriks 4W ON / 2W OFF
                    </button>
                </div>
            </div>

            {{-- Panel 1: Auth Mockup --}}
            <div id="panel-auth" class="mockup-panel grid lg:grid-cols-2 gap-6">
                <div class="rounded-xl border border-charcoal-800 bg-obsidian p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-charcoal-800 pb-3">
                        <span class="text-xs font-mono text-crimson-500 font-bold">MOCKUP — HALAMAN LOGIN</span>
                        <span class="text-[11px] font-mono text-zinc-500">/login</span>
                    </div>
                    <div class="p-5 rounded-xl bg-charcoal-900 border border-charcoal-800 space-y-3">
                        <div class="h-3 w-24 bg-crimson-600/30 rounded"></div>
                        <div class="text-lg font-extrabold text-white">Masuk ke CrewRot</div>
                        <div class="space-y-2 pt-2">
                            <div class="px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs text-zinc-400">admin@crewrot.id</div>
                            <div class="px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs text-zinc-400">••••••••••••</div>
                        </div>
                        <div class="pt-2">
                            <div class="w-full py-2.5 rounded-lg bg-crimson-600 text-center text-xs font-bold text-white">Masuk Sekarang</div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-2">
                            <div class="p-2 rounded bg-charcoal-950 border border-charcoal-800 text-[11px] font-mono text-zinc-300">Admin → /admin/dashboard</div>
                            <div class="p-2 rounded bg-charcoal-950 border border-charcoal-800 text-[11px] font-mono text-zinc-300">Karyawan → /karyawan/dashboard</div>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-charcoal-800 bg-obsidian p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-charcoal-800 pb-3">
                        <span class="text-xs font-mono text-crimson-500 font-bold">MOCKUP — HALAMAN REGISTER</span>
                        <span class="text-[11px] font-mono text-zinc-500">/register</span>
                    </div>
                    <div class="p-5 rounded-xl bg-charcoal-900 border border-charcoal-800 space-y-3">
                        <div class="text-lg font-extrabold text-white">Buat Akun Baru (2 Role)</div>
                        <div class="grid grid-cols-2 gap-2">
                            <div class="p-2.5 rounded-lg bg-crimson-600/15 border border-crimson-500 text-xs font-bold text-white">● Karyawan</div>
                            <div class="p-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-xs font-bold text-zinc-400">○ Admin</div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs text-zinc-400">
                            <div class="px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700">Group A / B / C</div>
                            <div class="px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700">Shift 1 / Shift 2</div>
                        </div>
                        <div class="w-full py-2.5 rounded-lg bg-white text-obsidian text-center text-xs font-extrabold">
                            Daftar &amp; Generate Jadwal 1 Tahun
                        </div>
                    </div>
                </div>
            </div>

            {{-- Panel 2: Admin Dashboard Mockup --}}
            <div id="panel-admin" class="mockup-panel hidden space-y-4">
                <div class="rounded-xl border border-charcoal-800 bg-obsidian p-6 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-charcoal-800 pb-3">
                        <span class="text-xs font-mono text-crimson-500 font-bold">MOCKUP — DASHBOARD ADMIN (/admin/dashboard)</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-crimson-600 text-[10px] font-bold uppercase text-white">Role: ADMIN ONLY</span>
                    </div>

                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div class="p-4 rounded-xl bg-charcoal-900 border border-charcoal-800">
                            <p class="text-[11px] font-mono text-zinc-400 uppercase">Total Crew Lapangan</p>
                            <p class="text-2xl font-extrabold text-white mt-1">9 Orang</p>
                            <p class="text-[11px] text-zinc-400 mt-1">3 Grup × 3 Personel</p>
                        </div>
                        <div class="p-4 rounded-xl bg-charcoal-900 border border-crimson-600/50">
                            <p class="text-[11px] font-mono text-crimson-500 uppercase">Status ON Hari Ini</p>
                            <p class="text-2xl font-extrabold text-white mt-1">6 Orang</p>
                            <p class="text-[11px] text-crimson-500 mt-1">Shift 1 (3) • Shift 2 (3)</p>
                        </div>
                        <div class="p-4 rounded-xl bg-charcoal-900 border border-charcoal-800">
                            <p class="text-[11px] font-mono text-zinc-400 uppercase">Status OFF Hari Ini</p>
                            <p class="text-2xl font-extrabold text-white mt-1">3 Orang</p>
                            <p class="text-[11px] text-zinc-400 mt-1">1 Grup Rotasi Istirahat</p>
                        </div>
                        <div class="p-4 rounded-xl bg-charcoal-900 border border-charcoal-800">
                            <p class="text-[11px] font-mono text-zinc-400 uppercase">Rata-rata ON / OFF 1 Thn</p>
                            <p class="text-2xl font-extrabold text-white mt-1">66.7% <span class="text-sm text-zinc-400">/ 33.3%</span></p>
                            <p class="text-[11px] text-zinc-400 mt-1">243h ON • 122h OFF</p>
                        </div>
                    </div>

                    <div class="rounded-xl bg-charcoal-900 border border-charcoal-800 overflow-hidden">
                        <div class="px-4 py-3 border-b border-charcoal-800 flex items-center justify-between">
                            <span class="text-xs font-bold text-white">Tabel Persentase ON &amp; OFF Tahunan Seluruh Karyawan</span>
                            <span class="text-[11px] font-mono text-zinc-400">Filter: Tahun • Shift • Cari Crew</span>
                        </div>
                        <div class="p-4 space-y-2.5 text-xs">
                            <div class="grid grid-cols-12 items-center gap-2 p-2.5 rounded-lg bg-obsidian border border-charcoal-800">
                                <div class="col-span-4 font-semibold text-white">CRW-001 • Budi Santoso</div>
                                <div class="col-span-2 font-mono text-zinc-400">Group A • S1</div>
                                <div class="col-span-4">
                                    <div class="w-full h-2.5 rounded-full bg-charcoal-800 overflow-hidden flex">
                                        <div class="bg-crimson-600 h-full" style="width: 67%"></div>
                                        <div class="bg-zinc-200 h-full" style="width: 33%"></div>
                                    </div>
                                </div>
                                <div class="col-span-2 text-right font-mono text-white">67.1% ON</div>
                            </div>
                            <div class="grid grid-cols-12 items-center gap-2 p-2.5 rounded-lg bg-obsidian border border-charcoal-800">
                                <div class="col-span-4 font-semibold text-white">CRW-004 • Reza Mahendra</div>
                                <div class="col-span-2 font-mono text-zinc-400">Group B • S1</div>
                                <div class="col-span-4">
                                    <div class="w-full h-2.5 rounded-full bg-charcoal-800 overflow-hidden flex">
                                        <div class="bg-crimson-600 h-full" style="width: 65%"></div>
                                        <div class="bg-zinc-200 h-full" style="width: 35%"></div>
                                    </div>
                                </div>
                                <div class="col-span-2 text-right font-mono text-white">65.2% ON</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Panel 3: Yearly ON/OFF Percentage Mockup --}}
            <div id="panel-yearly" class="mockup-panel hidden">
                <div class="rounded-xl border border-charcoal-800 bg-obsidian p-6 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-charcoal-800 pb-3">
                        <span class="text-xs font-mono text-crimson-500 font-bold">MOCKUP — PERSENTASE ON &amp; OFF 1 TAHUN (/karyawan/dashboard)</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-white text-obsidian text-[10px] font-bold uppercase">Role: KARYAWAN &amp; ADMIN</span>
                    </div>
                    <div class="grid lg:grid-cols-3 gap-5">
                        <div class="p-5 rounded-xl bg-charcoal-900 border border-charcoal-800 flex flex-col items-center justify-center text-center">
                            <div class="w-36 h-36 rounded-full border-[14px] border-crimson-600 relative flex items-center justify-center"
                                 style="background: conic-gradient(#DC2626 0% 66.7%, #27272A 66.7% 100%); border: none; padding: 14px;">
                                <div class="w-full h-full rounded-full bg-charcoal-900 flex flex-col items-center justify-center">
                                    <span class="text-2xl font-extrabold text-white">66.7%</span>
                                    <span class="text-[10px] font-mono text-crimson-500 uppercase">ON / Tahun</span>
                                </div>
                            </div>
                            <div class="mt-4 flex gap-4 text-xs">
                                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-crimson-600"></span> 243 Hari ON</span>
                                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-charcoal-700"></span> 122 Hari OFF</span>
                            </div>
                        </div>
                        <div class="lg:col-span-2 p-5 rounded-xl bg-charcoal-900 border border-charcoal-800 space-y-3">
                            <p class="text-xs font-bold text-white uppercase tracking-wider">Distribusi ON vs OFF Bulanan (Jan – Des)</p>
                            <div class="grid grid-cols-12 gap-1.5 items-end h-36 pt-4">
                                @foreach([75, 65, 68, 70, 62, 67, 74, 65, 67, 68, 63, 66] as $idx => $val)
                                    <div class="flex flex-col items-center gap-1 h-full justify-end">
                                        <div class="w-full rounded-t bg-crimson-600" style="height: {{ $val }}%"></div>
                                        <span class="text-[10px] font-mono text-zinc-400">{{ $idx + 1 }}</span>
                                    </div>
                                @endforeach
                            </div>
                            <p class="text-[11px] text-zinc-400">Setiap karyawan dapat memeriksa rasio kerja ON vs istirahat OFF selama 365 hari penuh beserta jadwal shift hariannya.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Panel 4: Rotation Matrix Mockup --}}
            <div id="panel-rotation" class="mockup-panel hidden">
                <div class="rounded-xl border border-charcoal-800 bg-obsidian p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-charcoal-800 pb-3">
                        <span class="text-xs font-mono text-crimson-500 font-bold">ARSITEKTUR ROTASI — 4 MINGGU ON / 2 MINGGU OFF</span>
                        <span class="text-[11px] font-mono text-zinc-400">2 Shift/Hari • 3 Orang/Shift = 6 ON/Hari</span>
                    </div>
                    <div class="grid grid-cols-7 gap-2 text-xs font-mono">
                        <div class="p-2 text-zinc-400 font-bold">Crew Group</div>
                        <div class="p-2 text-center text-zinc-300 bg-charcoal-900 rounded">Minggu 1</div>
                        <div class="p-2 text-center text-zinc-300 bg-charcoal-900 rounded">Minggu 2</div>
                        <div class="p-2 text-center text-zinc-300 bg-charcoal-900 rounded">Minggu 3</div>
                        <div class="p-2 text-center text-zinc-300 bg-charcoal-900 rounded">Minggu 4</div>
                        <div class="p-2 text-center text-zinc-300 bg-charcoal-900 rounded">Minggu 5</div>
                        <div class="p-2 text-center text-zinc-300 bg-charcoal-900 rounded">Minggu 6</div>

                        <div class="p-2 font-bold text-white">Group A (3 Org)</div>
                        <div class="p-2 text-center rounded bg-crimson-600 text-white font-bold">ON</div>
                        <div class="p-2 text-center rounded bg-crimson-600 text-white font-bold">ON</div>
                        <div class="p-2 text-center rounded bg-crimson-600 text-white font-bold">ON</div>
                        <div class="p-2 text-center rounded bg-crimson-600 text-white font-bold">ON</div>
                        <div class="p-2 text-center rounded bg-charcoal-800 text-zinc-400">OFF</div>
                        <div class="p-2 text-center rounded bg-charcoal-800 text-zinc-400">OFF</div>

                        <div class="p-2 font-bold text-white">Group B (3 Org)</div>
                        <div class="p-2 text-center rounded bg-charcoal-800 text-zinc-400">OFF</div>
                        <div class="p-2 text-center rounded bg-charcoal-800 text-zinc-400">OFF</div>
                        <div class="p-2 text-center rounded bg-crimson-600 text-white font-bold">ON</div>
                        <div class="p-2 text-center rounded bg-crimson-600 text-white font-bold">ON</div>
                        <div class="p-2 text-center rounded bg-crimson-600 text-white font-bold">ON</div>
                        <div class="p-2 text-center rounded bg-crimson-600 text-white font-bold">ON</div>

                        <div class="p-2 font-bold text-white">Group C (3 Org)</div>
                        <div class="p-2 text-center rounded bg-crimson-600 text-white font-bold">ON</div>
                        <div class="p-2 text-center rounded bg-crimson-600 text-white font-bold">ON</div>
                        <div class="p-2 text-center rounded bg-charcoal-800 text-zinc-400">OFF</div>
                        <div class="p-2 text-center rounded bg-charcoal-800 text-zinc-400">OFF</div>
                        <div class="p-2 text-center rounded bg-crimson-600 text-white font-bold">ON</div>
                        <div class="p-2 text-center rounded bg-crimson-600 text-white font-bold">ON</div>
                    </div>
                    <p class="text-xs text-zinc-400 pt-1">
                        Perhatikan setiap kolom minggu: selalu ada tepat <strong class="text-white">2 grup ON (6 orang)</strong> untuk mengisi <strong class="text-white">Shift 1 (3 orang)</strong> dan <strong class="text-white">Shift 2 (3 orang)</strong>, dan <strong class="text-white">1 grup OFF (3 orang)</strong>.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <script>
        function switchMockup(panel, btn) {
            document.querySelectorAll('.mockup-panel').forEach(el => el.classList.add('hidden'));
            document.getElementById('panel-' + panel).classList.remove('hidden');

            document.querySelectorAll('.mockup-tab').forEach(tab => {
                tab.classList.remove('bg-crimson-600', 'text-white');
                tab.classList.add('bg-charcoal-800', 'text-zinc-300');
            });
            btn.classList.remove('bg-charcoal-800', 'text-zinc-300');
            btn.classList.add('bg-crimson-600', 'text-white');
        }
    </script>
</body>
</html>
