<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Portfolio Ainur Ridlo, S.Kom. - Web Developer & Educator berpengalaman dalam pengembangan Laravel, PHP, MySQL, JavaScript, Bootstrap, dan Tailwind CSS.">
    <meta name="keywords"
        content="Ainur Ridlo, Web Developer, Educator, Laravel, PHP, Tailwind CSS, Full-Stack Developer">
    <meta name="author" content="Ainur Ridlo">

    <title>{{ $profile->full_name ?? 'Ainur Ridlo, S.Kom.' }} — {{ $profile->title ?? 'Web Developer & Educator' }}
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
</head>

<body class="bg-white text-slate-800 font-sans antialiased selection:bg-emerald-600 selection:text-white">

    <!-- 1. Header / Navbar (Sticky) -->
    <header
        class="sticky top-0 z-50 bg-[#062419]/95 backdrop-blur-md border-b border-emerald-900/60 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo & Subtitle -->
                <a href="#home" class="flex items-center gap-3 group">
                    <img src="{{ asset('assets/images/logo.png') }}"
                        alt="Logo {{ $profile->full_name ?? 'Ainur Ridlo' }}"
                        class="w-9 h-9 object-contain group-hover:scale-105 transition-transform">
                    <div>
                        <span
                            class="block text-lg font-bold text-white tracking-tight leading-snug group-hover:text-emerald-300 transition-colors">{{ $profile->full_name ?? 'Ainur Ridlo' }}</span>
                        <span
                            class="block text-xs font-medium text-emerald-300/80 tracking-wide">{{ $profile->title ?? 'Web Developer & Educator' }}</span>
                    </div>
                </a>

                <!-- Desktop Nav Menu -->
                <nav class="hidden lg:flex items-center gap-7">
                    <a href="#home"
                        class="text-sm font-semibold text-emerald-400 border-b-2 border-emerald-400 pb-1 transition-colors">Home</a>
                    <a href="#about"
                        class="text-sm font-medium text-slate-300 hover:text-emerald-400 transition-colors pb-1">About</a>
                    <a href="#experience"
                        class="text-sm font-medium text-slate-300 hover:text-emerald-400 transition-colors pb-1">Experience</a>
                    <a href="#projects"
                        class="text-sm font-medium text-slate-300 hover:text-emerald-400 transition-colors pb-1">Projects</a>
                    <a href="#education"
                        class="text-sm font-medium text-slate-300 hover:text-emerald-400 transition-colors pb-1">Education</a>
                    <a href="#skills"
                        class="text-sm font-medium text-slate-300 hover:text-emerald-400 transition-colors pb-1">Skills</a>
                    <a href="#notes"
                        class="text-sm font-medium text-slate-300 hover:text-emerald-400 transition-colors pb-1">Notes</a>
                    <a href="#contact"
                        class="text-sm font-medium text-slate-300 hover:text-emerald-400 transition-colors pb-1">Contact</a>
                </nav>

                <!-- Mobile / Tablet Hamburger Button -->
                <div class="flex items-center lg:hidden">
                    <button id="mobileMenuBtn" type="button" aria-label="Buka menu navigasi"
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
            <a href="#experience"
                class="block px-3 py-2.5 rounded-md text-base font-medium text-slate-200 hover:text-emerald-400 hover:bg-emerald-950/50">Experience</a>
            <a href="#projects"
                class="block px-3 py-2.5 rounded-md text-base font-medium text-slate-200 hover:text-emerald-400 hover:bg-emerald-950/50">Projects</a>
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
                        $fullName = $profile->full_name ?? 'Ainur Ridlo, S.Kom.';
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
                        <!-- GitHub -->
                        @if (!empty($profile->github_url))
                            <a href="{{ $profile->github_url }}" target="_blank" rel="noopener noreferrer"
                                aria-label="GitHub {{ $profile->full_name ?? 'Ainur Ridlo' }}"
                                class="text-slate-300 hover:text-white hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" />
                                </svg>
                            </a>
                        @endif

                        <!-- LinkedIn -->
                        @if (!empty($profile->linkedin_url))
                            <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer"
                                aria-label="LinkedIn {{ $profile->full_name ?? 'Ainur Ridlo' }}"
                                class="text-slate-300 hover:text-white hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 8.76a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.74v-8.37H5.07v8.37h2.78z" />
                                </svg>
                            </a>
                        @endif

                        <!-- YouTube -->
                        @if (!empty($profile->youtube_url))
                            <a href="{{ $profile->youtube_url }}" target="_blank" rel="noopener noreferrer"
                                aria-label="YouTube {{ $profile->full_name ?? 'Ainur Ridlo' }}"
                                class="text-slate-300 hover:text-white hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                                </svg>
                            </a>
                        @endif

                        <!-- WhatsApp -->
                        @if (!empty($profile->whatsapp_url))
                            <a href="{{ $profile->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                                aria-label="WhatsApp {{ $profile->full_name ?? 'Ainur Ridlo' }}"
                                class="text-slate-300 hover:text-white hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.66c-.19-.09-1.12-.55-1.3-.61-.17-.07-.3-.1-.42.09-.13.19-.49.61-.6.74-.11.13-.23.15-.42.05-.19-.09-.81-.3-1.55-.95-.57-.51-.96-1.14-1.07-1.33-.11-.19-.01-.3.08-.39.09-.09.19-.23.29-.34.09-.12.13-.2.19-.34.07-.13.03-.25-.02-.34-.05-.1-.42-1.01-.58-1.39-.15-.36-.31-.31-.42-.32h-.36c-.13 0-.34.05-.52.25-.18.19-.68.66-.68 1.62 0 .95.69 1.88.79 2.01.1.13 1.37 2.09 3.32 2.93.46.2.83.32 1.11.41.47.15.89.13 1.23.08.38-.06 1.12-.46 1.28-.9.16-.45.16-.83.11-.91-.05-.08-.18-.13-.37-.22z" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Right: Profile Photo (100% Frameless & Seamlessly Integrated at Bottom Edge) -->
                <div
                    class="lg:col-span-5 flex justify-center lg:justify-end items-end self-end relative overflow-visible">
                    <img src="{{ $profile->avatar_url }}" alt="{{ $profile->full_name ?? 'Ainur Ridlo, S.Kom.' }}"
                        class="w-auto h-[350px] sm:h-[420px] lg:h-[470px] xl:h-[510px] max-w-none object-contain object-bottom select-none block transition-transform duration-500 hover:scale-[1.01]">
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Tentang Saya & Tech Stack (Background Putih) -->
    <section id="about" class="bg-white py-16 lg:py-24 border-b border-slate-100">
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

                    <!-- Highlight Card -->
                    @if (!empty($profile->about_highlight))
                        <div
                            class="bg-emerald-50/80 border border-emerald-100 rounded-xl p-4 sm:p-5 flex items-center gap-4 mt-6 shadow-xs">
                            <div
                                class="w-12 h-12 rounded-lg bg-emerald-600/10 text-emerald-700 flex items-center justify-center shrink-0">
                                <!-- Graduation / Education SVG Icon -->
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
                    <div
                        class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center gap-2.5 pb-5 border-b border-slate-100">
                            <div
                                class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                <svg class="w-5 h-5 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900">Tech Stack</h3>
                        </div>

                        <!-- 8 Skill Icons Grid (4 cols x 2 rows) -->
                        <div class="grid grid-cols-4 gap-3 sm:gap-4 pt-6">
                            <!-- 1. Laravel -->
                            <div
                                class="flex flex-col items-center p-3 rounded-xl hover:bg-slate-50 transition-colors group text-center">
                                <div
                                    class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center p-2 mb-2 group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="#F05340">
                                        <path
                                            d="M8.7 13.3l1.8 1.1v-2.2l-1.8-1.1v2.2zm0-4.4l1.8 1.1V7.8l-1.8-1.1v2.2zm3.7 2.2l1.8 1.1V10l-1.8-1.1v2.2zm0 4.4l1.8 1.1v-2.2l-1.8-1.1v2.2zm3.7-2.2l1.8 1.1V12.2l-1.8-1.1v2.2zM12 2L2 7.7v10.6L12 24l10-5.7V7.7L12 2zm8 15.2l-8 4.6-8-4.6V8.8l8-4.6 8 4.6v8.4z" />
                                    </svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-700">Laravel</span>
                            </div>

                            <!-- 2. PHP -->
                            <div
                                class="flex flex-col items-center p-3 rounded-xl hover:bg-slate-50 transition-colors group text-center">
                                <div
                                    class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center p-2 mb-2 group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="#777BB4">
                                        <path
                                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-4.7 12.3H5.8l1-4.6h2.2c1.2 0 1.9.5 1.7 1.6-.2 1.3-1.1 3-3.4 3zm6.4 0h-1.5l1-4.6h2.2c1.2 0 1.9.5 1.7 1.6-.2 1.3-1.1 3-3.4 3zm5.6-2.6c-.2 1.3-1.1 2.6-2.5 2.6h-1.5l1-4.6h1.5c1.1 0 1.7.7 1.5 2z" />
                                    </svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-700">PHP</span>
                            </div>

                            <!-- 3. MySQL -->
                            <div
                                class="flex flex-col items-center p-3 rounded-xl hover:bg-slate-50 transition-colors group text-center">
                                <div
                                    class="w-12 h-12 rounded-xl bg-sky-50 flex items-center justify-center p-2 mb-2 group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="#00758F">
                                        <path
                                            d="M12.4 3.5c-3.1 0-5.8 1.8-6.9 4.5-.4-.1-.8-.1-1.2-.1-2.4 0-4.3 1.9-4.3 4.3 0 2.2 1.6 4 3.7 4.3v.1h.4c.5 2.3 2.5 4 4.9 4 1.9 0 3.6-1.1 4.4-2.7 1.1.5 2.4.8 3.7.8 4.7 0 8.6-3.8 8.6-8.5-.1-3.7-3.2-6.7-7.3-6.7z" />
                                    </svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-700">MySQL</span>
                            </div>

                            <!-- 4. JavaScript -->
                            <div
                                class="flex flex-col items-center p-3 rounded-xl hover:bg-slate-50 transition-colors group text-center">
                                <div
                                    class="w-12 h-12 rounded-xl bg-yellow-50 flex items-center justify-center p-2 mb-2 group-hover:scale-110 transition-transform">
                                    <div
                                        class="w-7 h-7 bg-[#F7DF1E] rounded text-slate-900 font-extrabold text-xs flex items-center justify-center">
                                        JS
                                    </div>
                                </div>
                                <span class="text-xs font-semibold text-slate-700">JavaScript</span>
                            </div>

                            <!-- 5. Bootstrap -->
                            <div
                                class="flex flex-col items-center p-3 rounded-xl hover:bg-slate-50 transition-colors group text-center">
                                <div
                                    class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center p-2 mb-2 group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="#7952B3">
                                        <path
                                            d="M18.8 4H5.2C4.5 4 4 4.5 4 5.2v13.6c0 .7.5 1.2 1.2 1.2h13.6c.7 0 1.2-.5 1.2-1.2V5.2c0-.7-.5-1.2-1.2-1.2zm-6.2 12.8H8.5V7.2h4.1c1.8 0 3 1.1 3 2.6 0 1.1-.6 1.9-1.6 2.3 1.2.3 1.9 1.3 1.9 2.5 0 1.6-1.4 2.2-3.3 2.2zm.4-6.9h-1.9v1.9h1.9c.7 0 1.2-.3 1.2-.9s-.5-1-1.2-1zm.3 3.6h-2.2v2h2.2c.8 0 1.4-.4 1.4-1s-.6-1-1.4-1z" />
                                    </svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-700">Bootstrap</span>
                            </div>

                            <!-- 6. Tailwind CSS -->
                            <div
                                class="flex flex-col items-center p-3 rounded-xl hover:bg-slate-50 transition-colors group text-center">
                                <div
                                    class="w-12 h-12 rounded-xl bg-teal-50 flex items-center justify-center p-2 mb-2 group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="#38BDF8">
                                        <path
                                            d="M12.001 4.8c-3.2 0-5.2 1.6-6 4.8 1.2-1.6 2.6-2.2 4.2-1.8.913.228 1.565.89 2.288 1.624C13.666 10.618 15.027 12 18.001 12c3.2 0 5.2-1.6 6-4.8-1.2 1.6-2.6 2.2-4.2 1.8-.913-.228-1.565-.89-2.288-1.624C16.337 6.182 14.976 4.8 12.001 4.8zm-6 7.2c-3.2 0-5.2 1.6-6 4.8 1.2-1.6 2.6-2.2 4.2-1.8.913.228 1.565.89 2.288 1.624 1.177 1.194 2.538 2.576 5.512 2.576 3.2 0 5.2-1.6 6-4.8-1.2 1.6-2.6 2.2-4.2 1.8-.913-.228-1.565-.89-2.288-1.624C10.337 13.382 8.976 12 6.001 12z" />
                                    </svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-700">Tailwind CSS</span>
                            </div>

                            <!-- 7. Git -->
                            <div
                                class="flex flex-col items-center p-3 rounded-xl hover:bg-slate-50 transition-colors group text-center">
                                <div
                                    class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center p-2 mb-2 group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="#F05032">
                                        <path
                                            d="M21.7 11.3l-9-9c-.4-.4-1-.4-1.4 0L9.9 3.7l2.3 2.3c.4-.1.9 0 1.2.3.4.4.5 1 .3 1.5l2.2 2.2c.5-.2 1.1-.1 1.5.3.6.6.6 1.5 0 2.1-.6.6-1.5.6-2.1 0-.4-.4-.5-1-.3-1.5L12.9 8.7v4.8c.2.1.3.3.4.5.6.6.6 1.5 0 2.1-.6.6-1.5.6-2.1 0-.6-.6-.6-1.5 0-2.1.2-.2.4-.4.7-.5V8.6c-.3-.1-.5-.3-.7-.5-.4-.4-.5-1-.3-1.5L8.5 4.3 2.3 10.5c-.4.4-.4 1 0 1.4l9 9c.4.4 1 .4 1.4 0l9-9c.4-.4.4-1 0-1.4z" />
                                    </svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-700">Git</span>
                            </div>

                            <!-- 8. VS Code -->
                            <div
                                class="flex flex-col items-center p-3 rounded-xl hover:bg-slate-50 transition-colors group text-center">
                                <div
                                    class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center p-2 mb-2 group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="#007ACC">
                                        <path
                                            d="M17.5 2L7 11.2 3.2 8.3 1.6 9.1l4.4 4-4.4 4 1.6.8L7 15l10.5 9.2 4.9-2.4V4.4L17.5 2zm1.7 16.5l-7.2-6.4 7.2-6.4v12.8z" />
                                    </svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-700">VS Code</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Featured Projects / Proyek Unggulan (Background Netral/Slate) -->
    <section id="projects" class="bg-slate-50 py-16 lg:py-24 border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-8 h-1 bg-emerald-600 rounded-full inline-block"></span>
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Proyek
                            Unggulan</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Featured Projects
                    </h2>
                </div>
                <a href="#projects"
                    class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700 hover:text-emerald-800 transition-colors group">
                    <span>Lihat Semua Proyek</span>
                    <span class="transform group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>

            <!-- Responsive Cards Grid: 1 col Mobile, 2 cols Tablet, 4 cols Desktop -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card 1: Sistem Informasi KKN STAINAA -->
                <div
                    class="bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group">
                    <div class="relative overflow-hidden aspect-video bg-slate-100">
                        <img src="{{ asset('assets/images/project-kkn.jpg') }}" alt="Sistem Informasi KKN STAINAA"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3
                                class="text-base font-bold text-slate-900 mb-1.5 line-clamp-1 group-hover:text-emerald-700 transition-colors">
                                Sistem Informasi KKN STAINAA
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed mb-4 line-clamp-2">
                                Sistem informasi untuk mengelola kegiatan Kuliah Kerja Nyata.
                            </p>
                            <!-- Tech badges -->
                            <div class="flex flex-wrap gap-1.5 mb-5">
                                <span
                                    class="text-[11px] font-medium bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">Laravel</span>
                                <span
                                    class="text-[11px] font-medium bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">MySQL</span>
                                <span
                                    class="text-[11px] font-medium bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">Bootstrap</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                            <button type="button" data-title="Sistem Informasi KKN STAINAA"
                                data-desc="Sistem informasi untuk mengelola pendaftaran, penempatan kelompok, logbook, dan evaluasi kegiatan Kuliah Kerja Nyata mahasiswa."
                                data-img="{{ asset('assets/images/project-kkn.jpg') }}"
                                class="btn-demo flex-1 bg-emerald-700 hover:bg-emerald-600 text-white text-xs font-semibold py-2 px-3 rounded-lg text-center transition-colors cursor-pointer">
                                Lihat Demo
                            </button>
                            <a href="https://github.com/Ridlo218" target="_blank" rel="noopener noreferrer"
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

                <!-- Card 2: SPMB Sianta -->
                <div
                    class="bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group">
                    <div class="relative overflow-hidden aspect-video bg-slate-100">
                        <img src="{{ asset('assets/images/project-spmb.jpg') }}" alt="SPMB Sianta"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3
                                class="text-base font-bold text-slate-900 mb-1.5 line-clamp-1 group-hover:text-emerald-700 transition-colors">
                                SPMB Sianta
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed mb-4 line-clamp-2">
                                Sistem penerimaan mahasiswa baru dengan fitur manajemen siswa, guru, jurusan, dan
                                rombel.
                            </p>
                            <!-- Tech badges -->
                            <div class="flex flex-wrap gap-1.5 mb-5">
                                <span
                                    class="text-[11px] font-medium bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">Laravel</span>
                                <span
                                    class="text-[11px] font-medium bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">MySQL</span>
                                <span
                                    class="text-[11px] font-medium bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">Tailwind</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                            <button type="button" data-title="SPMB Sianta"
                                data-desc="Sistem penerimaan mahasiswa baru komprehensif dengan alur seleksi berkas, ujian CBT, verifikasi dokumen, dan plotting rombel jurusan."
                                data-img="{{ asset('assets/images/project-spmb.jpg') }}"
                                class="btn-demo flex-1 bg-emerald-700 hover:bg-emerald-600 text-white text-xs font-semibold py-2 px-3 rounded-lg text-center transition-colors cursor-pointer">
                                Lihat Demo
                            </button>
                            <a href="https://github.com/Ridlo218" target="_blank" rel="noopener noreferrer"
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

                <!-- Card 3: Minimarket Laravel 12 -->
                <div
                    class="bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group">
                    <div class="relative overflow-hidden aspect-video bg-slate-100">
                        <img src="{{ asset('assets/images/project-minimarket.svg') }}" alt="Minimarket Laravel 12"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3
                                class="text-base font-bold text-slate-900 mb-1.5 line-clamp-1 group-hover:text-emerald-700 transition-colors">
                                Minimarket Laravel 12
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed mb-4 line-clamp-2">
                                Aplikasi minimarket dengan fitur stok, penjualan dan laporan.
                            </p>
                            <!-- Tech badges -->
                            <div class="flex flex-wrap gap-1.5 mb-5">
                                <span
                                    class="text-[11px] font-medium bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">Laravel</span>
                                <span
                                    class="text-[11px] font-medium bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">Bootstrap</span>
                                <span
                                    class="text-[11px] font-medium bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">JavaScript</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                            <button type="button" data-title="Minimarket Laravel 12"
                                data-desc="Sistem Point of Sale (POS) modern berbasis Laravel 12 dengan scanner barcode, manajemen stok real-time, pencatatan kasir, dan laporan laba rugi."
                                data-img="{{ asset('assets/images/project-minimarket.svg') }}"
                                class="btn-demo flex-1 bg-emerald-700 hover:bg-emerald-600 text-white text-xs font-semibold py-2 px-3 rounded-lg text-center transition-colors cursor-pointer">
                                Lihat Demo
                            </button>
                            <a href="https://github.com/Ridlo218" target="_blank" rel="noopener noreferrer"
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

                <!-- Card 4: Website Pesantren -->
                <div
                    class="bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group">
                    <div class="relative overflow-hidden aspect-video bg-slate-100">
                        <img src="{{ asset('assets/images/project-pesantren.svg') }}" alt="Website Pesantren"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3
                                class="text-base font-bold text-slate-900 mb-1.5 line-clamp-1 group-hover:text-emerald-700 transition-colors">
                                Website Pesantren
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed mb-4 line-clamp-2">
                                Website resmi pondok pesantren dengan struktur lengkap.
                            </p>
                            <!-- Tech badges -->
                            <div class="flex flex-wrap gap-1.5 mb-5">
                                <span
                                    class="text-[11px] font-medium bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">Laravel</span>
                                <span
                                    class="text-[11px] font-medium bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">Tailwind</span>
                                <span
                                    class="text-[11px] font-medium bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">Alpine.js</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                            <button type="button" data-title="Website Pesantren"
                                data-desc="Portal profil interaktif Pondok Pesantren Nurul Abror Al-Robbaniyin dengan portal santri, pendaftaran santri baru, dan galeri kajian kitab kuning."
                                data-img="{{ asset('assets/images/project-pesantren.svg') }}"
                                class="btn-demo flex-1 bg-emerald-700 hover:bg-emerald-600 text-white text-xs font-semibold py-2 px-3 rounded-lg text-center transition-colors cursor-pointer">
                                Lihat Demo
                            </button>
                            <a href="https://github.com/Ridlo218" target="_blank" rel="noopener noreferrer"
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
        </div>
    </section>

    <!-- 5. Multi-Column Info Section (Background Putih, 5 Kolom Desktop / Stacked Mobile) -->
    <section class="bg-white py-16 lg:py-24 border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-6 items-start">

                <!-- Kolom 1: Pengalaman Kerja -->
                <div id="experience" class="space-y-6">
                    <div class="flex items-center gap-2">
                        <div
                            class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <!-- Briefcase SVG -->
                            <svg class="w-4 h-4 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Pengalaman Kerja</h3>
                    </div>

                    <!-- Timeline Items -->
                    <div class="space-y-6 relative pl-5 border-l-2 border-slate-100">
                        <!-- Item 1 -->
                        <div class="relative">
                            <span
                                class="absolute -left-[27px] top-1.5 w-3 h-3 rounded-full bg-emerald-600 ring-4 ring-emerald-100"></span>
                            <span class="block text-xs font-semibold text-slate-400">2022 – Sekarang</span>
                            <h4 class="text-xs font-bold text-slate-900 mt-0.5">Web Developer / Programmer</h4>
                            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Pengembangan aplikasi berbasis
                                web.</p>
                        </div>

                        <!-- Item 2 -->
                        <div class="relative">
                            <span
                                class="absolute -left-[27px] top-1.5 w-3 h-3 rounded-full bg-emerald-600 ring-4 ring-emerald-100"></span>
                            <span class="block text-xs font-semibold text-slate-400">2022 – 2025</span>
                            <h4 class="text-xs font-bold text-slate-900 mt-0.5">Sekretaris Pondok Pesantren</h4>
                            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Nurul Abror Al-Robbaniyin</p>
                        </div>

                        <!-- Item 3 -->
                        <div class="relative">
                            <span
                                class="absolute -left-[27px] top-1.5 w-3 h-3 rounded-full bg-emerald-600 ring-4 ring-emerald-100"></span>
                            <span class="block text-xs font-semibold text-slate-400">2022 – 2025</span>
                            <h4 class="text-xs font-bold text-slate-900 mt-0.5">Tenaga Pengajar</h4>
                            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Divisi Tahfidzul Qur'an</p>
                        </div>
                    </div>

                    <a href="#contact"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:text-emerald-800 hover:underline pt-2">
                        <span>Lihat Detail</span>
                        <span>→</span>
                    </a>
                </div>

                <!-- Kolom 2: Pendidikan & Sertifikasi -->
                <div id="education" class="space-y-6">
                    <div class="flex items-center gap-2">
                        <div
                            class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <!-- Academic Cap SVG -->
                            <svg class="w-4 h-4 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Pendidikan</h3>
                    </div>

                    <!-- Riwayat Pendidikan -->
                    <div class="space-y-2 relative pl-5 border-l-2 border-slate-100">
                        <div class="relative">
                            <span
                                class="absolute -left-[27px] top-1.5 w-3 h-3 rounded-full bg-emerald-600 ring-4 ring-emerald-100"></span>
                            <h4 class="text-xs font-bold text-slate-900">S1 — Ilmu Komputer</h4>
                            <p class="text-xs text-slate-600 mt-0.5">STAI Nurul Abror Al-Robbaniyin</p>
                            <span class="block text-[11px] text-slate-400 mt-0.5">2017 – 2021</span>
                        </div>
                    </div>

                    <!-- Sertifikasi & Pelatihan Checklist -->
                    <div class="pt-2">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-3">Sertifikasi &
                            Pelatihan</h4>
                        <ul class="space-y-2.5">
                            <li class="flex items-center gap-2 text-xs text-slate-700">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Laravel Developer</span>
                            </li>
                            <li class="flex items-center gap-2 text-xs text-slate-700">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Web Programming</span>
                            </li>
                            <li class="flex items-center gap-2 text-xs text-slate-700">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <span>UI/UX Design (Basic)</span>
                            </li>
                            <li class="flex items-center gap-2 text-xs text-slate-700">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Digital Marketing (Basic)</span>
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
                <div id="skills" class="space-y-5">
                    <div class="flex items-center gap-2">
                        <div
                            class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <!-- Cog / Skills SVG -->
                            <svg class="w-4 h-4 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Skills</h3>
                    </div>

                    <!-- Skills Horizontal Bars -->
                    <div class="space-y-3.5">
                        <!-- Laravel -->
                        <div>
                            <div class="flex justify-between text-xs font-semibold text-slate-700 mb-1">
                                <span>Laravel</span>
                                <span class="text-emerald-700">92%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-emerald-600 h-1.5 rounded-full w-[92%]"></div>
                            </div>
                        </div>

                        <!-- PHP -->
                        <div>
                            <div class="flex justify-between text-xs font-semibold text-slate-700 mb-1">
                                <span>PHP</span>
                                <span class="text-emerald-700">88%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-emerald-600 h-1.5 rounded-full w-[88%]"></div>
                            </div>
                        </div>

                        <!-- JavaScript -->
                        <div>
                            <div class="flex justify-between text-xs font-semibold text-slate-700 mb-1">
                                <span>JavaScript</span>
                                <span class="text-emerald-700">82%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-emerald-600 h-1.5 rounded-full w-[82%]"></div>
                            </div>
                        </div>

                        <!-- MySQL -->
                        <div>
                            <div class="flex justify-between text-xs font-semibold text-slate-700 mb-1">
                                <span>MySQL</span>
                                <span class="text-emerald-700">85%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-emerald-600 h-1.5 rounded-full w-[85%]"></div>
                            </div>
                        </div>

                        <!-- Bootstrap / Tailwind -->
                        <div>
                            <div class="flex justify-between text-xs font-semibold text-slate-700 mb-1">
                                <span>Bootstrap / Tailwind</span>
                                <span class="text-emerald-700">90%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-emerald-600 h-1.5 rounded-full w-[90%]"></div>
                            </div>
                        </div>

                        <!-- Git & GitHub -->
                        <div>
                            <div class="flex justify-between text-xs font-semibold text-slate-700 mb-1">
                                <span>Git & GitHub</span>
                                <span class="text-emerald-700">85%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-emerald-600 h-1.5 rounded-full w-[85%]"></div>
                            </div>
                        </div>

                        <!-- VS Code -->
                        <div>
                            <div class="flex justify-between text-xs font-semibold text-slate-700 mb-1">
                                <span>VS Code</span>
                                <span class="text-emerald-700">95%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-emerald-600 h-1.5 rounded-full w-[95%]"></div>
                            </div>
                        </div>

                        <!-- Linux / Hosting -->
                        <div>
                            <div class="flex justify-between text-xs font-semibold text-slate-700 mb-1">
                                <span>Linux / Hosting</span>
                                <span class="text-emerald-700">78%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-emerald-600 h-1.5 rounded-full w-[78%]"></div>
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
                <div id="notes" class="space-y-4">
                    <div class="flex items-center gap-2">
                        <div
                            class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <!-- Document / Notebook SVG -->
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

                    <!-- Tutorial Notes List -->
                    <div class="space-y-3.5 pt-1">
                        <!-- Article 1 -->
                        <div class="flex items-start gap-3 group cursor-pointer">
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
                        </div>

                        <!-- Article 2 -->
                        <div class="flex items-start gap-3 group cursor-pointer">
                            <div
                                class="w-12 h-12 rounded-lg overflow-hidden bg-slate-900 shrink-0 border border-slate-200">
                                <img src="{{ asset('assets/images/note-tailwind.svg') }}"
                                    alt="Menggunakan Tailwind CSS di Laravel 12"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            </div>
                            <div>
                                <h4
                                    class="text-xs font-bold text-slate-900 group-hover:text-emerald-700 transition-colors leading-snug line-clamp-2">
                                    Menggunakan Tailwind CSS di Laravel 12
                                </h4>
                                <span class="block text-[11px] text-slate-400 mt-1">3 Mei 2025</span>
                            </div>
                        </div>

                        <!-- Article 3 -->
                        <div class="flex items-start gap-3 group cursor-pointer">
                            <div
                                class="w-12 h-12 rounded-lg overflow-hidden bg-slate-900 shrink-0 border border-slate-200">
                                <img src="{{ asset('assets/images/note-api.svg') }}"
                                    alt="Membuat REST API Menggunakan Laravel"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            </div>
                            <div>
                                <h4
                                    class="text-xs font-bold text-slate-900 group-hover:text-emerald-700 transition-colors leading-snug line-clamp-2">
                                    Membuat REST API Menggunakan Laravel
                                </h4>
                                <span class="block text-[11px] text-slate-400 mt-1">20 Apr 2025</span>
                            </div>
                        </div>
                    </div>

                    <a href="#notes"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:text-emerald-800 hover:underline pt-2">
                        <span>Lihat Semua Notes</span>
                        <span>→</span>
                    </a>
                </div>

                <!-- Kolom 5: Contact -->
                <div id="contact" class="space-y-4">
                    <div class="flex items-center gap-2">
                        <div
                            class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <!-- Contact SVG -->
                            <svg class="w-4 h-4 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">Contact</h3>
                    </div>

                    <p class="text-xs text-slate-500 leading-relaxed">
                        Punya project atau ingin berdiskusi mengenai pengembangan aplikasi? Silakan hubungi saya.
                    </p>

                    <!-- Direct Contact List -->
                    <div class="space-y-2 pt-1 text-xs">
                        <!-- WhatsApp -->
                        @if (!empty($profile->phone))
                            <a href="{{ $profile->whatsapp_url ?? '#' }}" target="_blank" rel="noopener noreferrer"
                                class="flex items-center gap-2 text-slate-700 hover:text-emerald-700 transition-colors">
                                <span
                                    class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                        <path
                                            d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.66c-.19-.09-1.12-.55-1.3-.61-.17-.07-.3-.1-.42.09-.13.19-.49.61-.6.74-.11.13-.23.15-.42.05-.19-.09-.81-.3-1.55-.95-.57-.51-.96-1.14-1.07-1.33-.11-.19-.01-.3.08-.39.09-.09.19-.23.29-.34.09-.12.13-.2.19-.34.07-.13.03-.25-.02-.34-.05-.1-.42-1.01-.58-1.39-.15-.36-.31-.31-.42-.32h-.36c-.13 0-.34.05-.52.25-.18.19-.68.66-.68 1.62 0 .95.69 1.88.79 2.01.1.13 1.37 2.09 3.32 2.93.46.2.83.32 1.11.41.47.15.89.13 1.23.08.38-.06 1.12-.46 1.28-.9.16-.45.16-.83.11-.91-.05-.08-.18-.13-.37-.22z" />
                                    </svg>
                                </span>
                                <div>
                                    <span class="block font-semibold text-slate-800">WhatsApp</span>
                                    <span class="text-slate-500 text-[11px]">{{ $profile->phone }}</span>
                                </div>
                            </a>
                        @endif

                        <!-- Email -->
                        @if (!empty($profile->email))
                            <a href="mailto:{{ $profile->email }}"
                                class="flex items-center gap-2 text-slate-700 hover:text-emerald-700 transition-colors">
                                <span
                                    class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </span>
                                <div>
                                    <span class="block font-semibold text-slate-800">Email</span>
                                    <span class="text-slate-500 text-[11px]">{{ $profile->email }}</span>
                                </div>
                            </a>
                        @endif

                        <!-- GitHub -->
                        @if (!empty($profile->github_url))
                            @php
                                $ghUser = trim(parse_url($profile->github_url, PHP_URL_PATH), '/');
                            @endphp
                            <a href="{{ $profile->github_url }}" target="_blank" rel="noopener noreferrer"
                                class="flex items-center gap-2 text-slate-700 hover:text-emerald-700 transition-colors">
                                <span
                                    class="w-6 h-6 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" />
                                    </svg>
                                </span>
                                <div>
                                    <span class="block font-semibold text-slate-800">GitHub</span>
                                    <span class="text-slate-500 text-[11px]">{{ $ghUser ?: 'GitHub' }}</span>
                                </div>
                            </a>
                        @endif

                        <!-- LinkedIn -->
                        @if (!empty($profile->linkedin_url))
                            @php
                                $liUser = trim(
                                    str_replace('/in/', '', parse_url($profile->linkedin_url, PHP_URL_PATH)),
                                    '/',
                                );
                            @endphp
                            <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer"
                                class="flex items-center gap-2 text-slate-700 hover:text-emerald-700 transition-colors">
                                <span
                                    class="w-6 h-6 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                        <path
                                            d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 8.76a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.74v-8.37H5.07v8.37h2.78z" />
                                    </svg>
                                </span>
                                <div>
                                    <span class="block font-semibold text-slate-800">LinkedIn</span>
                                    <span class="text-slate-500 text-[11px]">{{ $liUser ?: 'LinkedIn' }}</span>
                                </div>
                            </a>
                        @endif
                    </div>

                    <!-- Interactive Contact Form -->
                    <form id="contactForm" class="space-y-3 pt-3 border-t border-slate-100" novalidate>
                        @csrf
                        <div>
                            <input type="text" id="senderName" name="name" required
                                data-parsley-required-message="Nama lengkap wajib diisi" placeholder="Nama Anda"
                                class="w-full text-xs px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-800 placeholder-slate-400 focus:bg-white focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600 transition-colors">
                        </div>
                        <div>
                            <input type="email" id="senderEmail" name="email" required data-parsley-type="email"
                                data-parsley-required-message="Alamat email wajib diisi"
                                data-parsley-type-message="Format email tidak valid" placeholder="Email Anda"
                                class="w-full text-xs px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-800 placeholder-slate-400 focus:bg-white focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600 transition-colors">
                        </div>
                        <div>
                            <textarea id="senderMessage" name="message" rows="3" required data-parsley-minlength="10"
                                data-parsley-required-message="Pesan wajib diisi" data-parsley-minlength-message="Pesan minimal 10 karakter"
                                placeholder="Pesan singkat..."
                                class="w-full text-xs px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-800 placeholder-slate-400 focus:bg-white focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600 resize-none transition-colors"></textarea>
                        </div>
                        <button type="submit" id="btnSubmitContact"
                            class="w-full bg-emerald-700 hover:bg-emerald-600 active:bg-emerald-800 text-white text-xs font-semibold py-2.5 px-4 rounded-lg flex items-center justify-center gap-1.5 shadow-sm transition-colors cursor-pointer">
                            <span>Kirim Pesan</span>
                            <svg class="w-3.5 h-3.5 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- 6. Footer (Dark Emerald Background) -->
    <footer class="bg-[#062419] text-white pt-12 pb-8 border-t border-emerald-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="flex flex-col lg:flex-row items-center justify-between gap-6 pb-8 border-b border-emerald-900/40">
                <!-- Brand / Logo -->
                <div class="flex items-center gap-3">
                    <img src="{{ asset('assets/images/logo.png') }}"
                        alt="Logo {{ $profile->full_name ?? 'Ainur Ridlo' }}" class="w-8 h-8 object-contain">
                    <div>
                        <span class="block text-base font-bold text-white tracking-tight">{{ $nameMain }}
                            @if ($degree)
                                , <span class="text-emerald-400">{{ $degree }}</span>
                            @endif
                        </span>
                        <span
                            class="block text-xs font-medium text-emerald-300/80">{{ $profile->title ?? 'Web Developer & Educator' }}</span>
                    </div>
                </div>

                <!-- Philosophy Quote -->
                <p class="text-xs sm:text-sm italic text-emerald-200/70 text-center max-w-md leading-relaxed">
                    "{{ $profile->footer_quote ?? 'Terus belajar, terus berkarya, untuk memberikan manfaat yang lebih luas.' }}"
                </p>

                <!-- Footer Social Media Links -->
                <div class="flex items-center gap-4">
                    @if (!empty($profile->github_url))
                        <a href="{{ $profile->github_url }}" target="_blank" rel="noopener noreferrer"
                            aria-label="GitHub" class="text-slate-300 hover:text-white transition-colors">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" />
                            </svg>
                        </a>
                    @endif

                    @if (!empty($profile->linkedin_url))
                        <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer"
                            aria-label="LinkedIn" class="text-slate-300 hover:text-white transition-colors">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 8.76a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.74v-8.37H5.07v8.37h2.78z" />
                            </svg>
                        </a>
                    @endif

                    @if (!empty($profile->youtube_url))
                        <a href="{{ $profile->youtube_url }}" target="_blank" rel="noopener noreferrer"
                            aria-label="YouTube" class="text-slate-300 hover:text-white transition-colors">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                            </svg>
                        </a>
                    @endif

                    @if (!empty($profile->whatsapp_url))
                        <a href="{{ $profile->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                            aria-label="WhatsApp" class="text-slate-300 hover:text-white transition-colors">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.66c-.19-.09-1.12-.55-1.3-.61-.17-.07-.3-.1-.42.09-.13.19-.49.61-.6.74-.11.13-.23.15-.42.05-.19-.09-.81-.3-1.55-.95-.57-.51-.96-1.14-1.07-1.33-.11-.19-.01-.3.08-.39.09-.09.19-.23.29-.34.09-.12.13-.2.19-.34.07-.13.03-.25-.02-.34-.05-.1-.42-1.01-.58-1.39-.15-.36-.31-.31-.42-.32h-.36c-.13 0-.34.05-.52.25-.18.19-.68.66-.68 1.62 0 .95.69 1.88.79 2.01.1.13 1.37 2.09 3.32 2.93.46.2.83.32 1.11.41.47.15.89.13 1.23.08.38-.06 1.12-.46 1.28-.9.16-.45.16-.83.11-.91-.05-.08-.18-.13-.37-.22z" />
                            </svg>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Copyright -->
            <div class="pt-6 text-center lg:text-right">
                <p class="text-xs text-emerald-400/60">
                    &copy; {{ date('Y') }} {{ $profile->full_name ?? 'Ainur Ridlo' }}. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Local JavaScript Libraries (NO CDN, strict local helper call) -->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/parsley.min.js') }}"></script>
    <script src="{{ asset('assets/js/sweetalert2.all.min.js') }}"></script>

    <!-- Interactive Scripts: Form Handling, Parsley, SweetAlert2 & Navigation -->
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

            // Handle Contact Form Submit with Parsley Validation & AJAX to Database
            $('#contactForm').on('submit', function(e) {
                e.preventDefault();
                var form = $(this);

                // Check Parsley validation
                if (form.parsley().isValid()) {
                    var submitBtn = $('#btnSubmitContact');
                    var originalHtml = submitBtn.html();
                    var senderName = $('#senderName').val();

                    // Loading State
                    submitBtn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed');
                    submitBtn.html('<span>Mengirim...</span>');

                    $.ajax({
                        url: "{{ route('contact.store') }}",
                        type: 'POST',
                        data: form.serialize(),
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            submitBtn.prop('disabled', false).removeClass(
                                'opacity-75 cursor-not-allowed');
                            submitBtn.html(originalHtml);

                            form[0].reset();
                            form.parsley().reset();

                            // SweetAlert2 with Emerald Theme (#059669)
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
            $('.btn-demo').on('click', function(e) {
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

            // Mobile Hamburger Menu Toggle
            $('#mobileMenuBtn').on('click', function() {
                $('#mobileMenu').toggleClass('hidden');
            });

            // Auto close mobile menu when nav item clicked
            $('#mobileMenu a').on('click', function() {
                $('#mobileMenu').addClass('hidden');
            });
        });
    </script>
</body>

</html>
