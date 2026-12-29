<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Muhammad Ilham Control Panel</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- SweetAlert2 Local CSS -->
    <link rel="stylesheet" href="{{ asset('assets/sweetalert2/sweetalert2.min.css') }}">

    <!-- Vite Assets (Tailwind CSS & JS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full font-sans antialiased bg-[#f8fafc] text-slate-800">

    <div class="h-screen flex overflow-hidden">
        <!-- Backdrop for mobile sidebar -->
        <div id="sidebarBackdrop" class="fixed inset-0 bg-slate-900/50 z-40 lg:hidden hidden transition-opacity"></div>

        <!-- 1. Sidebar Navigasi (Dark Emerald) -->
        <aside id="adminSidebar"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-[#03251c] text-white flex flex-col justify-between transition-transform duration-300 transform -translate-x-full lg:translate-x-0 lg:static lg:inset-auto h-full shrink-0 overflow-hidden">
            <div class="flex flex-col min-h-0 flex-1">
                <!-- Brand / Logo Header -->
                <div class="h-20 flex items-center px-6 gap-3.5 border-b border-emerald-950/40 shrink-0">
                    <div
                        class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-mono font-bold text-lg border border-emerald-500/30 shadow-inner">
                        &lt;/&gt;
                    </div>
                    <div>
                        <span class="block text-base font-bold text-white tracking-tight leading-tight">Muhammad
                            Ilham</span>
                        <span class="block text-xs font-medium text-emerald-400/80">Control Panel</span>
                    </div>
                </div>

                <!-- Main Menu Navigation -->
                <nav class="p-4 space-y-1.5 text-sm font-medium flex-1 overflow-y-auto">
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#0a382c] text-white shadow-sm font-semibold' : 'text-emerald-100/70 hover:text-white hover:bg-[#073024]' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-emerald-400' : 'text-emerald-300/70' }}"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- Profil & Hero -->
                    <a href="{{ route('admin.profile') }}"
                        class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl transition-colors {{ request()->routeIs('admin.profile*') ? 'bg-[#0a382c] text-white shadow-sm font-semibold' : 'text-emerald-100/70 hover:text-white hover:bg-[#073024]' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.profile*') ? 'text-emerald-400' : 'text-emerald-300/70' }}"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Profil & Hero</span>
                    </a>

                    <!-- Kelola Proyek -->
                    <a href="{{ route('admin.projects.index') }}"
                        class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl transition-colors {{ request()->routeIs('admin.projects*') ? 'bg-[#0a382c] text-white shadow-sm font-semibold' : 'text-emerald-100/70 hover:text-white hover:bg-[#073024]' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.projects*') ? 'text-emerald-400' : 'text-emerald-300/70' }}"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                        </svg>
                        <span>Kelola Proyek</span>
                    </a>

                    <!-- Tech Stack & Skills -->
                    <a href="{{ route('admin.skills.index') }}"
                        class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl transition-colors {{ request()->routeIs('admin.skills*') ? 'bg-[#0a382c] text-white shadow-sm font-semibold' : 'text-emerald-100/70 hover:text-white hover:bg-[#073024]' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.skills*') ? 'text-emerald-400' : 'text-emerald-300/70' }}"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>Tech Stack & Skills</span>
                    </a>

                    <!-- Catatan (Notes) -->
                    <a href="{{ route('admin.notes.index') }}"
                        class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl transition-colors {{ request()->routeIs('admin.notes*') ? 'bg-[#0a382c] text-white shadow-sm font-semibold' : 'text-emerald-100/70 hover:text-white hover:bg-[#073024]' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.notes*') ? 'text-emerald-400' : 'text-emerald-300/70' }}"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Catatan (Notes)</span>
                    </a>

                    <!-- Pesan Kontak -->
                    <a href="{{ route('admin.messages.index') }}"
                        class="flex items-center justify-between px-3.5 py-3 rounded-xl transition-colors {{ request()->routeIs('admin.messages*') ? 'bg-[#0a382c] text-white shadow-sm font-semibold' : 'text-emerald-100/70 hover:text-white hover:bg-[#073024]' }}">
                        <div class="flex items-center gap-3.5">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.messages*') ? 'text-emerald-400' : 'text-emerald-300/70' }}"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>Pesan Kontak</span>
                        </div>
                        @php
                            $badgeUnread =
                                $unreadMessagesCount ?? \App\Models\ContactMessage::where('is_read', false)->count();
                        @endphp
                        @if ($badgeUnread > 0)
                            <span id="sidebarUnreadBadge"
                                class="w-5 h-5 rounded-full bg-emerald-500 text-white text-[11px] font-bold flex items-center justify-center">
                                {{ $badgeUnread }}
                            </span>
                        @endif
                    </a>
                </nav>
            </div>

            <!-- Bottom Section: Logout & Copyright -->
            <div class="p-5 border-t border-emerald-950/40 shrink-0">
                <div class="flex items-center justify-between">
                    <button id="logoutBtn" type="button"
                        class="flex items-center gap-2.5 text-xs font-semibold text-emerald-200/80 hover:text-red-300 transition-colors cursor-pointer group">
                        <svg class="w-4 h-4 text-emerald-400/80 group-hover:text-red-300" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                    <a href="{{ route('index') }}" target="_blank"
                        class="text-xs text-emerald-300/70 hover:text-emerald-200 flex items-center gap-1 transition-colors"
                        title="Lihat Website">
                        <span>Web</span>
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </div>
                <div class="mt-4 pt-3 border-t border-emerald-950/30 text-[11px] text-emerald-100/40 leading-relaxed">
                    <p>&copy; {{ date('Y') }} <strong>Muhammad Ilham</strong></p>
                    <p>All rights reserved.</p>
                </div>
            </div>
        </aside>

        <!-- 2. Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
            <!-- Header Top Bar (Putih Terang) -->
            <header
                class="h-20 bg-white border-b border-slate-200/80 px-4 sm:px-8 flex items-center justify-between shrink-0 z-30">
                <!-- Hamburger Button (Mobile & Tablet) -->
                <button id="sidebarToggleBtn" type="button" aria-label="Toggle Sidebar"
                    class="p-2.5 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 lg:hidden cursor-pointer">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div class="hidden lg:block">
                    <!-- Left breadcrumb or search if needed -->
                    <span
                        class="text-xs font-semibold text-emerald-800 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-100 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Laravel 12 Portfolio Management
                    </span>
                </div>

                <!-- Right Header Actions -->
                <div class="flex items-center gap-4 sm:gap-6">
                    <!-- Notification Bell -->
                    <div class="relative">
                        <a href="{{ route('admin.messages.index') }}" aria-label="Notifikasi Pesan"
                            class="p-2.5 rounded-full text-slate-500 hover:text-slate-800 hover:bg-slate-100 relative transition-colors block">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            @php
                                $unreadNotif =
                                    $unreadMessagesCount ??
                                    \App\Models\ContactMessage::where('is_read', false)->count();
                            @endphp
                            @if ($unreadNotif > 0)
                                <span
                                    class="absolute top-2 right-2 w-2.5 h-2.5 rounded-full bg-red-500 ring-2 ring-white"></span>
                            @endif
                        </a>
                    </div>

                    <!-- User Profile Dropdown -->
                    @php
                        $adminProfile = \App\Models\ProfileSetting::first();
                    @endphp
                    <div class="relative" id="userDropdownWrapper">
                        <button id="userDropdownBtn" type="button"
                            class="flex items-center gap-3 p-1.5 rounded-xl hover:bg-slate-100 transition-colors cursor-pointer">
                            @if ($adminProfile?->avatar_url)
                                <img id="adminHeaderAvatar" src="{{ $adminProfile->avatar_url }}"
                                    alt="{{ $adminProfile->full_name ?? 'M. Ilham' }}"
                                    class="w-9 h-9 rounded-full object-cover object-center border-2 border-emerald-600/30">
                            @else
                                <div id="adminHeaderAvatar"
                                    class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 border-2 border-emerald-600/30 flex items-center justify-center font-bold text-sm">
                                    M
                                </div>
                            @endif
                            <span id="adminHeaderName"
                                class="text-sm font-semibold text-slate-800 hidden sm:inline-block">{{ $adminProfile?->full_name ?? 'Ainur Ridlo' }}</span>
                            <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div id="userDropdownMenu"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-100 py-1.5 hidden z-50">
                            <a href="{{ route('admin.profile') }}"
                                class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">Profil
                                & Hero</a>
                            <a href="{{ route('index') }}" target="_blank"
                                class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">Buka
                                Halaman Portofolio</a>
                            <div class="border-t border-slate-100 my-1"></div>
                            <button type="button"
                                class="logout-action w-full text-left px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 cursor-pointer">Keluar
                                (Logout)</button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Page Content Body -->
            <main class="flex-1 p-4 sm:p-8 overflow-y-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Hidden form for Logout -->
    <form id="logoutForm" action="{{ route('admin.logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    <!-- Local Libraries (jQuery, Parsley, SweetAlert2) -->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/parsley.min.js') }}"></script>
    <script src="{{ asset('assets/js/sweetalert2.all.min.js') }}"></script>

    <!-- Global App JS Logic -->
    <script>
        $(document).ready(function() {
            // Setup CSRF header for jQuery AJAX
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Mobile sidebar toggle
            $('#sidebarToggleBtn').on('click', function() {
                $('#adminSidebar').toggleClass('-translate-x-full');
                $('#sidebarBackdrop').toggleClass('hidden');
            });

            $('#sidebarBackdrop').on('click', function() {
                $('#adminSidebar').addClass('-translate-x-full');
                $('#sidebarBackdrop').addClass('hidden');
            });

            // User Profile Dropdown toggle
            $('#userDropdownBtn').on('click', function(e) {
                e.stopPropagation();
                $('#userDropdownMenu').toggleClass('hidden');
            });

            $(document).on('click', function() {
                $('#userDropdownMenu').addClass('hidden');
            });

            // Logout with SweetAlert confirmation
            $('#logoutBtn, .logout-action').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Konfirmasi Keluar',
                    text: 'Apakah Anda yakin ingin keluar dari panel admin?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#059669',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Keluar',
                    cancelButtonText: 'Batal',
                    customClass: {
                        popup: 'rounded-2xl border border-slate-100',
                        confirmButton: 'px-5 py-2.5 rounded-lg text-sm font-semibold',
                        cancelButton: 'px-5 py-2.5 rounded-lg text-sm font-semibold'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#logoutForm').submit();
                    }
                });
            });

            // Global Flash Messages
            @if (session('success'))
                Swal.fire({
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    confirmButtonColor: '#059669',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'px-5 py-2.5 rounded-lg text-sm font-semibold'
                    }
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    title: 'Gagal!',
                    text: "{{ session('error') }}",
                    icon: 'error',
                    confirmButtonColor: '#059669',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'px-5 py-2.5 rounded-lg text-sm font-semibold'
                    }
                });
            @endif
        });
    </script>

    @stack('scripts')
</body>

</html>
