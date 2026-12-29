@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- 1. Header Page: Judul, Greeting, & Widget Tanggal -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Dashboard</h1>
            <p class="text-sm font-semibold text-slate-700 mt-1">Selamat datang kembali, {{ $profile->full_name ?? 'Ainur Ridlo' }}! 👋</p>
            <p class="text-xs text-slate-400 mt-0.5">Kelola konten portofolio Anda dengan mudah dari sini.</p>
        </div>

        <!-- Dynamic Date Widget (Matching image_2.png) -->
        <div class="bg-emerald-50/70 border border-emerald-100/90 rounded-2xl px-5 py-3 flex items-center gap-3.5 shadow-sm self-start md:self-auto">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <div>
                <div id="liveDate" class="text-xs font-bold text-slate-800 leading-tight">Rabu, 29 Oktober 2025</div>
                <div id="liveTime" class="text-xs font-medium text-slate-500 mt-0.5">18:00 WIB</div>
            </div>
        </div>
    </div>

    <!-- 2. Card Statistik Atas (4 Kolom Sesuai image_2.png) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Total Proyek -->
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-emerald-500/20">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                </div>
                <div>
                    <span class="block text-xs font-medium text-slate-500">Total Proyek</span>
                    <span class="block text-2xl font-bold text-slate-900 mt-0.5">{{ $totalProjects ?? 6 }}</span>
                </div>
            </div>
            <a href="{{ route('admin.projects.index') }}" class="text-[11px] font-medium text-slate-400 hover:text-emerald-600 transition-colors flex items-center gap-1 mt-4 pt-3 border-t border-slate-100/70">
                <span>Proyek yang telah dikerjakan</span>
                <span class="text-xs">&rarr;</span>
            </a>
        </div>

        <!-- Tech Stack -->
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center shrink-0 font-mono font-bold text-base shadow-md shadow-blue-500/20">
                    &lt;/&gt;
                </div>
                <div>
                    <span class="block text-xs font-medium text-slate-500">Tech Stack</span>
                    <span class="block text-2xl font-bold text-slate-900 mt-0.5">{{ $totalTechStack ?? 8 }}</span>
                </div>
            </div>
            <a href="{{ route('admin.skills.index') }}" class="text-[11px] font-medium text-slate-400 hover:text-emerald-600 transition-colors flex items-center gap-1 mt-4 pt-3 border-t border-slate-100/70">
                <span>Teknologi yang dikuasai</span>
                <span class="text-xs">&rarr;</span>
            </a>
        </div>

        <!-- Catatan -->
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-purple-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-purple-500/20">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <span class="block text-xs font-medium text-slate-500">Catatan</span>
                    <span class="block text-2xl font-bold text-slate-900 mt-0.5">{{ $totalNotes ?? 12 }}</span>
                </div>
            </div>
            <a href="{{ route('admin.notes.index') }}" class="text-[11px] font-medium text-slate-400 hover:text-emerald-600 transition-colors flex items-center gap-1 mt-4 pt-3 border-t border-slate-100/70">
                <span>Tulisan dan pemikiran</span>
                <span class="text-xs">&rarr;</span>
            </a>
        </div>

        <!-- Pesan Kontak -->
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-400 text-white flex items-center justify-center shrink-0 shadow-md shadow-amber-500/20">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <span class="block text-xs font-medium text-slate-500">Pesan Kontak</span>
                    <span class="block text-2xl font-bold text-slate-900 mt-0.5">{{ $totalUnreadMessages ?? 3 }}</span>
                </div>
            </div>
            <a href="{{ route('admin.messages.index') }}" class="text-[11px] font-medium text-slate-400 hover:text-emerald-600 transition-colors flex items-center gap-1 mt-4 pt-3 border-t border-slate-100/70">
                <span>Pesan baru menunggu respon</span>
                <span class="text-xs">&rarr;</span>
            </a>
        </div>
    </div>

    <!-- 3. Area Tengah (Aktivitas Portofolio Line Chart & Kutipan Motivasi) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Aktivitas Portofolio (Left ~58%) -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-100 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <!-- Header Chart -->
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        <h2 class="text-base font-bold text-slate-800">Aktivitas Portofolio</h2>
                    </div>
                    <div>
                        <select class="border border-slate-200 rounded-xl text-xs px-3.5 py-1.5 text-slate-600 bg-white font-medium focus:ring-1 focus:ring-emerald-500 focus:outline-none cursor-pointer">
                            <option>7 Hari Terakhir</option>
                            <option>30 Hari Terakhir</option>
                            <option>Bulan Ini</option>
                        </select>
                    </div>
                </div>

                <!-- Pure SVG Interactive Line Chart matching image_2.png -->
                <div class="relative w-full h-56 pt-2 select-none">
                    <svg viewBox="0 0 540 200" class="w-full h-full overflow-visible">
                        <defs>
                            <linearGradient id="chartEmeraldGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" stop-color="#10b981" stop-opacity="0.32" />
                                <stop offset="85%" stop-color="#10b981" stop-opacity="0.04" />
                                <stop offset="100%" stop-color="#10b981" stop-opacity="0" />
                            </linearGradient>
                        </defs>

                        <!-- Horizontal Grid Lines & Y Axis Labels (0, 5, 10, 15, 20) -->
                        <!-- 20 -->
                        <text x="10" y="24" fill="#94a3b8" font-size="11" font-weight="500">20</text>
                        <line x1="32" y1="20" x2="530" y2="20" stroke="#f1f5f9" stroke-width="1.5" />

                        <!-- 15 -->
                        <text x="10" y="64" fill="#94a3b8" font-size="11" font-weight="500">15</text>
                        <line x1="32" y1="60" x2="530" y2="60" stroke="#f1f5f9" stroke-width="1.5" />

                        <!-- 10 -->
                        <text x="10" y="104" fill="#94a3b8" font-size="11" font-weight="500">10</text>
                        <line x1="32" y1="100" x2="530" y2="100" stroke="#f1f5f9" stroke-width="1.5" />

                        <!-- 5 -->
                        <text x="16" y="144" fill="#94a3b8" font-size="11" font-weight="500">5</text>
                        <line x1="32" y1="140" x2="530" y2="140" stroke="#f1f5f9" stroke-width="1.5" />

                        <!-- 0 -->
                        <text x="16" y="184" fill="#94a3b8" font-size="11" font-weight="500">0</text>
                        <line x1="32" y1="180" x2="530" y2="180" stroke="#e2e8f0" stroke-width="1.5" />

                        <!-- Coordinates calculated for data:
                             Points: (23 Okt: 6 -> y=132), (24 Okt: 8 -> y=116), (25 Okt: 7 -> y=124), (26 Okt: 10 -> y=100), (27 Okt: 8 -> y=116), (28 Okt: 12 -> y=84), (29 Okt: 16 -> y=52)
                             X coords: 48, 128, 208, 288, 368, 448, 520
                        -->
                        <!-- Area Fill -->
                        <path d="M 48 132
                                 C 88 124, 88 116, 128 116
                                 C 168 116, 168 124, 208 124
                                 C 248 124, 248 100, 288 100
                                 C 328 100, 328 116, 368 116
                                 C 408 116, 408 84, 448 84
                                 C 484 84, 484 52, 520 52
                                 L 520 180 L 48 180 Z"
                              fill="url(#chartEmeraldGrad)" />

                        <!-- Line Stroke -->
                        <path d="M 48 132
                                 C 88 124, 88 116, 128 116
                                 C 168 116, 168 124, 208 124
                                 C 248 124, 248 100, 288 100
                                 C 328 100, 328 116, 368 116
                                 C 408 116, 408 84, 448 84
                                 C 484 84, 484 52, 520 52"
                              fill="none"
                              stroke="#10b981"
                              stroke-width="2.5"
                              stroke-linecap="round" />

                        <!-- Interactive Circles (Points) with tooltips -->
                        <!-- 23 Okt: 6 -->
                        <circle cx="48" cy="132" r="4.5" fill="#10b981" stroke="#ffffff" stroke-width="2.5" class="chart-point transition-transform duration-200 cursor-pointer" data-val="6 Aktivitas" data-date="23 Okt" />
                        <!-- 24 Okt: 8 -->
                        <circle cx="128" cy="116" r="4.5" fill="#10b981" stroke="#ffffff" stroke-width="2.5" class="chart-point transition-transform duration-200 cursor-pointer" data-val="8 Aktivitas" data-date="24 Okt" />
                        <!-- 25 Okt: 7 -->
                        <circle cx="208" cy="124" r="4.5" fill="#10b981" stroke="#ffffff" stroke-width="2.5" class="chart-point transition-transform duration-200 cursor-pointer" data-val="7 Aktivitas" data-date="25 Okt" />
                        <!-- 26 Okt: 10 -->
                        <circle cx="288" cy="100" r="4.5" fill="#10b981" stroke="#ffffff" stroke-width="2.5" class="chart-point transition-transform duration-200 cursor-pointer" data-val="10 Aktivitas" data-date="26 Okt" />
                        <!-- 27 Okt: 8 -->
                        <circle cx="368" cy="116" r="4.5" fill="#10b981" stroke="#ffffff" stroke-width="2.5" class="chart-point transition-transform duration-200 cursor-pointer" data-val="8 Aktivitas" data-date="27 Okt" />
                        <!-- 28 Okt: 12 -->
                        <circle cx="448" cy="84" r="4.5" fill="#10b981" stroke="#ffffff" stroke-width="2.5" class="chart-point transition-transform duration-200 cursor-pointer" data-val="12 Aktivitas" data-date="28 Okt" />
                        <!-- 29 Okt: 16 -->
                        <circle cx="520" cy="52" r="4.5" fill="#10b981" stroke="#ffffff" stroke-width="2.5" class="chart-point transition-transform duration-200 cursor-pointer" data-val="16 Aktivitas" data-date="29 Okt" />

                        <!-- X Axis Labels (Dates) -->
                        <text x="35" y="197" fill="#64748b" font-size="10.5" font-weight="500">23 Okt</text>
                        <text x="115" y="197" fill="#64748b" font-size="10.5" font-weight="500">24 Okt</text>
                        <text x="195" y="197" fill="#64748b" font-size="10.5" font-weight="500">25 Okt</text>
                        <text x="275" y="197" fill="#64748b" font-size="10.5" font-weight="500">26 Okt</text>
                        <text x="355" y="197" fill="#64748b" font-size="10.5" font-weight="500">27 Okt</text>
                        <text x="435" y="197" fill="#64748b" font-size="10.5" font-weight="500">28 Okt</text>
                        <text x="505" y="197" fill="#64748b" font-size="10.5" font-weight="500">29 Okt</text>
                    </svg>

                    <!-- Tooltip floating element -->
                    <div id="chartTooltip" class="absolute hidden bg-slate-900 text-white text-[11px] font-medium py-1 px-2.5 rounded-lg pointer-events-none shadow-lg -translate-x-1/2 -translate-y-full z-20 whitespace-nowrap"></div>
                </div>
            </div>
        </div>

        <!-- Kutipan Motivasi (Right ~42% Sesuai image_2.png) -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-100 p-7 shadow-sm relative overflow-hidden flex flex-col justify-between min-h-[290px]">
            <!-- Background Image Illustration on Right with soft gradient blend -->
            <div class="absolute inset-y-0 right-0 w-3/5 pointer-events-none">
                <img src="{{ asset('assets/images/quote-laptop.jpg') }}" alt="Workspace laptop" class="w-full h-full object-cover object-right opacity-90">
                <div class="absolute inset-0 bg-gradient-to-r from-white via-white/85 to-transparent"></div>
            </div>

            <!-- Quote Header with Green Left Bar -->
            <div class="relative z-10 max-w-xs">
                <div class="flex items-center gap-2.5">
                    <span class="w-1.5 h-6 bg-emerald-600 rounded-full inline-block shrink-0"></span>
                    <h2 class="text-lg font-bold text-slate-900 leading-snug">“Kode hari ini, masa depan esok.”</h2>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed mt-4 font-normal">
                    Terus belajar, terus berkarya, karena proses tidak pernah mengkhianati hasil.
                </p>
            </div>

            <!-- Quote Author Footer -->
            <div class="relative z-10 mt-6">
                <span class="text-xs font-semibold text-slate-700">&mdash; {{ $profile->full_name ?? 'Ainur Ridlo' }}</span>
            </div>
        </div>
    </div>

    <!-- 4. Area Bawah: Proyek Terbaru & Pesan Kontak Terbaru (Sesuai image_2.png) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Proyek Terbaru (Kiri) -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                    <h3 class="text-base font-bold text-slate-900">Proyek Terbaru</h3>
                </div>
                <a href="{{ route('admin.projects.index') }}" class="text-xs font-semibold text-slate-500 hover:text-emerald-600 transition-colors flex items-center gap-1">
                    <span>Lihat Semua</span>
                    <span class="text-sm">&rarr;</span>
                </a>
            </div>

            <div class="space-y-4">
                @forelse($latestProjects as $index => $proj)
                    @php
                        // Color styling for icon badges matching visual
                        $iconThemes = [
                            0 => ['bg' => 'bg-emerald-500', 'pill' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'icon' => 'cart'],
                            1 => ['bg' => 'bg-blue-600', 'pill' => 'bg-blue-50 text-blue-700 border-blue-200', 'icon' => 'users'],
                            2 => ['bg' => 'bg-purple-600', 'pill' => 'bg-purple-50 text-purple-700 border-purple-200', 'icon' => 'academic'],
                            3 => ['bg' => 'bg-amber-500', 'pill' => 'bg-amber-50 text-amber-700 border-amber-200', 'icon' => 'bell'],
                        ];
                        $theme = $iconThemes[$index % 4];
                    @endphp
                    <div class="flex items-center justify-between gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <!-- Icon Rounded Badge -->
                            <div class="w-11 h-11 rounded-2xl {{ $theme['bg'] }} text-white flex items-center justify-center shrink-0 shadow-sm">
                                @if($theme['icon'] === 'cart')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                @elseif($theme['icon'] === 'users')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                @elseif($theme['icon'] === 'academic')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                    </svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                @endif
                            </div>

                            <!-- Title & Subtitle -->
                            <div class="truncate">
                                <h4 class="text-xs sm:text-sm font-bold text-slate-800 truncate">{{ $proj->title }}</h4>
                                <p class="text-[11px] text-slate-500 truncate mt-0.5">{{ $proj->excerpt }}</p>
                            </div>
                        </div>

                        <!-- Date & Pill Badge -->
                        <div class="text-right shrink-0 flex flex-col items-end">
                            <span class="text-[11px] font-medium text-slate-400">
                                {{ $proj->project_date ? \Carbon\Carbon::parse($proj->project_date)->format('d M Y') : '14 Sep 2025' }}
                            </span>
                            <span class="inline-block mt-1 text-[10px] font-semibold px-2.5 py-0.5 rounded-full border {{ $theme['pill'] }}">
                                {{ $proj->technologies->first()->name ?? 'Laravel' }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">Belum ada proyek yang ditambahkan.</p>
                @endforelse
            </div>
        </div>

        <!-- Pesan Kontak Terbaru (Kanan) -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <h3 class="text-base font-bold text-slate-900">Pesan Kontak Terbaru</h3>
                </div>
                <a href="{{ route('admin.messages.index') }}" class="text-xs font-semibold text-slate-500 hover:text-emerald-600 transition-colors flex items-center gap-1">
                    <span>Lihat Semua</span>
                    <span class="text-sm">&rarr;</span>
                </a>
            </div>

            <div class="space-y-4">
                @forelse($latestMessages as $index => $msg)
                    @php
                        // Color styling for avatars matching visual (A hijau, S biru, R ungu, D oranye)
                        $avatarColors = [
                            0 => 'bg-emerald-400',
                            1 => 'bg-blue-400',
                            2 => 'bg-purple-500',
                            3 => 'bg-amber-500',
                        ];
                        $initial = strtoupper(substr($msg->name, 0, 1));
                        $avatarBg = $avatarColors[$index % 4];
                    @endphp
                    <div class="flex items-center justify-between gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors cursor-pointer msg-item" data-id="{{ $msg->id }}">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <!-- Circular Avatar with Initial -->
                            <div class="w-10 h-10 rounded-full {{ $avatarBg }} text-white font-bold text-sm flex items-center justify-center shrink-0 shadow-sm">
                                {{ $initial }}
                            </div>

                            <!-- Name & Message Snippet -->
                            <div class="truncate">
                                <h4 class="text-xs sm:text-sm font-bold text-slate-800 truncate">{{ $msg->name }}</h4>
                                <p class="text-[11px] text-slate-500 truncate mt-0.5">{{ $msg->message }}</p>
                            </div>
                        </div>

                        <!-- Date & Unread Indicator Dot -->
                        <div class="text-right shrink-0 flex items-center gap-2.5">
                            <span class="text-[11px] font-medium text-slate-400">
                                {{ $msg->created_at->format('d M Y') }}
                            </span>
                            @if(!$msg->is_read)
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-500 shrink-0" title="Pesan Belum Dibaca"></span>
                            @else
                                <span class="w-2.5 h-2.5 rounded-full bg-transparent shrink-0"></span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">Belum ada pesan masuk.</p>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Dynamic Indonesian Clock & Date
        function updateDateTime() {
            var now = new Date();
            var days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            var months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            var dayName = days[now.getDay()];
            var dateNum = now.getDate();
            var monthName = months[now.getMonth()];
            var year = now.getFullYear();

            var hours = String(now.getHours()).padStart(2, '0');
            var minutes = String(now.getMinutes()).padStart(2, '0');

            $('#liveDate').text(dayName + ', ' + dateNum + ' ' + monthName + ' ' + year);
            $('#liveTime').text(hours + ':' + minutes + ' WIB');
        }

        updateDateTime();
        setInterval(updateDateTime, 30000);

        // Chart Point Hover Tooltip
        $('.chart-point').on('mouseenter', function(e) {
            var val = $(this).data('val');
            var date = $(this).data('date');
            var cx = parseFloat($(this).attr('cx'));
            var cy = parseFloat($(this).attr('cy'));

            // Calculate SVG parent relative coordinates
            var svg = $(this).closest('svg')[0];
            var rect = svg.getBoundingClientRect();
            var xRatio = rect.width / 540;
            var yRatio = rect.height / 200;

            var posX = cx * xRatio;
            var posY = cy * yRatio;

            $('#chartTooltip')
                .text(date + ': ' + val)
                .css({
                    left: posX + 'px',
                    top: (posY - 8) + 'px'
                })
                .removeClass('hidden');

            $(this).attr('r', '7');
        }).on('mouseleave', function() {
            $('#chartTooltip').addClass('hidden');
            $(this).attr('r', '4.5');
        });

        // Quick click on message item to view in SweetAlert popup
        $('.msg-item').on('click', function() {
            var id = $(this).data('id');
            var row = $(this);

            $.ajax({
                url: '/admin/messages/' + id,
                type: 'GET',
                success: function(res) {
                    if (res.status === 'success') {
                        var d = res.data;
                        Swal.fire({
                            title: d.name,
                            html: '<div class="text-left text-xs text-slate-600 space-y-2">' +
                                  '<p><strong>Email:</strong> ' + d.email + '</p>' +
                                  '<p><strong>Waktu:</strong> ' + d.created_at + '</p>' +
                                  '<hr class="my-2 border-slate-200">' +
                                  '<p class="text-slate-800 text-sm leading-relaxed">' + d.message + '</p>' +
                                  '</div>',
                            confirmButtonColor: '#059669',
                            confirmButtonText: 'Tutup',
                            customClass: {
                                popup: 'rounded-2xl border border-slate-100',
                                confirmButton: 'px-5 py-2.5 rounded-lg text-sm font-semibold'
                            }
                        });

                        // Remove blue unread dot
                        row.find('.bg-blue-500').removeClass('bg-blue-500').addClass('bg-transparent');
                        if (res.unreadCount !== undefined) {
                            $('#sidebarUnreadBadge').text(res.unreadCount);
                            if (res.unreadCount <= 0) {
                                $('#sidebarUnreadBadge').remove();
                            }
                        }
                    }
                }
            });
        });
    });
</script>
@endpush
