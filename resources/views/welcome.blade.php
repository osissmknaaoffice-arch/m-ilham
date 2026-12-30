<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Portfolio M. Ilham, - Web Developer & Desainer berpengalaman dalam pengembangan Laravel, PHP, MySQL, JavaScript, Bootstrap, dan Tailwind CSS.">
    <meta name="keywords" content="M. Ilham, Web Developer, Desainer, Laravel, PHP, Tailwind CSS, Full-Stack Developer">
    <meta name="author" content="M. Ilham">

    <title>{{ $profile->full_name ?? 'M. Ilham,' }} — {{ $profile->title ?? 'Web Developer & Desainer' }}
    </title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Fonts: Plus Jakarta Sans & Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap"
        rel="stylesheet">

    <!-- Vite Assets (Tailwind CSS & JS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Animasi Hero, Tech Stack & Interaksi -->
    <style>
        @keyframes skillPop {
            0% {
                transform: scale(1) translateY(0);
            }

            45% {
                transform: scale(1.16) translateY(-6px);
            }

            100% {
                transform: scale(1.06) translateY(-3px);
            }
        }

        @keyframes heroFloatSlow {

            0%,
            100% {
                translate: 0 0;
            }

            50% {
                translate: 0 -8px;
            }
        }

        @keyframes heroAuraPulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 0.7;
            }

            50% {
                transform: scale(1.08);
                opacity: 1;
            }
        }

        .tech-item.is-selected .tech-icon {
            animation: skillPop 0.35s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .nav-link.is-active {
            color: #34d399;
        }

        .hero-photo-mask {
            -webkit-mask-image: linear-gradient(to bottom, #000 78%, transparent 100%),
                radial-gradient(ellipse 84% 86% at 50% 45%, #000 70%, transparent 100%);
            -webkit-mask-composite: source-in;
            mask-image: linear-gradient(to bottom, #000 78%, transparent 100%),
                radial-gradient(ellipse 84% 86% at 50% 45%, #000 70%, transparent 100%);
            mask-composite: intersect;
        }

        .hero-float-active {
            animation: heroFloatSlow 4.5s ease-in-out infinite;
        }

        .hero-aura-active {
            animation: heroAuraPulse 4s ease-in-out infinite;
        }

        @media (prefers-reduced-motion: reduce) {

            .hero-float-active,
            .hero-aura-active {
                animation: none;
            }
        }

        @keyframes heroScanSweep {
            0% {
                transform: translateY(-100%);
                opacity: 0;
            }

            20% {
                opacity: 0.65;
            }

            80% {
                opacity: 0.65;
            }

            100% {
                transform: translateY(320%);
                opacity: 0;
            }
        }

        @keyframes heroHoloFlash {
            0% {
                filter: hue-rotate(0deg) brightness(1);
            }

            40% {
                filter: hue-rotate(18deg) brightness(1.16);
            }

            100% {
                filter: hue-rotate(0deg) brightness(1);
            }
        }

        .hero-scanline {
            background: linear-gradient(to bottom,
                    transparent 0%,
                    rgba(52, 211, 153, 0.08) 45%,
                    rgba(110, 231, 183, 0.28) 50%,
                    rgba(52, 211, 153, 0.08) 55%,
                    transparent 100%);
            animation: heroScanSweep 4.2s linear infinite;
        }

        .hero-holo-flash {
            animation: heroHoloFlash 0.35s ease-out;
        }

        @media (prefers-reduced-motion: reduce) {

            .hero-scanline,
            .hero-holo-flash {
                animation: none;
            }
        }

        @keyframes stackMarqueeLeft {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        @keyframes stackMarqueeRight {
            0% {
                transform: translateX(-50%);
            }

            100% {
                transform: translateX(0);
            }
        }

        .stack-marquee-mask {
            mask-image: linear-gradient(to right, transparent 0%, #000 8%, #000 92%, transparent 100%);
            -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 8%, #000 92%, transparent 100%);
        }

        .stack-track-left {
            display: flex;
            width: max-content;
            animation: stackMarqueeLeft 26s linear infinite;
        }

        .stack-track-right {
            display: flex;
            width: max-content;
            animation: stackMarqueeRight 30s linear infinite;
        }

        .stack-marquee-wrap:hover .stack-track-left,
        .stack-marquee-wrap:hover .stack-track-right,
        .stack-marquee-wrap:focus-within .stack-track-left,
        .stack-marquee-wrap:focus-within .stack-track-right {
            animation-play-state: paused;
        }

        @media (prefers-reduced-motion: reduce) {

            .stack-track-left,
            .stack-track-right {
                animation: none;
                flex-wrap: wrap;
                width: 100%;
            }
        }

        .section-reveal {
            opacity: 0;
            transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        .section-reveal[data-reveal="up"] {
            transform: translateY(44px);
        }

        .section-reveal[data-reveal="left"] {
            transform: translateX(-44px);
        }

        .section-reveal[data-reveal="right"] {
            transform: translateX(44px);
        }

        .section-reveal[data-reveal="zoom"] {
            transform: scale(0.95) translateY(20px);
        }

        .section-reveal.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        @media (prefers-reduced-motion: reduce) {
            .section-reveal {
                opacity: 1;
                transform: none;
                transition: none;
                will-change: auto;
            }
        }

        @keyframes searchIconPulse {

            0%,
            100% {
                transform: scale(1) rotate(0deg);
            }

            50% {
                transform: scale(1.16) rotate(-8deg);
            }
        }

        @keyframes searchShake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-4px);
            }

            75% {
                transform: translateX(4px);
            }
        }

        .search-box.is-focused .search-icon {
            color: #059669;
            animation: searchIconPulse 1.6s ease-in-out infinite;
        }

        .search-box.is-empty-result {
            animation: searchShake 0.32s ease-in-out;
            border-color: #f59e0b;
        }
    </style>
</head>

<body
    class="bg-white text-slate-800 font-sans antialiased overflow-x-clip selection:bg-emerald-600 selection:text-white">

    <!-- Welcome Toast (5 Detik) -->
    <div id="welcomeToast" role="status" aria-live="polite"
        class="fixed bottom-5 right-5 z-50 max-w-sm w-[calc(100%-2.5rem)] sm:w-96 rounded-2xl bg-[#062419] text-white border border-emerald-500/40 shadow-2xl shadow-emerald-950/60 overflow-hidden transition-all duration-500 ease-out opacity-0 translate-y-4 pointer-events-none">
        <div class="p-4 flex items-start gap-3">
            <span class="mt-1 w-2.5 h-2.5 rounded-full bg-emerald-400 shrink-0 animate-pulse"></span>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-bold text-emerald-300 tracking-wide">Selamat Datang</p>
                <p class="text-xs sm:text-sm text-slate-100 mt-0.5 leading-relaxed">
                    Halo! Terima kasih sudah berkunjung ke portofolio <span
                        class="font-semibold text-white">{{ $profile->full_name ?? 'M. Ilham' }}</span>.
                </p>
            </div>
            <button type="button" id="closeWelcomeToast" aria-label="Tutup pesan selamat datang"
                class="text-emerald-300/70 hover:text-white text-sm font-bold px-1.5 py-0.5 rounded-md hover:bg-emerald-900/60 transition-colors cursor-pointer">
                ✕
            </button>
        </div>
        <!-- Progress bar 5 detik -->
        <div class="h-1 w-full bg-emerald-950">
            <div id="welcomeToastBar" class="h-full bg-emerald-400 w-full"></div>
        </div>
    </div>

    <!-- 1. Header / Navbar (Sticky) -->
    <header
        class="sticky top-0 z-50 bg-[#062419]/95 backdrop-blur-md border-b border-emerald-900/60 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo & Subtitle -->
                <a href="#home" class="flex items-center gap-3 group min-w-0">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Logo {{ $profile->full_name ?? 'M. Ilham' }}"
                        class="w-9 h-9 object-contain shrink-0 group-hover:scale-105 transition-transform">
                    <div class="min-w-0">
                        <span
                            class="block text-base sm:text-lg font-bold text-white tracking-tight leading-snug truncate group-hover:text-emerald-300 transition-colors">{{ $profile->full_name ?? 'M. Ilham' }}</span>
                        <span
                            class="block text-xs font-medium text-emerald-300/80 tracking-wide truncate">{{ $profile->title ?? 'Web Developer & Desainer' }}</span>
                    </div>
                </a>

                <!-- Desktop Nav Menu -->
                <nav id="desktopNav" class="hidden lg:flex items-center gap-7">
                    <a href="#home" data-section="home"
                        class="nav-link is-active text-sm font-semibold text-emerald-400 border-b-2 border-emerald-400 pb-1 transition-colors">Home</a>
                    <a href="#about" data-section="about"
                        class="nav-link text-sm font-medium text-slate-300 hover:text-emerald-400 transition-colors pb-1">About</a>
                    <a href="#projects" data-section="projects"
                        class="nav-link text-sm font-medium text-slate-300 hover:text-emerald-400 transition-colors pb-1">Projects</a>
                    <a href="#experience" data-section="experience"
                        class="nav-link text-sm font-medium text-slate-300 hover:text-emerald-400 transition-colors pb-1">Experience</a>
                    <a href="#education" data-section="education"
                        class="nav-link text-sm font-medium text-slate-300 hover:text-emerald-400 transition-colors pb-1">Education</a>
                    <a href="#skills" data-section="skills"
                        class="nav-link text-sm font-medium text-slate-300 hover:text-emerald-400 transition-colors pb-1">Skills</a>
                    <a href="#notes" data-section="notes"
                        class="nav-link text-sm font-medium text-slate-300 hover:text-emerald-400 transition-colors pb-1">Notes</a>
                    <a href="#contact" data-section="contact"
                        class="nav-link text-sm font-medium text-slate-300 hover:text-emerald-400 transition-colors pb-1">Contact</a>
                </nav>

                <!-- Mobile / Tablet Hamburger Button -->
                <div class="flex items-center lg:hidden shrink-0">
                    <button id="mobileMenuBtn" type="button" aria-label="Buka menu navigasi" aria-expanded="false"
                        class="p-2.5 rounded-lg text-emerald-300 hover:text-white hover:bg-emerald-900/60 focus:outline-none focus:ring-2 focus:ring-emerald-400 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile & Tablet Dropdown Menu -->
        <div id="mobileMenu"
            class="hidden lg:hidden bg-[#062419] border-t border-emerald-900/80 px-4 pt-3 pb-5 space-y-1">
            <a href="#home"
                class="block px-3 py-2.5 rounded-md text-base font-semibold text-emerald-400 bg-emerald-950/70">Home</a>
            <a href="#about"
                class="block px-3 py-2.5 rounded-md text-base font-medium text-slate-200 hover:text-emerald-400 hover:bg-emerald-950/50">About</a>
            <a href="#projects"
                class="block px-3 py-2.5 rounded-md text-base font-medium text-slate-200 hover:text-emerald-400 hover:bg-emerald-950/50">Projects</a>
            <a href="#experience"
                class="block px-3 py-2.5 rounded-md text-base font-medium text-slate-200 hover:text-emerald-400 hover:bg-emerald-950/50">Experience</a>
            <a href="#education"
                class="block px-3 py-2.5 rounded-md text-base font-medium text-slate-200 hover:text-emerald-400 hover:bg-emerald-950/50">Education</a>
            <a href="#skills"
                class="block px-3 py-2.5 rounded-md text-base font-medium text-slate-200 hover:text-emerald-400 hover:bg-emerald-950/50">Skills</a>
            <a href="#notes"
                class="block px-3 py-2.5 rounded-md text-base font-medium text-slate-200 hover:text-emerald-400 hover:bg-emerald-950/50">Notes</a>
            <a href="#contact"
                class="block px-3 py-2.5 rounded-md text-base font-medium text-slate-200 hover:text-emerald-400 hover:bg-emerald-950/50">Contact</a>
        </div>
    </header>

    <!-- 2. Hero Section (Dark Emerald Background) -->
    <section id="home" class="relative bg-[#062419] text-white pt-10 sm:pt-14 pb-0 overflow-hidden">
        <!-- Subtle Glow & Foliage Ambience Elements -->
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-emerald-600/15 rounded-full blur-3xl pointer-events-none">
        </div>
        <div class="absolute top-1/3 -right-32 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-8 items-end">
                <!-- Left: Hero Text & CTAs -->
                <div class="lg:col-span-7 space-y-6 pb-12 sm:pb-16 lg:pb-20 pt-4">
                    @php
                        $fullName = $profile->full_name ?? 'M. Ilham,';
                        $commaPos = strpos($fullName, ',');
                        if ($commaPos !== false) {
                            $nameMain = trim(substr($fullName, 0, $commaPos));
                            $degree = trim(substr($fullName, $commaPos + 1));
                        } else {
                            $nameMain = $fullName;
                            $degree = '';
                        }
                    @endphp
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            <span
                                class="inline-block text-emerald-400 font-semibold text-lg sm:text-xl tracking-wide">Halo,
                                saya</span>
                            @if (!empty($profile->tagline))
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-xs font-medium shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                    <span>{{ $profile->tagline }}</span>
                                </span>
                            @endif
                        </div>
                        <h1 class="text-4xl sm:text-6xl font-extrabold text-white tracking-tight leading-tight">
                            {{ $nameMain }}@if ($degree)
                                , <span class="text-emerald-400">{{ $degree }}</span>
                            @endif
                        </h1>
                        <p class="text-xl sm:text-2xl font-bold text-slate-100 mt-2">
                            {{ $profile->title ?? 'Web Developer & Educator' }}</p>
                    </div>

                    <p class="text-slate-300 text-sm sm:text-base leading-relaxed max-w-xl">
                        {{ $profile->hero_bio ?? 'Saya membangun aplikasi web yang sederhana, fungsional, dan mudah digunakan. Selain itu, saya juga berbagi ilmu dan pengalaman di bidang pendidikan.' }}
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="#projects"
                            class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-medium text-sm sm:text-base px-6 py-3 rounded-lg shadow-lg shadow-emerald-950/60 hover:shadow-emerald-700/40 transition-all transform hover:-translate-y-0.5">
                            <svg class="w-4 h-4 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>
                            <span>Lihat Proyek</span>
                            <svg class="w-4 h-4 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                        <a href="#contact"
                            class="inline-flex items-center gap-2 bg-black/40 hover:bg-black/60 text-white font-medium text-sm sm:text-base px-6 py-3 rounded-lg border border-emerald-700/60 hover:border-emerald-500 transition-all transform hover:-translate-y-0.5">
                            <svg class="w-4 h-4 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>Hubungi Saya</span>
                        </a>
                    </div>

                    <!-- Social Icons Row -->
                    <div class="pt-6 border-t border-emerald-900/60 flex items-center gap-5">
                        @if (!empty($profile->github_url))
                            <a href="{{ $profile->github_url }}" target="_blank" rel="noopener noreferrer"
                                aria-label="GitHub {{ $profile->full_name ?? 'M. Ilham' }}"
                                class="text-slate-300 hover:text-white hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" />
                                </svg>
                            </a>
                        @endif

                        @if (!empty($profile->linkedin_url))
                            <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer"
                                aria-label="LinkedIn {{ $profile->full_name ?? 'M. Ilham' }}"
                                class="text-slate-300 hover:text-white hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 8.76a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.74v-8.37H5.07v8.37h2.78z" />
                                </svg>
                            </a>
                        @endif

                        @if (!empty($profile->youtube_url))
                            <a href="{{ $profile->youtube_url }}" target="_blank" rel="noopener noreferrer"
                                aria-label="YouTube {{ $profile->full_name ?? 'M. Ilham' }}"
                                class="text-slate-300 hover:text-white hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                                </svg>
                            </a>
                        @endif

                        @if (!empty($profile->whatsapp_url))
                            <a href="{{ $profile->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                                aria-label="WhatsApp {{ $profile->full_name ?? 'M. Ilham' }}"
                                class="text-slate-300 hover:text-white hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.66c-.19-.09-1.12-.55-1.3-.61-.17-.07-.3-.1-.42.09-.13.19-.49.61-.6.74-.11.13-.23.15-.42.05-.19-.09-.81-.3-1.55-.95-.57-.51-.96-1.14-1.07-1.33-.11-.19-.01-.3.08-.39.09-.09.19-.23.29-.34.09-.12.13-.2.19-.34.07-.13.03-.25-.02-.34-.05-.1-.42-1.01-.58-1.39-.15-.36-.31-.31-.42-.32h-.36c-.13 0-.34.05-.52.25-.18.19-.68.66-.68 1.62 0 .95.69 1.88.79 2.01.1.13 1.37 2.09 3.32 2.93.46.2.83.32 1.11.41.47.15.89.13 1.23.08.38-.06 1.12-.46 1.28-.9.16-.45.16-.83.11-.91-.05-.08-.18-.13-.37-.22z" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Right: Profile Photo (Sembunyi di mobile/sm/md, tampil bergerak & interaktif di lg/xl) -->
                <div class="hidden lg:flex lg:col-span-5 justify-end items-end self-end relative">
                    <div id="heroPhotoStage"
                        class="hero-float-active relative w-full max-w-[440px] xl:max-w-[470px] flex flex-col items-center justify-end group cursor-pointer select-none"
                        role="button" tabindex="0"
                        aria-label="Klik untuk mengganti mode interaktif foto profil {{ $profile->full_name ?? 'M. Ilham,' }}">
                        <!-- Cincin cahaya lembut berdenyut -->
                        <div id="heroPhotoAura"
                            class="hero-aura-active w-72 h-72 xl:w-80 xl:h-80 rounded-full bg-emerald-500/20 blur-2xl absolute bottom-8 pointer-events-none transition-all duration-300 group-hover:bg-emerald-400/30">
                        </div>

                        <!-- Bingkai menyatu dengan latar #062419 + aksen sudut futuristik -->
                        <div id="heroFrameBox"
                            class="relative w-full rounded-t-[2.25rem] border-t border-x border-emerald-400/20 bg-gradient-to-b from-emerald-500/10 via-emerald-950/20 to-[#062419] pt-3 px-2 shadow-2xl shadow-black/40 transition-all duration-300 group-hover:border-emerald-400/50 overflow-hidden">

                            <!-- Aksen sudut HUD -->
                            <span
                                class="pointer-events-none absolute top-3 left-3 w-4 h-4 border-t-2 border-l-2 border-emerald-400/60 rounded-tl-md transition-all duration-300 group-hover:w-6 group-hover:h-6 group-hover:border-emerald-300"></span>
                            <span
                                class="pointer-events-none absolute top-3 right-3 w-4 h-4 border-t-2 border-r-2 border-emerald-400/60 rounded-tr-md transition-all duration-300 group-hover:w-6 group-hover:h-6 group-hover:border-emerald-300"></span>

                            <!-- Sorotan kursor (spotlight) di dalam bingkai -->
                            <div id="heroCursorGlow"
                                class="pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10"
                                style="background: radial-gradient(circle at 50% 35%, rgba(52, 211, 153, 0.22), transparent 62%);">
                            </div>

                            <!-- Garis scanline halus -->
                            <div id="heroScanOverlay"
                                class="hero-scanline pointer-events-none absolute inset-x-0 top-0 h-28 z-10">
                            </div>

                            <img id="heroAvatarImg" src="{{ $profile->avatar_url }}"
                                alt="{{ $profile->full_name ?? 'M. Ilham,' }}"
                                class="hero-photo-mask relative z-0 w-full max-w-full h-[450px] xl:h-[490px] object-cover object-top rounded-t-[1.85rem] block transition-transform duration-300 ease-out will-change-transform">
                        </div>

                        <!-- Pill status interaktif saat diklik -->
                        <div id="heroMotionBadge"
                            class="mb-5 -mt-3 z-20 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#083022]/95 border border-emerald-400/35 text-emerald-200 text-xs font-medium shadow-lg backdrop-blur-sm transition-all duration-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                            <span id="heroMotionLabel">HUD Scan · Klik</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Tentang Saya & Tech Stack (Background Putih) -->
    <section id="about" data-reveal="left" class="bg-white py-16 lg:py-24 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                <!-- Left: Tentang Saya -->
                <div class="lg:col-span-7 space-y-6">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-8 h-1 bg-emerald-600 rounded-full inline-block"></span>
                            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Tentang
                                Saya</span>
                        </div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Siapa Saya?</h2>
                    </div>

                    @if (!empty($profile->about_description))
                        <div class="text-slate-600 text-sm sm:text-base leading-relaxed space-y-4">
                            {!! nl2br(e($profile->about_description)) !!}
                        </div>
                    @else
                        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                            Saya adalah seorang <strong class="font-semibold text-slate-900">Web Developer</strong> dan
                            pendidik yang memiliki ketertarikan pada pengembangan aplikasi berbasis web, khususnya
                            menggunakan Laravel, PHP, MySQL, Bootstrap, Tailwind CSS, dan JavaScript.
                        </p>
                        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                            Selain mengembangkan aplikasi, saya juga memiliki pengalaman di bidang pendidikan dan
                            pengelolaan sistem informasi di lingkungan pendidikan dan pesantren.
                        </p>
                    @endif

                    @if (!empty($profile->about_highlight))
                        <div
                            class="bg-emerald-50/80 border border-emerald-100 rounded-xl p-4 sm:p-5 flex items-center gap-4 mt-6 shadow-xs">
                            <div
                                class="w-12 h-12 rounded-lg bg-emerald-600/10 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-7 h-7 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 14l9-5-9-5-9 5 9 5z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14v7" />
                                </svg>
                            </div>
                            <p class="text-xs sm:text-sm font-semibold text-emerald-950 leading-snug">
                                {{ $profile->about_highlight }}
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Right: Tech Stack Card -->
                <div class="lg:col-span-5">
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-8 shadow-sm">
                        <div class="flex items-center justify-between pb-5 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <div
                                    class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                    <svg class="w-5 h-5 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-slate-900">Tech Stack</h3>
                            </div>
                            <span id="selectedSkillBadge"
                                class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/70 transition-all duration-200">
                                11 Tools
                            </span>
                        </div>

                        <!-- 11 Skill Icons Marquee (Baris 1 ke kiri, Baris 2 ke kanan) -->
                        <div id="techStackGrid"
                            class="stack-marquee-wrap stack-marquee-mask overflow-hidden pt-5 space-y-3">
                            <!-- Baris 1: Geser ke kiri (Laravel, PHP, MySQL, JavaScript, Node.js, React x2) -->
                            <div class="stack-track-left gap-3">
                                <!-- Set A -->
                                <div class="flex items-center gap-3 shrink-0">
                                    <button type="button" data-skill="Laravel"
                                        data-desc="Framework utama untuk membangun aplikasi web terstruktur, REST API, dan sistem informasi akademik/instansi."
                                        data-filter="Laravel"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-red-200 hover:bg-red-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-red-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#FF2D20"
                                                stroke-width="1.8" stroke-linejoin="round">
                                                <path d="M3 7l6-3.5 6 3.5v7L9 17.5 3 14V7z" />
                                                <path d="M9 10.5l6-3.5 6 3.5v7l-6 3.5-6-3.5v-7z" />
                                                <path d="M9 10.5v7M15 14l6-3.5" />
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">Laravel</span>
                                    </button>

                                    <button type="button" data-skill="PHP"
                                        data-desc="Bahasa server-side untuk logika bisnis, autentikasi, pemrosesan form, dan integrasi database."
                                        data-filter="Laravel"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-indigo-200 hover:bg-indigo-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#777BB4">
                                                <ellipse cx="12" cy="12" rx="10.5"
                                                    ry="6.2" />
                                                <text x="12" y="14.4" text-anchor="middle" fill="#FFFFFF"
                                                    font-size="7.2" font-weight="800" font-family="sans-serif"
                                                    letter-spacing="0.4">PHP</text>
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">PHP</span>
                                    </button>

                                    <button type="button" data-skill="MySQL"
                                        data-desc="Database relasional untuk perancangan skema data, relasi tabel, indexing, dan laporan terstruktur."
                                        data-filter="Laravel"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-sky-200 hover:bg-sky-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-sky-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#00758F"
                                                stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                <ellipse cx="12" cy="6" rx="7.5"
                                                    ry="3" />
                                                <path d="M4.5 6v6c0 1.66 3.36 3 7.5 3s7.5-1.34 7.5-3V6" />
                                                <path d="M4.5 12v6c0 1.66 3.36 3 7.5 3s7.5-1.34 7.5-3v-6" />
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">MySQL</span>
                                    </button>

                                    <button type="button" data-skill="JavaScript"
                                        data-desc="Interaktivitas antarmuka, validasi sisi klien, permintaan AJAX/API, dan manipulasi DOM responsif."
                                        data-filter="All"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-yellow-200 hover:bg-yellow-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-yellow-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <div
                                                class="w-5 h-5 bg-[#F7DF1E] rounded text-slate-900 font-extrabold text-[10px] flex items-center justify-center">
                                                JS
                                            </div>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">JavaScript</span>
                                    </button>

                                    <button type="button" data-skill="Node.js"
                                        data-desc="Runtime JavaScript di sisi server untuk membangun API cepat, layanan backend, dan tooling aplikasi modern."
                                        data-filter="All"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-green-200 hover:bg-green-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-green-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#339933"
                                                stroke-width="1.9" stroke-linejoin="round">
                                                <path d="M12 2.5l8.5 4.9v9.2L12 21.5l-8.5-4.9V7.4L12 2.5z" />
                                                <text x="12" y="14.6" text-anchor="middle" fill="#339933"
                                                    stroke="none" font-size="6.8" font-weight="800"
                                                    font-family="sans-serif">JS</text>
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">Node.js</span>
                                    </button>

                                    <button type="button" data-skill="React"
                                        data-desc="Library JavaScript untuk membangun antarmuka pengguna (UI) interaktif berbasis komponen yang reusable."
                                        data-filter="All"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-cyan-200 hover:bg-cyan-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-cyan-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#06B6D4"
                                                stroke-width="1.5">
                                                <circle cx="12" cy="12" r="2" fill="#06B6D4"
                                                    stroke="none" />
                                                <ellipse cx="12" cy="12" rx="10"
                                                    ry="4" />
                                                <ellipse cx="12" cy="12" rx="10" ry="4"
                                                    transform="rotate(60 12 12)" />
                                                <ellipse cx="12" cy="12" rx="10" ry="4"
                                                    transform="rotate(120 12 12)" />
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">React</span>
                                    </button>
                                </div>

                                <!-- Set B (Duplikat untuk loop mulus) -->
                                <div class="flex items-center gap-3 shrink-0" aria-hidden="true">
                                    <button type="button" tabindex="-1" data-skill="Laravel"
                                        data-desc="Framework utama untuk membangun aplikasi web terstruktur, REST API, dan sistem informasi akademik/instansi."
                                        data-filter="Laravel"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-red-200 hover:bg-red-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-red-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#FF2D20"
                                                stroke-width="1.8" stroke-linejoin="round">
                                                <path d="M3 7l6-3.5 6 3.5v7L9 17.5 3 14V7z" />
                                                <path d="M9 10.5l6-3.5 6 3.5v7l-6 3.5-6-3.5v-7z" />
                                                <path d="M9 10.5v7M15 14l6-3.5" />
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">Laravel</span>
                                    </button>

                                    <button type="button" tabindex="-1" data-skill="PHP"
                                        data-desc="Bahasa server-side untuk logika bisnis, autentikasi, pemrosesan form, dan integrasi database."
                                        data-filter="Laravel"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-indigo-200 hover:bg-indigo-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#777BB4">
                                                <ellipse cx="12" cy="12" rx="10.5"
                                                    ry="6.2" />
                                                <text x="12" y="14.4" text-anchor="middle" fill="#FFFFFF"
                                                    font-size="7.2" font-weight="800" font-family="sans-serif"
                                                    letter-spacing="0.4">PHP</text>
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">PHP</span>
                                    </button>

                                    <button type="button" tabindex="-1" data-skill="MySQL"
                                        data-desc="Database relasional untuk perancangan skema data, relasi tabel, indexing, dan laporan terstruktur."
                                        data-filter="Laravel"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-sky-200 hover:bg-sky-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-sky-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#00758F"
                                                stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                                <ellipse cx="12" cy="6" rx="7.5"
                                                    ry="3" />
                                                <path d="M4.5 6v6c0 1.66 3.36 3 7.5 3s7.5-1.34 7.5-3V6" />
                                                <path d="M4.5 12v6c0 1.66 3.36 3 7.5 3s7.5-1.34 7.5-3v-6" />
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">MySQL</span>
                                    </button>

                                    <button type="button" tabindex="-1" data-skill="JavaScript"
                                        data-desc="Interaktivitas antarmuka, validasi sisi klien, permintaan AJAX/API, dan manipulasi DOM responsif."
                                        data-filter="All"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-yellow-200 hover:bg-yellow-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-yellow-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <div
                                                class="w-5 h-5 bg-[#F7DF1E] rounded text-slate-900 font-extrabold text-[10px] flex items-center justify-center">
                                                JS
                                            </div>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">JavaScript</span>
                                    </button>

                                    <button type="button" tabindex="-1" data-skill="Node.js"
                                        data-desc="Runtime JavaScript di sisi server untuk membangun API cepat, layanan backend, dan tooling aplikasi modern."
                                        data-filter="All"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-green-200 hover:bg-green-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-green-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#339933"
                                                stroke-width="1.9" stroke-linejoin="round">
                                                <path d="M12 2.5l8.5 4.9v9.2L12 21.5l-8.5-4.9V7.4L12 2.5z" />
                                                <text x="12" y="14.6" text-anchor="middle" fill="#339933"
                                                    stroke="none" font-size="6.8" font-weight="800"
                                                    font-family="sans-serif">JS</text>
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">Node.js</span>
                                    </button>

                                    <button type="button" tabindex="-1" data-skill="React"
                                        data-desc="Library JavaScript untuk membangun antarmuka pengguna (UI) interaktif berbasis komponen yang reusable."
                                        data-filter="All"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-cyan-200 hover:bg-cyan-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-cyan-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#06B6D4"
                                                stroke-width="1.5">
                                                <circle cx="12" cy="12" r="2" fill="#06B6D4"
                                                    stroke="none" />
                                                <ellipse cx="12" cy="12" rx="10"
                                                    ry="4" />
                                                <ellipse cx="12" cy="12" rx="10" ry="4"
                                                    transform="rotate(60 12 12)" />
                                                <ellipse cx="12" cy="12" rx="10" ry="4"
                                                    transform="rotate(120 12 12)" />
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">React</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Baris 2: Geser ke kanan (Bootstrap, Tailwind CSS, Git, VS Code, GitHub x2) -->
                            <div class="stack-track-right gap-3">
                                <!-- Set A -->
                                <div class="flex items-center gap-3 shrink-0">
                                    <button type="button" data-skill="Bootstrap"
                                        data-desc="Komponen UI siap pakai dan layout grid untuk pengembangan dashboard serta aplikasi internal yang cepat."
                                        data-filter="Bootstrap"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-purple-200 hover:bg-purple-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-purple-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#7952B3">
                                                <rect x="3" y="3" width="18" height="18" rx="4" />
                                                <text x="12" y="15.5" text-anchor="middle" fill="#FFFFFF"
                                                    font-size="11" font-weight="800"
                                                    font-family="sans-serif">B</text>
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">Bootstrap</span>
                                    </button>

                                    <button type="button" data-skill="Tailwind CSS"
                                        data-desc="Utility-first CSS untuk membangun desain modern, konsisten, dan responsif di berbagai ukuran layar."
                                        data-filter="Tailwind"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-sky-200 hover:bg-sky-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-sky-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#06B6D4">
                                                <path
                                                    d="M12 6c-2.67 0-4.33 1.33-5 4 1-1.33 2.17-1.83 3.5-1.5.76.19 1.31.74 1.91 1.35C13.38 10.85 14.52 12 17 12c2.67 0 4.33-1.33 5-4-1 1.33-2.17 1.83-3.5 1.5-.76-.19-1.31-.74-1.91-1.35C15.62 7.15 14.48 6 12 6zm-5 6c-2.67 0-4.33 1.33-5 4 1-1.33 2.17-1.83 3.5-1.5.76.19 1.31.74 1.91 1.35C8.38 16.85 9.52 18 12 18c2.67 0 4.33-1.33 5-4-1 1.33-2.17 1.83-3.5 1.5-.76-.19-1.31-.74-1.91-1.35C10.62 13.15 9.48 12 7 12z" />
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">Tailwind
                                            CSS</span>
                                    </button>

                                    <button type="button" data-skill="Git"
                                        data-desc="Version control untuk mengelola riwayat perubahan kode, branching fitur, dan kolaborasi repositori."
                                        data-filter="All"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-orange-200 hover:bg-orange-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#F05032">
                                                <path
                                                    d="M21.7 11.3l-9-9c-.4-.4-1-.4-1.4 0L9.9 3.7l2.3 2.3c.4-.1.9 0 1.2.3.4.4.5 1 .3 1.5l2.2 2.2c.5-.2 1.1-.1 1.5.3.6.6.6 1.5 0 2.1-.6.6-1.5.6-2.1 0-.4-.4-.5-1-.3-1.5L12.9 8.7v4.8c.2.1.3.3.4.5.6.6.6 1.5 0 2.1-.6.6-1.5.6-2.1 0-.6-.6-.6-1.5 0-2.1.2-.2.4-.4.7-.5V8.6c-.3-.1-.5-.3-.7-.5-.4-.4-.5-1-.3-1.5L8.5 4.3 2.3 10.5c-.4.4-.4 1 0 1.4l9 9c.4.4 1 .4 1.4 0l9-9c.4-.4.4-1 0-1.4z" />
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">Git</span>
                                    </button>

                                    <button type="button" data-skill="VS Code"
                                        data-desc="Editor kode utama dengan ekstensi produktivitas, debugging, dan terminal terintegrasi."
                                        data-filter="All"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-blue-200 hover:bg-blue-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#007ACC">
                                                <path
                                                    d="M17.2 2.4l4.3 2.1v15l-4.3 2.1L7.6 12l9.6-9.6zm0 4.3L12.1 12l5.1 5.3V6.7zM6.1 10.5l-3.6 2.8 3.6 2.8v-5.6z" />
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">VS
                                            Code</span>
                                    </button>

                                    <button type="button" data-skill="GitHub"
                                        data-desc="Platform kolaborasi dan hosting repositori Git untuk mengelola source code, pull request, dan dokumentasi proyek."
                                        data-filter="All"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-slate-300 hover:bg-slate-100/70 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5 fill-slate-900" viewBox="0 0 24 24">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" />
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">GitHub</span>
                                    </button>
                                </div>

                                <!-- Set B (Duplikat untuk loop mulus) -->
                                <div class="flex items-center gap-3 shrink-0" aria-hidden="true">
                                    <button type="button" tabindex="-1" data-skill="Bootstrap"
                                        data-desc="Komponen UI siap pakai dan layout grid untuk pengembangan dashboard serta aplikasi internal yang cepat."
                                        data-filter="Bootstrap"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-purple-200 hover:bg-purple-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-purple-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#7952B3">
                                                <rect x="3" y="3" width="18" height="18" rx="4" />
                                                <text x="12" y="15.5" text-anchor="middle" fill="#FFFFFF"
                                                    font-size="11" font-weight="800"
                                                    font-family="sans-serif">B</text>
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">Bootstrap</span>
                                    </button>

                                    <button type="button" tabindex="-1" data-skill="Tailwind CSS"
                                        data-desc="Utility-first CSS untuk membangun desain modern, konsisten, dan responsif di berbagai ukuran layar."
                                        data-filter="Tailwind"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-sky-200 hover:bg-sky-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-sky-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#06B6D4">
                                                <path
                                                    d="M12 6c-2.67 0-4.33 1.33-5 4 1-1.33 2.17-1.83 3.5-1.5.76.19 1.31.74 1.91 1.35C13.38 10.85 14.52 12 17 12c2.67 0 4.33-1.33 5-4-1 1.33-2.17 1.83-3.5 1.5-.76-.19-1.31-.74-1.91-1.35C15.62 7.15 14.48 6 12 6zm-5 6c-2.67 0-4.33 1.33-5 4 1-1.33 2.17-1.83 3.5-1.5.76.19 1.31.74 1.91 1.35C8.38 16.85 9.52 18 12 18c2.67 0 4.33-1.33 5-4-1 1.33-2.17 1.83-3.5 1.5-.76-.19-1.31-.74-1.91-1.35C10.62 13.15 9.48 12 7 12z" />
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">Tailwind
                                            CSS</span>
                                    </button>

                                    <button type="button" tabindex="-1" data-skill="Git"
                                        data-desc="Version control untuk mengelola riwayat perubahan kode, branching fitur, dan kolaborasi repositori."
                                        data-filter="All"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-orange-200 hover:bg-orange-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#F05032">
                                                <path
                                                    d="M21.7 11.3l-9-9c-.4-.4-1-.4-1.4 0L9.9 3.7l2.3 2.3c.4-.1.9 0 1.2.3.4.4.5 1 .3 1.5l2.2 2.2c.5-.2 1.1-.1 1.5.3.6.6.6 1.5 0 2.1-.6.6-1.5.6-2.1 0-.4-.4-.5-1-.3-1.5L12.9 8.7v4.8c.2.1.3.3.4.5.6.6.6 1.5 0 2.1-.6.6-1.5.6-2.1 0-.6-.6-.6-1.5 0-2.1.2-.2.4-.4.7-.5V8.6c-.3-.1-.5-.3-.7-.5-.4-.4-.5-1-.3-1.5L8.5 4.3 2.3 10.5c-.4.4-.4 1 0 1.4l9 9c.4.4 1 .4 1.4 0l9-9c.4-.4.4-1 0-1.4z" />
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">Git</span>
                                    </button>

                                    <button type="button" tabindex="-1" data-skill="VS Code"
                                        data-desc="Editor kode utama dengan ekstensi produktivitas, debugging, dan terminal terintegrasi."
                                        data-filter="All"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-blue-200 hover:bg-blue-50/40 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#007ACC">
                                                <path
                                                    d="M17.2 2.4l4.3 2.1v15l-4.3 2.1L7.6 12l9.6-9.6zm0 4.3L12.1 12l5.1 5.3V6.7zM6.1 10.5l-3.6 2.8 3.6 2.8v-5.6z" />
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">VS
                                            Code</span>
                                    </button>

                                    <button type="button" tabindex="-1" data-skill="GitHub"
                                        data-desc="Platform kolaborasi dan hosting repositori Git untuk mengelola source code, pull request, dan dokumentasi proyek."
                                        data-filter="All"
                                        class="tech-item inline-flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-white hover:border-slate-300 hover:bg-slate-100/70 active:scale-95 focus-visible:ring-2 focus-visible:ring-emerald-500 transition-all duration-200 group cursor-pointer shrink-0">
                                        <div
                                            class="tech-icon w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center p-1.5 group-hover:scale-110 transition-transform duration-200">
                                            <svg class="w-5 h-5 fill-slate-900" viewBox="0 0 24 24">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" />
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-semibold text-slate-700 group-hover:text-slate-900 whitespace-nowrap">GitHub</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Panel Detail Skill Saat Diklik -->
                        <div id="skillDetailBox"
                            class="hidden mt-5 pt-4 border-t border-slate-100 bg-emerald-50/60 rounded-xl p-3.5 transition-all">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p id="skillDetailTitle" class="text-xs font-bold text-emerald-900"></p>
                                    <p id="skillDetailDesc" class="text-xs text-slate-600 mt-1 leading-relaxed"></p>
                                </div>
                                <button type="button" id="clearSkillSelection"
                                    class="text-[11px] font-semibold text-emerald-700 hover:text-emerald-900 shrink-0 cursor-pointer">
                                    Reset
                                </button>
                            </div>
                            <a href="#projects" id="skillProjectLink"
                                class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 hover:underline mt-2">
                                <span>Saring proyek terkait</span>
                                <span>→</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Featured Projects / Proyek Unggulan (Background Netral/Slate) -->
    <section id="projects" data-reveal="up" class="bg-slate-50 py-16 lg:py-24 border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-8 h-1 bg-emerald-600 rounded-full inline-block"></span>
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Proyek
                            Unggulan</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Featured Projects
                    </h2>
                </div>
                <button type="button" id="resetProjectFilterBtn"
                    class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700 hover:text-emerald-800 transition-colors group cursor-pointer self-start sm:self-auto">
                    <span>Tampilkan Semua Proyek</span>
                    <span class="transform group-hover:translate-x-1 transition-transform">→</span>
                </button>
            </div>

            <!-- Interactive Filter Pills & Search -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-8">
                <div id="projectFilterBar" class="flex flex-wrap items-center gap-2">
                    <button type="button" data-filter="All"
                        class="project-filter-btn is-active px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-700 text-white shadow-xs transition-colors cursor-pointer">
                        <span id="allProjectsLabel">Semua</span>
                    </button>
                    <button type="button" data-filter="Laravel"
                        class="project-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-emerald-300 hover:text-emerald-700 transition-colors cursor-pointer">
                        Laravel
                    </button>
                    <button type="button" data-filter="Tailwind"
                        class="project-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-emerald-300 hover:text-emerald-700 transition-colors cursor-pointer">
                        Tailwind
                    </button>
                    <button type="button" data-filter="Bootstrap"
                        class="project-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-emerald-300 hover:text-emerald-700 transition-colors cursor-pointer">
                        Bootstrap
                    </button>
                    <button type="button" data-filter="Edukasi"
                        class="project-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:border-emerald-300 hover:text-emerald-700 transition-colors cursor-pointer">
                        Sekolah &amp; Pesantren
                    </button>
                </div>

                <div id="projectSearchBox"
                    class="search-box w-full md:w-72 flex items-center gap-2.5 px-3 py-2 rounded-lg bg-white border border-slate-300 shadow-xs focus-within:border-emerald-600 focus-within:ring-2 focus-within:ring-emerald-600/20 transition-all">
                    <svg width="16" height="16"
                        class="search-icon w-4 h-4 text-slate-400 shrink-0 transition-colors" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" id="projectSearchInput" placeholder="Cari proyek atau fitur..."
                        aria-label="Cari proyek"
                        class="w-full text-xs bg-transparent text-slate-800 placeholder-slate-500 focus:outline-none">
                    <button type="button" id="clearSearchBtn" aria-label="Hapus pencarian"
                        class="hidden text-slate-400 hover:text-slate-700 text-xs font-bold px-1 rounded cursor-pointer transition-colors">
                        ✕
                    </button>
                </div>
            </div>

            <!-- Responsive Cards Grid -->
            <div id="projectsGrid" class="grid grid-cols-1 gap-6">
                <!-- Card 1: SINOPSIS OSIS SMKNAA -->
                <div data-tags="Laravel MySQL Bootstrap Edukasi"
                    class="project-card bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group">
                    <div class="relative overflow-hidden aspect-video bg-slate-100">
                        <img src="{{ asset('assets/images/project-sinopsis.png') }}"
                            alt="Sistem Pengelola Data OSIS SMKNAA"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3
                                class="text-base font-bold text-slate-900 mb-1.5 line-clamp-1 group-hover:text-emerald-700 transition-colors">
                                Sistem Pengelola Data OSIS SMKNAA
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed mb-4 line-clamp-2">
                                Sistem informasi untuk mengelola Data OSIS SMK Nurul Abror Al - Robbaniyin.
                            </p>
                            <div class="flex flex-wrap gap-1.5 mb-5">
                                <span
                                    class="text-[11px] font-medium bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">Laravel
                                    12</span>
                                <span
                                    class="text-[11px] font-medium bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">MySQL</span>
                                <span
                                    class="text-[11px] font-medium bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">Bootstrap
                                    5</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                            <button type="button" data-title="Sistem Pengelola Data OSIS SMKNAA"
                                data-desc="Sistem informasi untuk mengelola data pengurus OSIS, monitoring kegiatan, penyimpanan berkas, dan evaluasi kegiatan OSIS."
                                data-img="{{ asset('assets/images/project-sinopsis.png') }}"
                                class="btn-demo flex-1 bg-emerald-700 hover:bg-emerald-600 text-white text-xs font-semibold py-2 px-3 rounded-lg text-center transition-colors cursor-pointer">
                                Lihat Demo
                            </button>
                            <a href="https://github.com/osissmknaaoffice-arch" target="_blank"
                                rel="noopener noreferrer"
                                class="flex items-center justify-center gap-1.5 bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold py-2 px-3 rounded-lg transition-colors">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" />
                                </svg>
                                <span>GitHub</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty Filter State -->
            <div id="emptyProjectState"
                class="hidden text-center py-10 px-4 bg-white rounded-2xl border border-dashed border-slate-200 mt-6">
                <p class="text-sm font-semibold text-slate-700">Tidak ada proyek yang cocok dengan filter/pencarian.
                </p>
                <button type="button" id="emptyResetBtn"
                    class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 px-4 py-2 rounded-lg transition-colors cursor-pointer">
                    Tampilkan Semua Proyek
                </button>
            </div>
        </div>
    </section>

    <!-- 5. Info Section (4 Kolom Sejajar dalam 1 Baris di Desktop) -->
    <section class="bg-white py-16 lg:py-20 border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-7 items-start">

                <!-- Kolom 1: Pengalaman Kerja -->
                <div id="experience" data-reveal="left" class="space-y-6">
                    <div class="flex items-center gap-2">
                        <div
                            class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Pengalaman Kerja</h3>
                    </div>

                    <div class="space-y-6 relative pl-5 border-l-2 border-slate-100">
                        <div class="relative">
                            <span
                                class="absolute -left-[27px] top-1.5 w-3 h-3 rounded-full bg-emerald-600 ring-4 ring-emerald-100"></span>
                            <span class="block text-xs font-semibold text-slate-400">2022 – Sekarang</span>
                            <h4 class="text-xs font-bold text-slate-900 mt-0.5">Web Developer / Programmer</h4>
                            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Pengembangan aplikasi berbasis
                                web.</p>
                        </div>
                    </div>

                    <a href="#contact"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:text-emerald-800 hover:underline pt-2">
                        <span>Lihat Detail</span>
                        <span>→</span>
                    </a>
                </div>

                <!-- Kolom 2: Pendidikan & Sertifikasi -->
                <div id="education" data-reveal="up" class="space-y-6">
                    <div class="flex items-center gap-2">
                        <div
                            class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Pendidikan</h3>
                    </div>

                    <div class="space-y-2 relative pl-5 border-l-2 border-slate-100">
                        <div class="relative">
                            <span
                                class="absolute -left-[27px] top-1.5 w-3 h-3 rounded-full bg-emerald-600 ring-4 ring-emerald-100"></span>
                            <h4 class="text-xs font-bold text-slate-900">MI Al Madinah FU</h4>
                            <span class="block text-[11px] text-slate-400 mt-0.5">2016 – 2022</span>
                        </div>

                        <div class="relative">
                            <span
                                class="absolute -left-[27px] top-1.5 w-3 h-3 rounded-full bg-emerald-600 ring-4 ring-emerald-100"></span>
                            <h4 class="text-xs font-bold text-slate-900">SMP Nurul Abror Al Robbaniyin</h4>
                            <span class="block text-[11px] text-slate-400 mt-0.5">2022 – 2025</span>
                        </div>

                        <div class="relative">
                            <span
                                class="absolute -left-[27px] top-1.5 w-3 h-3 rounded-full bg-emerald-600 ring-4 ring-emerald-100"></span>
                            <h4 class="text-xs font-bold text-slate-900">SMK Nurul Abror Al Robbaniyin</h4>
                            <p class="text-xs text-slate-600 mt-0.5">RPL (Rekayasa Perangkat Lunak)</p>
                            <span class="block text-[11px] text-slate-400 mt-0.5">2025 – Sekarang</span>
                        </div>
                    </div>

                    <div class="pt-2">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-3">Prestasi &amp;
                            Pelatihan</h4>
                        <ul class="space-y-2.5">
                            <li class="flex items-center gap-2 text-xs text-slate-700">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Juara 2 LKS Tingkat Kabupaten Banyuwangi 2026</span>
                            </li>
                        </ul>
                    </div>

                    <a href="#contact"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:text-emerald-800 hover:underline pt-2">
                        <span>Lihat Detail</span>
                        <span>→</span>
                    </a>
                </div>

                <!-- Kolom 3: Skills -->
                <div id="skills" data-reveal="right" class="space-y-5">
                    <div class="flex items-center gap-2">
                        <div
                            class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Skills</h3>
                    </div>

                    <div class="space-y-3.5">
                        <div>
                            <div class="flex justify-between text-xs font-semibold text-slate-700 mb-1">
                                <span>Laravel</span>
                                <span class="text-emerald-700">92%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-emerald-600 h-1.5 rounded-full w-[92%]"></div>
                            </div>
                        </div>
                    </div>

                    <a href="#projects"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:text-emerald-800 hover:underline pt-1">
                        <span>Lihat Detail</span>
                        <span>→</span>
                    </a>
                </div>

                <!-- Kolom 4: Notes -->
                <div id="notes" data-reveal="zoom" class="space-y-4">
                    <div class="flex items-center gap-2">
                        <div
                            class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Notes</h3>
                    </div>

                    <p class="text-xs text-slate-500 leading-relaxed">
                        Catatan, tutorial, dan pengalaman seputar pengembangan web, teknologi, dan pendidikan.
                    </p>

                    <div class="space-y-3.5 pt-1">
                        <button type="button" data-note-title="Cara Deploy Laravel ke Hosting dengan Mudah"
                            data-note-date="12 Mei 2025"
                            data-note-summary="Panduan praktis menyiapkan environment production, konfigurasi .env, migrasi database, serta mengarahkan document root ke folder public saat deploy aplikasi Laravel ke shared hosting atau VPS."
                            class="note-item w-full text-left flex items-start gap-3 group cursor-pointer rounded-lg p-1 -mx-1 hover:bg-slate-50 transition-colors">
                            <div
                                class="w-12 h-12 rounded-lg overflow-hidden bg-slate-900 shrink-0 border border-slate-200">
                                <img src="{{ asset('assets/images/note-deploy.svg') }}"
                                    alt="Cara Deploy Laravel ke Hosting"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            </div>
                            <div>
                                <h4
                                    class="text-xs font-bold text-slate-900 group-hover:text-emerald-700 transition-colors leading-snug line-clamp-2">
                                    Cara Deploy Laravel ke Hosting dengan Mudah
                                </h4>
                                <span class="block text-[11px] text-slate-400 mt-1">12 Mei 2025</span>
                            </div>
                        </button>
                    </div>

                    <a href="#notes"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:text-emerald-800 hover:underline pt-2">
                        <span>Lihat Semua Notes</span>
                        <span>→</span>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" data-reveal="up" class="bg-slate-50/80 py-16 border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

                <!-- Left: Heading + Direct Contact Cards -->
                <div class="lg:col-span-5 space-y-5">
                    <div class="space-y-2.5">
                        <div
                            class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/70 text-emerald-700 text-[11px] font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                            <span>Hubungi Saya</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-xl tracking-tight">Mari Diskusi Project</h3>
                        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                            Punya project atau ingin berdiskusi mengenai pengembangan aplikasi? Kirim pesan atau hubungi
                            lewat kanal berikut.
                        </p>
                    </div>

                    <div class="space-y-2.5 text-xs">
                        @if (!empty(trim((string) ($profile->phone ?? ''))))
                            <div
                                class="bg-white rounded-xl border border-slate-200/90 hover:border-emerald-300 px-3.5 py-2.5 flex items-center justify-between gap-3 transition-colors">
                                <a href="{{ $profile->whatsapp_url ?? '#' }}" target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex items-center gap-3 text-slate-700 hover:text-emerald-700 transition-colors min-w-0">
                                    <span
                                        class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                            <path
                                                d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.66c-.19-.09-1.12-.55-1.3-.61-.17-.07-.3-.1-.42.09-.13.19-.49.61-.6.74-.11.13-.23.15-.42.05-.19-.09-.81-.3-1.55-.95-.57-.51-.96-1.14-1.07-1.33-.11-.19-.01-.3.08-.39.09-.09.19-.23.29-.34.09-.12.13-.2.19-.34.07-.13.03-.25-.02-.34-.05-.1-.42-1.01-.58-1.39-.15-.36-.31-.31-.42-.32h-.36c-.13 0-.34.05-.52.25-.18.19-.68.66-.68 1.62 0 .95.69 1.88.79 2.01.1.13 1.37 2.09 3.32 2.93.46.2.83.32 1.11.41.47.15.89.13 1.23.08.38-.06 1.12-.46 1.28-.9.16-.45.16-.83.11-.91-.05-.08-.18-.13-.37-.22z" />
                                        </svg>
                                    </span>
                                    <div class="truncate">
                                        <span class="block font-semibold text-slate-800">WhatsApp</span>
                                        <span class="text-slate-500 text-[11px]">{{ $profile->phone }}</span>
                                    </div>
                                </a>
                                <button type="button" data-copy="{{ $profile->phone }}" data-label="Nomor WhatsApp"
                                    class="copy-contact-btn text-[11px] font-semibold px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-emerald-100 text-slate-600 hover:text-emerald-700 transition-colors shrink-0 cursor-pointer">
                                    Salin
                                </button>
                            </div>
                        @endif

                        @if (!empty(trim((string) ($profile->email ?? ''))))
                            <div
                                class="bg-white rounded-xl border border-slate-200/90 hover:border-emerald-300 px-3.5 py-2.5 flex items-center justify-between gap-3 transition-colors">
                                <a href="mailto:{{ $profile->email }}"
                                    class="flex items-center gap-3 text-slate-700 hover:text-emerald-700 transition-colors min-w-0">
                                    <span
                                        class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </span>
                                    <div class="truncate">
                                        <span class="block font-semibold text-slate-800">Email</span>
                                        <span
                                            class="text-slate-500 text-[11px] truncate block">{{ $profile->email }}</span>
                                    </div>
                                </a>
                                <button type="button" data-copy="{{ $profile->email }}" data-label="Email"
                                    class="copy-contact-btn text-[11px] font-semibold px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-emerald-100 text-slate-600 hover:text-emerald-700 transition-colors shrink-0 cursor-pointer">
                                    Salin
                                </button>
                            </div>
                        @endif

                        @if (!empty($profile->github_url) || !empty($profile->linkedin_url))
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-0.5">
                                @if (!empty($profile->github_url))
                                    @php
                                        $ghUser = trim(parse_url($profile->github_url, PHP_URL_PATH), '/');
                                    @endphp
                                    <a href="{{ $profile->github_url }}" target="_blank" rel="noopener noreferrer"
                                        class="bg-white rounded-xl border border-slate-200/90 hover:border-slate-300 px-3.5 py-2.5 flex items-center gap-2.5 text-slate-700 hover:text-slate-950 transition-colors min-w-0">
                                        <span
                                            class="w-7 h-7 rounded-lg bg-slate-100 text-slate-800 flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" />
                                            </svg>
                                        </span>
                                        <div class="truncate">
                                            <span class="block font-semibold text-slate-800">GitHub</span>
                                            <span
                                                class="text-slate-500 text-[11px] truncate block">{{ $ghUser ?: 'GitHub' }}</span>
                                        </div>
                                    </a>
                                @endif

                                @if (!empty($profile->linkedin_url))
                                    @php
                                        $liUser = trim(
                                            str_replace('/in/', '', parse_url($profile->linkedin_url, PHP_URL_PATH)),
                                            '/',
                                        );
                                    @endphp
                                    <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer"
                                        class="bg-white rounded-xl border border-slate-200/90 hover:border-blue-200 px-3.5 py-2.5 flex items-center gap-2.5 text-slate-700 hover:text-blue-700 transition-colors min-w-0">
                                        <span
                                            class="w-7 h-7 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                                <path
                                                    d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 8.76a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.74v-8.37H5.07v8.37h2.78z" />
                                            </svg>
                                        </span>
                                        <div class="truncate">
                                            <span class="block font-semibold text-slate-800">LinkedIn</span>
                                            <span
                                                class="text-slate-500 text-[11px] truncate block">{{ $liUser ?: 'LinkedIn' }}</span>
                                        </div>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Right: Clean Form Card -->
                <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                    <div
                        class="px-6 py-4 bg-slate-50/70 border-b border-slate-200/70 flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-800">Kirim Pesan Langsung</span>
                        <span class="text-[11px] text-slate-400">Balasan via email</span>
                    </div>

                    <form id="contactForm" class="p-6 space-y-4" novalidate>
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="senderName"
                                    class="block text-[11px] font-semibold text-slate-700">Nama</label>
                                <input type="text" id="senderName" name="name" required
                                    data-parsley-required-message="Nama lengkap wajib diisi"
                                    placeholder="Nama lengkap Anda"
                                    class="w-full text-xs px-3.5 py-2.5 rounded-xl bg-slate-50/70 border border-slate-200 text-slate-800 placeholder-slate-400 focus:bg-white focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/15 transition-all">
                            </div>

                            <div class="space-y-1.5">
                                <label for="senderEmail"
                                    class="block text-[11px] font-semibold text-slate-700">Email</label>
                                <input type="email" id="senderEmail" name="email" required
                                    data-parsley-type="email" data-parsley-required-message="Alamat email wajib diisi"
                                    data-parsley-type-message="Format email tidak valid" placeholder="nama@email.com"
                                    class="w-full text-xs px-3.5 py-2.5 rounded-xl bg-slate-50/70 border border-slate-200 text-slate-800 placeholder-slate-400 focus:bg-white focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/15 transition-all">
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <label for="senderMessage"
                                    class="block text-[11px] font-semibold text-slate-700">Pesan</label>
                                <span id="messageCharCount" class="text-[10px] font-medium text-slate-400">0
                                    karakter</span>
                            </div>
                            <textarea id="senderMessage" name="message" rows="4" required data-parsley-minlength="10"
                                data-parsley-required-message="Pesan wajib diisi" data-parsley-minlength-message="Pesan minimal 10 karakter"
                                placeholder="Ceritakan kebutuhan project atau pertanyaan Anda..."
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl bg-slate-50/70 border border-slate-200 text-slate-800 placeholder-slate-400 focus:bg-white focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/15 resize-none transition-all"></textarea>
                        </div>

                        <div class="pt-1 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <span class="text-[11px] text-slate-400">Minimal 10 karakter pada isi pesan.</span>
                            <button type="submit" id="btnSubmitContact"
                                class="w-full sm:w-auto bg-emerald-700 hover:bg-emerald-600 active:bg-emerald-800 text-white text-xs font-semibold py-2.5 px-5 rounded-xl inline-flex items-center justify-center gap-2 shadow-sm transition-colors cursor-pointer">
                                <span>Kirim Pesan</span>
                                <svg class="w-3.5 h-3.5 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- 6. Footer (Dark Emerald Interactive) -->
    <footer id="siteFooter" class="bg-[#062419] text-white pt-12 pb-8 border-t border-emerald-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Top Row: Brand, Interactive Panel, Socials -->
            <div
                class="flex flex-col lg:flex-row items-center justify-between gap-6 pb-8 border-b border-emerald-900/40">

                <!-- Brand Identity -->
                <div class="flex items-center gap-3 shrink-0">
                    <img src="{{ asset('assets/images/logo.png') }}"
                        alt="Logo {{ $profile->full_name ?? 'M. Ilham' }}" class="w-9 h-9 object-contain">
                    <div>
                        <span class="block text-base font-bold text-white tracking-tight">{{ $nameMain }}
                            @if ($degree)
                                , <span class="text-emerald-400">{{ $degree }}</span>
                            @endif
                        </span>
                        <span
                            class="block text-xs font-medium text-emerald-300/80">{{ $profile->title ?? 'Web Developer & Educator' }}</span>
                        <p class="text-[11px] text-emerald-200/65 mt-0.5 leading-snug">
                            Laravel · PHP · MySQL · Tailwind CSS
                        </p>
                    </div>
                </div>

                <!-- Interactive Center Box (Tabs: Kutipan | Fokus Utama | Aktivitas) -->
                <div class="w-full max-w-lg bg-emerald-950/60 border border-emerald-800/50 rounded-2xl p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2 border-b border-emerald-900/60 pb-2.5">
                        <div class="inline-flex items-center gap-1.5 text-[11px]" role="tablist">
                            <button type="button" data-footer-tab="quote"
                                class="footer-tab-btn px-2.5 py-1 rounded-lg bg-emerald-800/80 text-white font-semibold transition-colors cursor-pointer">
                                Kutipan
                            </button>
                            <button type="button" data-footer-tab="stack"
                                class="footer-tab-btn px-2.5 py-1 rounded-lg text-emerald-300/75 hover:text-white hover:bg-emerald-900/50 transition-colors cursor-pointer">
                                Fokus Utama
                            </button>
                            <button type="button" data-footer-tab="status"
                                class="footer-tab-btn px-2.5 py-1 rounded-lg text-emerald-300/75 hover:text-white hover:bg-emerald-900/50 transition-colors cursor-pointer">
                                Aktivitas
                            </button>
                        </div>
                        <span id="footerActiveSection" class="text-[10px] text-emerald-400/70 font-medium">
                            Posisi: Atas
                        </span>
                    </div>

                    <!-- Panel 1: Quote -->
                    <div id="panel-quote" class="footer-panel space-y-2.5 text-center">
                        <p id="footerQuoteText"
                            class="text-xs sm:text-sm italic text-emerald-100/85 leading-relaxed min-h-[2.5rem] flex items-center justify-center">
                            "{{ $profile->footer_quote ?? 'Terus belajar, terus berkarya, untuk memberikan manfaat yang lebih luas.' }}"
                        </p>
                        <div class="flex items-center justify-center text-[11px]">
                            <button type="button" id="btnCopyQuote"
                                class="px-3 py-1 rounded-lg bg-emerald-950 hover:bg-emerald-900 text-emerald-300 border border-emerald-800/70 transition-colors cursor-pointer">
                                Salin Kutipan
                            </button>
                        </div>
                    </div>

                    <!-- Panel 2: Core Focus -->
                    <div id="panel-stack" class="footer-panel hidden space-y-2 text-xs text-emerald-100/85">
                        <p class="text-emerald-200/80">Pengembangan aplikasi web modern dan edukasi teknologi:</p>
                        <div class="flex flex-wrap gap-1.5 pt-0.5">
                            <span
                                class="px-2.5 py-1 rounded-md bg-emerald-900/70 text-emerald-200 text-[11px] font-medium">Laravel</span>
                            <span
                                class="px-2.5 py-1 rounded-md bg-emerald-900/70 text-emerald-200 text-[11px] font-medium">PHP
                                &amp; MySQL</span>
                            <span
                                class="px-2.5 py-1 rounded-md bg-emerald-900/70 text-emerald-200 text-[11px] font-medium">Tailwind
                                CSS</span>
                            <span
                                class="px-2.5 py-1 rounded-md bg-emerald-900/70 text-emerald-200 text-[11px] font-medium">JavaScript</span>
                        </div>
                    </div>

                    <!-- Panel 3: Quick Status -->
                    <div id="panel-status" class="footer-panel hidden space-y-2 text-xs text-emerald-100/85">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span>Terbuka untuk diskusi project web &amp; kolaborasi</span>
                        </div>
                        <p class="text-[11px] text-emerald-300/75">
                            Gunakan bagian <a href="#contact" class="underline hover:text-white">Contact</a> untuk
                            mengirim pesan langsung.
                        </p>
                    </div>
                </div>

                <!-- Social Links -->
                <div class="flex items-center gap-3 shrink-0">
                    @if (!empty($profile->github_url))
                        <a href="{{ $profile->github_url }}" target="_blank" rel="noopener noreferrer"
                            aria-label="GitHub" title="GitHub"
                            class="p-2.5 rounded-xl bg-emerald-950/80 hover:bg-emerald-800/80 border border-emerald-800/50 text-slate-300 hover:text-white transition-all hover:-translate-y-0.5">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" />
                            </svg>
                        </a>
                    @endif

                    @if (!empty($profile->linkedin_url))
                        <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer"
                            aria-label="LinkedIn" title="LinkedIn"
                            class="p-2.5 rounded-xl bg-emerald-950/80 hover:bg-emerald-800/80 border border-emerald-800/50 text-slate-300 hover:text-white transition-all hover:-translate-y-0.5">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 8.76a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.74v-8.37H5.07v8.37h2.78z" />
                            </svg>
                        </a>
                    @endif

                    @if (!empty($profile->youtube_url))
                        <a href="{{ $profile->youtube_url }}" target="_blank" rel="noopener noreferrer"
                            aria-label="YouTube" title="YouTube"
                            class="p-2.5 rounded-xl bg-emerald-950/80 hover:bg-emerald-800/80 border border-emerald-800/50 text-slate-300 hover:text-white transition-all hover:-translate-y-0.5">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                            </svg>
                        </a>
                    @endif

                    @if (!empty($profile->whatsapp_url))
                        <a href="{{ $profile->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                            aria-label="WhatsApp" title="WhatsApp"
                            class="p-2.5 rounded-xl bg-emerald-950/80 hover:bg-emerald-800/80 border border-emerald-800/50 text-slate-300 hover:text-white transition-all hover:-translate-y-0.5">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.66c-.19-.09-1.12-.55-1.3-.61-.17-.07-.3-.1-.42.09-.13.19-.49.61-.6.74-.11.13-.23.15-.42.05-.19-.09-.81-.3-1.55-.95-.57-.51-.96-1.14-1.07-1.33-.11-.19-.01-.3.08-.39.09-.09.19-.23.29-.34.09-.12.13-.2.19-.34.07-.13.03-.25-.02-.34-.05-.1-.42-1.01-.58-1.39-.15-.36-.31-.31-.42-.32h-.36c-.13 0-.34.05-.52.25-.18.19-.68.66-.68 1.62 0 .95.69 1.88.79 2.01.1.13 1.37 2.09 3.32 2.93.46.2.83.32 1.11.41.47.15.89.13 1.23.08.38-.06 1.12-.46 1.28-.9.16-.45.16-.83.11-.91-.05-.08-.18-.13-.37-.22z" />
                            </svg>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Bottom Row: Navigation Links, Copyright & Back to Top -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
                <nav aria-label="Footer navigation"
                    class="flex flex-wrap items-center justify-center gap-4 text-emerald-200/75">
                    <a href="#experience" class="hover:text-white transition-colors">Pengalaman</a>
                    <a href="#education" class="hover:text-white transition-colors">Pendidikan</a>
                    <a href="#skills" class="hover:text-white transition-colors">Skills</a>
                    <a href="#notes" class="hover:text-white transition-colors">Notes</a>
                    <a href="#contact" class="hover:text-white transition-colors">Contact</a>
                </nav>

                <div class="flex items-center gap-4">
                    <p class="text-emerald-400/65">
                        &copy; {{ date('Y') }} {{ $profile->full_name ?? 'M. Ilham' }}. All rights reserved.
                    </p>
                    <button type="button" id="btnBackToTop"
                        class="px-3 py-1.5 rounded-lg bg-emerald-900/70 hover:bg-emerald-800 text-emerald-100 font-medium transition-colors cursor-pointer">
                        Ke Atas ↑
                    </button>
                </div>
            </div>
        </div>
    </footer>

    <script>
        (function() {
            const tabButtons = document.querySelectorAll('.footer-tab-btn');
            const panels = document.querySelectorAll('.footer-panel');
            const quoteEl = document.getElementById('footerQuoteText');
            const copyBtn = document.getElementById('btnCopyQuote');
            const topBtn = document.getElementById('btnBackToTop');
            const activeSectionEl = document.getElementById('footerActiveSection');

            tabButtons.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const target = btn.getAttribute('data-footer-tab');

                    tabButtons.forEach(function(b) {
                        b.classList.remove('bg-emerald-800/80', 'text-white', 'font-semibold');
                        b.classList.add('text-emerald-300/75');
                    });
                    btn.classList.add('bg-emerald-800/80', 'text-white', 'font-semibold');
                    btn.classList.remove('text-emerald-300/75');

                    panels.forEach(function(panel) {
                        panel.classList.toggle('hidden', panel.id !== 'panel-' + target);
                    });
                });
            });

            if (copyBtn && quoteEl) {
                copyBtn.addEventListener('click', function() {
                    const rawQuote = quoteEl.textContent.replace(/^"|"$/g, '').trim();
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(rawQuote);
                    }
                    const prevText = copyBtn.textContent;
                    copyBtn.textContent = 'Tersalin';
                    setTimeout(function() {
                        copyBtn.textContent = prevText;
                    }, 1400);
                });
            }

            if (topBtn) {
                topBtn.addEventListener('click', function() {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }

            if (activeSectionEl) {
                const watchedIds = ['experience', 'education', 'skills', 'notes', 'contact'];
                window.addEventListener('scroll', function() {
                    let currentLabel = 'Atas';
                    watchedIds.forEach(function(id) {
                        const el = document.getElementById(id);
                        if (el && el.getBoundingClientRect().top <= window.innerHeight * 0.45) {
                            currentLabel = id.charAt(0).toUpperCase() + id.slice(1);
                        }
                    });
                    activeSectionEl.textContent = 'Posisi: ' + currentLabel;
                }, {
                    passive: true
                });
            }
        })();
    </script>

    <!-- Local JavaScript Libraries (NO CDN, strict local helper call) -->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/parsley.min.js') }}"></script>
    <script src="{{ asset('assets/js/sweetalert2.all.min.js') }}"></script>

    <!-- Interactive Scripts: Form Handling, Parsley, SweetAlert2, Hero Motion, Navigation, Filter & Tech Stack -->
    <script>
        $(document).ready(function() {
            // Configure Parsley styling with Tailwind classes without inline styles
            if (window.Parsley) {
                $('#contactForm').parsley({
                    errorClass: 'border-red-500 text-red-900 focus:border-red-500 focus:ring-red-500',
                    successClass: 'border-emerald-500 focus:border-emerald-500 focus:ring-emerald-500',
                    errorsWrapper: '<ul class="text-[11px] text-red-500 mt-1 space-y-0.5 list-none pl-0"></ul>',
                    errorTemplate: '<li></li>'
                });
            }

            // Character counter for contact message
            $('#senderMessage').on('input', function() {
                var len = $(this).val().length;
                $('#messageCharCount').text(len + ' karakter');
            });

            // Handle Contact Form Submit with Parsley Validation & AJAX to Database
            $('#contactForm').on('submit', function(e) {
                e.preventDefault();
                var form = $(this);

                if (form.parsley().isValid()) {
                    var submitBtn = $('#btnSubmitContact');
                    var originalHtml = submitBtn.html();
                    var senderName = $('#senderName').val();

                    submitBtn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed');
                    submitBtn.html('<span>Mengirim...</span>');

                    $.ajax({
                        url: "{{ route('contact.store') }}",
                        type: 'POST',
                        data: form.serialize(),
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function() {
                            submitBtn.prop('disabled', false).removeClass(
                                'opacity-75 cursor-not-allowed');
                            submitBtn.html(originalHtml);

                            form[0].reset();
                            form.parsley().reset();
                            $('#messageCharCount').text('0 karakter');

                            Swal.fire({
                                title: 'Pesan Berhasil Terkirim!',
                                html: '<p class="text-slate-600 text-sm">Terima kasih, <b>' +
                                    $('<div>').text(senderName).html() +
                                    '</b>. Pesan Anda telah diterima dan tersimpan di database.</p>',
                                icon: 'success',
                                iconColor: '#059669',
                                confirmButtonColor: '#059669',
                                confirmButtonText: 'Selesai',
                                buttonsStyling: true,
                                customClass: {
                                    popup: 'rounded-2xl shadow-2xl border border-emerald-100',
                                    title: 'text-xl font-bold text-slate-900',
                                    confirmButton: 'px-6 py-2.5 rounded-lg text-sm font-semibold shadow-md shadow-emerald-700/30'
                                }
                            });
                        },
                        error: function() {
                            submitBtn.prop('disabled', false).removeClass(
                                'opacity-75 cursor-not-allowed');
                            submitBtn.html(originalHtml);

                            Swal.fire({
                                title: 'Gagal Mengirim',
                                text: 'Terjadi kendala saat mengirim pesan. Silakan coba lagi.',
                                icon: 'error',
                                confirmButtonColor: '#059669'
                            });
                        }
                    });
                }
            });

            // Demo Preview Modal using SweetAlert2
            $(document).on('click', '.btn-demo', function(e) {
                e.preventDefault();
                var title = $(this).data('title');
                var desc = $(this).data('desc');
                var img = $(this).data('img');

                Swal.fire({
                    title: title,
                    text: desc,
                    imageUrl: img,
                    imageWidth: 600,
                    imageAlt: title,
                    confirmButtonColor: '#059669',
                    confirmButtonText: 'Tutup Preview',
                    customClass: {
                        popup: 'rounded-2xl border border-slate-200',
                        title: 'text-lg font-bold text-slate-900',
                        confirmButton: 'px-5 py-2.5 rounded-lg text-sm font-semibold'
                    }
                });
            });

            // Notes Detail Modal using SweetAlert2
            $('.note-item').on('click', function() {
                var title = $(this).data('note-title');
                var date = $(this).data('note-date');
                var summary = $(this).data('note-summary');

                Swal.fire({
                    title: title,
                    html: '<p class="text-xs font-semibold text-emerald-700 mb-2">' +
                        $('<div>').text(date).html() +
                        '</p><p class="text-sm text-slate-600 leading-relaxed text-left">' +
                        $('<div>').text(summary).html() + '</p>',
                    confirmButtonColor: '#059669',
                    confirmButtonText: 'Tutup Catatan',
                    customClass: {
                        popup: 'rounded-2xl border border-slate-200',
                        title: 'text-lg font-bold text-slate-900',
                        confirmButton: 'px-5 py-2.5 rounded-lg text-sm font-semibold'
                    }
                });
            });

            // Copy Contact Helper
            $('.copy-contact-btn').on('click', function() {
                var val = String($(this).data('copy') || '').trim();
                var label = $(this).data('label') || 'Kontak';
                var btn = $(this);

                if (!val) return;

                var showCopiedToast = function() {
                    var prevText = btn.text();
                    btn.text('Tersalin');
                    setTimeout(function() {
                        btn.text(prevText);
                    }, 1500);

                    if (window.Swal) {
                        Swal.fire({
                            toast: true,
                            position: 'bottom-end',
                            icon: 'success',
                            iconColor: '#059669',
                            title: label + ' berhasil disalin',
                            showConfirmButton: false,
                            timer: 1800
                        });
                    }
                };

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(val).then(showCopiedToast).catch(function() {
                        var temp = $('<textarea>').val(val).appendTo('body').select();
                        document.execCommand('copy');
                        temp.remove();
                        showCopiedToast();
                    });
                } else {
                    var temp = $('<textarea>').val(val).appendTo('body').select();
                    document.execCommand('copy');
                    temp.remove();
                    showCopiedToast();
                }
            });

            // Mobile Hamburger Menu Toggle & Escape Key
            $('#mobileMenuBtn').on('click', function() {
                var isHidden = $('#mobileMenu').hasClass('hidden');
                $('#mobileMenu').toggleClass('hidden');
                $(this).attr('aria-expanded', isHidden ? 'true' : 'false');
            });

            $('#mobileMenu a').on('click', function() {
                $('#mobileMenu').addClass('hidden');
                $('#mobileMenuBtn').attr('aria-expanded', 'false');
            });

            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    $('#mobileMenu').addClass('hidden');
                    $('#mobileMenuBtn').attr('aria-expanded', 'false');
                }
            });
        });

        // Hero Interactive Motion + Tech Stack + Filter Proyek + ScrollSpy
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Hero Photo Stage Interactive Motion
            const heroStage = document.getElementById('heroPhotoStage');
            const heroImg = document.getElementById('heroAvatarImg');
            const heroAura = document.getElementById('heroPhotoAura');
            const heroLabel = document.getElementById('heroMotionLabel');
            const heroGlow = document.getElementById('heroCursorGlow');
            const heroScan = document.getElementById('heroScanOverlay');

            if (heroStage && heroImg) {
                const modes = [{
                        key: 'scan',
                        text: 'HUD Scan · Klik',
                        tiltFactor: 7,
                        scale: 1.03,
                        scanVisible: true
                    },
                    {
                        key: 'pulse',
                        text: 'Holo Pulse · Klik',
                        tiltFactor: 13,
                        scale: 1.055,
                        scanVisible: true
                    },
                    {
                        key: 'static',
                        text: 'Stabil · Klik',
                        tiltFactor: 0,
                        scale: 1,
                        scanVisible: false
                    }
                ];
                let modeIndex = 0;

                const applyModeStyle = () => {
                    const mode = modes[modeIndex];
                    if (heroLabel) heroLabel.textContent = mode.text;
                    heroStage.classList.toggle('hero-float-active', mode.key !== 'static');

                    if (heroAura) {
                        heroAura.classList.toggle('hero-aura-active', mode.key !== 'static');
                        heroAura.classList.toggle('bg-emerald-400/30', mode.key === 'pulse');
                        heroAura.classList.toggle('bg-emerald-500/20', mode.key !== 'pulse');
                        heroAura.style.transform = '';
                    }

                    if (heroScan) {
                        heroScan.classList.toggle('hidden', !mode.scanVisible);
                    }

                    heroImg.style.transitionDuration = '250ms';
                    heroImg.style.transform = '';
                };

                const cycleMode = () => {
                    modeIndex = (modeIndex + 1) % modes.length;
                    applyModeStyle();

                    heroImg.classList.remove('hero-holo-flash');
                    void heroImg.offsetWidth;
                    heroImg.classList.add('hero-holo-flash');

                    heroStage.animate([{
                            transform: 'scale(0.98)'
                        },
                        {
                            transform: 'scale(1.02)'
                        },
                        {
                            transform: 'scale(1)'
                        }
                    ], {
                        duration: 240,
                        easing: 'ease-out'
                    });
                };

                heroStage.addEventListener('mouseenter', () => {
                    if (window.innerWidth < 1024) return;
                    heroImg.style.transitionDuration = '75ms';
                });

                heroStage.addEventListener('mousemove', (e) => {
                    if (window.innerWidth < 1024) return;
                    const mode = modes[modeIndex];
                    const rect = heroStage.getBoundingClientRect();
                    const px = Math.max(0, Math.min(100, (((e.clientX - rect.left) / rect.width) * 100)))
                        .toFixed(1);
                    const py = Math.max(0, Math.min(100, (((e.clientY - rect.top) / rect.height) * 100)))
                        .toFixed(1);

                    if (heroGlow) {
                        heroGlow.style.background =
                            `radial-gradient(circle at ${px}% ${py}%, rgba(52, 211, 153, 0.25), transparent 62%)`;
                    }

                    if (mode.tiltFactor === 0) return;

                    const nx = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
                    const ny = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
                    const rx = (-ny * mode.tiltFactor).toFixed(2);
                    const ry = (nx * mode.tiltFactor).toFixed(2);

                    heroImg.style.transform =
                        `perspective(900px) rotateX(${rx}deg) rotateY(${ry}deg) scale(${mode.scale})`;

                    if (heroAura) {
                        const ax = (nx * 20).toFixed(1);
                        const ay = (ny * 16).toFixed(1);
                        heroAura.style.transform = `translate3d(${ax}px, ${ay}px, 0)`;
                    }
                });

                heroStage.addEventListener('mouseleave', () => {
                    heroImg.style.transitionDuration = '300ms';
                    heroImg.style.transform = '';
                    if (heroAura) {
                        heroAura.style.transform = '';
                    }
                    if (heroGlow) {
                        heroGlow.style.background =
                            'radial-gradient(circle at 50% 35%, rgba(52, 211, 153, 0.22), transparent 62%)';
                    }
                });

                heroStage.addEventListener('click', cycleMode);
                heroStage.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        cycleMode();
                    }
                });

                applyModeStyle();
            }

            // 2. Tech Stack & Project Filter Logic
            const badge = document.getElementById('selectedSkillBadge');
            const items = document.querySelectorAll('.tech-item');
            const detailBox = document.getElementById('skillDetailBox');
            const detailTitle = document.getElementById('skillDetailTitle');
            const detailDesc = document.getElementById('skillDetailDesc');
            const clearBtn = document.getElementById('clearSkillSelection');
            const skillProjectLink = document.getElementById('skillProjectLink');

            const filterBtns = document.querySelectorAll('.project-filter-btn');
            const projectsGrid = document.getElementById('projectsGrid');
            const projectCards = document.querySelectorAll('.project-card');
            const searchInput = document.getElementById('projectSearchInput');
            const emptyState = document.getElementById('emptyProjectState');
            const allProjectsLabel = document.getElementById('allProjectsLabel');
            let activeFilter = 'All';

            if (allProjectsLabel) {
                allProjectsLabel.textContent = 'Semua (' + projectCards.length + ')';
            }

            function syncProjectGridLayout(visibleCount) {
                if (!projectsGrid) return;
                projectsGrid.className = 'grid gap-6 ' + (
                    visibleCount === 1 ?
                    'grid-cols-1 max-w-sm' :
                    'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4'
                );
            }

            function applyProjectFilters() {
                const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
                let visibleCount = 0;

                projectCards.forEach((card) => {
                    const tags = (card.dataset.tags || '').toLowerCase();
                    const text = card.textContent.toLowerCase();
                    const matchesFilter = activeFilter === 'All' || tags.includes(activeFilter
                        .toLowerCase());
                    const matchesSearch = !query || text.includes(query);

                    if (matchesFilter && matchesSearch) {
                        card.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        card.classList.add('hidden');
                    }
                });

                syncProjectGridLayout(visibleCount);

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                }
            }

            applyProjectFilters();

            function setActiveFilter(filterName) {
                activeFilter = filterName;
                filterBtns.forEach((btn) => {
                    const isMatch = btn.dataset.filter === filterName;
                    btn.classList.toggle('bg-emerald-700', isMatch);
                    btn.classList.toggle('text-white', isMatch);
                    btn.classList.toggle('shadow-xs', isMatch);
                    btn.classList.toggle('bg-white', !isMatch);
                    btn.classList.toggle('text-slate-600', !isMatch);
                    btn.classList.toggle('border', !isMatch);
                    btn.classList.toggle('border-slate-200', !isMatch);
                });
                applyProjectFilters();
            }

            filterBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    setActiveFilter(btn.dataset.filter || 'All');
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyProjectFilters);
            }

            const searchBox = document.getElementById('projectSearchBox');
            const clearSearchBtn = document.getElementById('clearSearchBtn');

            if (searchInput && searchBox) {
                searchInput.addEventListener('focus', () => searchBox.classList.add('is-focused'));
                searchInput.addEventListener('blur', () => searchBox.classList.remove('is-focused'));
            }

            if (clearSearchBtn && searchInput) {
                clearSearchBtn.addEventListener('click', () => {
                    searchInput.value = '';
                    searchInput.dispatchEvent(new Event('input'));
                    searchInput.focus();
                });
            }

            const resetAllFilters = () => {
                if (searchInput) searchInput.value = '';
                setActiveFilter('All');
            };

            const resetTopBtn = document.getElementById('resetProjectFilterBtn');
            const emptyResetBtn = document.getElementById('emptyResetBtn');
            if (resetTopBtn) resetTopBtn.addEventListener('click', resetAllFilters);
            if (emptyResetBtn) emptyResetBtn.addEventListener('click', resetAllFilters);

            function resetSkillSelection() {
                items.forEach((el) => {
                    el.classList.remove('is-selected', 'ring-2', 'ring-emerald-500',
                        'bg-emerald-50/50');
                });
                if (badge) badge.textContent = '11 Tools';
                if (detailBox) detailBox.classList.add('hidden');
            }

            items.forEach((item) => {
                item.addEventListener('click', () => {
                    const skillName = item.dataset.skill;
                    const skillDesc = item.dataset.desc || '';
                    const relatedFilter = item.dataset.filter || 'All';
                    const alreadySelected = item.classList.contains('is-selected');

                    resetSkillSelection();

                    if (!alreadySelected && skillName) {
                        item.classList.add('is-selected', 'ring-2', 'ring-emerald-500',
                            'bg-emerald-50/50');
                        if (badge) badge.textContent = skillName;
                        if (detailBox && detailTitle && detailDesc) {
                            detailTitle.textContent = skillName;
                            detailDesc.textContent = skillDesc;
                            detailBox.classList.remove('hidden');
                        }
                        if (skillProjectLink) {
                            skillProjectLink.onclick = () => {
                                setActiveFilter(relatedFilter);
                            };
                        }
                    }
                });
            });

            if (clearBtn) {
                clearBtn.addEventListener('click', resetSkillSelection);
            }

            // 3. Desktop ScrollSpy highlight
            const navLinks = document.querySelectorAll('#desktopNav .nav-link');
            const sectionIds = ['home', 'about', 'projects', 'experience', 'education', 'skills', 'notes',
                'contact'
            ];
            const sections = sectionIds.map((id) => document.getElementById(id)).filter(Boolean);

            if (navLinks.length && sections.length && 'IntersectionObserver' in window) {
                const observer = new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                const id = entry.target.getAttribute('id');
                                navLinks.forEach((link) => {
                                    const active = link.dataset.section === id;
                                    link.classList.toggle('is-active', active);
                                    link.classList.toggle('text-emerald-400', active);
                                    link.classList.toggle('font-semibold', active);
                                    link.classList.toggle('border-b-2', active);
                                    link.classList.toggle('border-emerald-400', active);
                                    link.classList.toggle('text-slate-300', !active);
                                    link.classList.toggle('font-medium', !active);
                                });
                            }
                        });
                    }, {
                        rootMargin: '-25% 0px -60% 0px',
                        threshold: 0.05
                    }
                );

                sections.forEach((sec) => observer.observe(sec));
            }

            // 4. Section Scroll Reveal (variasi per section, muncul sekali)
            const revealTargets = document.querySelectorAll(
                '#about, #projects, #experience, #education, #skills, #notes, #contact'
            );

            if (revealTargets.length && 'IntersectionObserver' in window) {
                revealTargets.forEach((el) => {
                    if (!el.hasAttribute('data-reveal')) {
                        el.setAttribute('data-reveal', 'up');
                    }
                    el.classList.add('section-reveal');
                });

                const revealObserver = new IntersectionObserver(
                    (entries, obs) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                obs.unobserve(entry.target);
                            }
                        });
                    }, {
                        rootMargin: '0px 0px -2% 0px',
                        threshold: 0.02
                    }
                );

                revealTargets.forEach((el) => revealObserver.observe(el));
            } else {
                revealTargets.forEach((el) => el.classList.add('is-visible'));
            }

            // 5. Welcome Toast 5 Detik
            const welcomeToast = document.getElementById('welcomeToast');
            const welcomeBar = document.getElementById('welcomeToastBar');
            const closeWelcomeBtn = document.getElementById('closeWelcomeToast');

            if (welcomeToast) {
                const DURATION = 5000;
                let remaining = DURATION;
                let lastStart = null;
                let hideTimer = null;
                let dismissed = false;

                const hideToast = () => {
                    if (dismissed) return;
                    dismissed = true;
                    clearTimeout(hideTimer);
                    welcomeToast.classList.remove('opacity-100', 'translate-y-0', 'pointer-events-auto');
                    welcomeToast.classList.add('opacity-0', 'translate-y-4', 'pointer-events-none');
                    setTimeout(() => {
                        welcomeToast.classList.add('hidden');
                    }, 500);
                };

                const startTimer = () => {
                    if (dismissed || remaining <= 0) return;
                    lastStart = performance.now();
                    if (welcomeBar) {
                        welcomeBar.style.transition = `width ${remaining}ms linear`;
                        requestAnimationFrame(() => {
                            welcomeBar.style.width = '0%';
                        });
                    }
                    hideTimer = setTimeout(hideToast, remaining);
                };

                const pauseTimer = () => {
                    if (dismissed || lastStart === null) return;
                    clearTimeout(hideTimer);
                    const elapsed = performance.now() - lastStart;
                    remaining = Math.max(0, remaining - elapsed);
                    if (welcomeBar) {
                        const computedWidth = getComputedStyle(welcomeBar).width;
                        welcomeBar.style.transition = 'none';
                        welcomeBar.style.width = computedWidth;
                    }
                };

                requestAnimationFrame(() => {
                    welcomeToast.classList.remove('opacity-0', 'translate-y-4', 'pointer-events-none');
                    welcomeToast.classList.add('opacity-100', 'translate-y-0', 'pointer-events-auto');
                    startTimer();
                });

                welcomeToast.addEventListener('mouseenter', pauseTimer);
                welcomeToast.addEventListener('mouseleave', startTimer);
                if (closeWelcomeBtn) {
                    closeWelcomeBtn.addEventListener('click', hideToast);
                }
            }
        });
    </script>
</body>

</html>
