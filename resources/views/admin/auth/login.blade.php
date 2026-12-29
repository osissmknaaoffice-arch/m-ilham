<!DOCTYPE html>
<html lang="id" class="h-full bg-[#03251c]">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - M. Ilham Control Panel</title>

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

<body class="h-full font-sans antialiased bg-[#03251c] text-slate-100 flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Logo / Brand Header -->
        <div class="text-center mb-8">
            <div
                class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-emerald-500/20 text-emerald-400 font-mono font-bold text-2xl border border-emerald-500/30 shadow-lg mb-4">
                &lt;/&gt;
            </div>
            <h1 class="text-2xl font-extrabold text-white tracking-tight">Muhammad Ilham</h1>
            <p class="text-xs font-semibold text-emerald-400/90 tracking-wide mt-1">Control Panel &bull; Laravel 12</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-3xl p-8 sm:p-10 shadow-2xl text-slate-800 border border-emerald-950/20">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-900 tracking-tight">Masuk ke Akun</h2>
                <p class="text-xs text-slate-500 mt-1">Masukkan email dan kata sandi Anda untuk mengakses dashboard.</p>
            </div>

            <!-- Form with local Parsley validation -->
            <form id="loginForm" action="{{ route('admin.login.submit') }}" method="POST" data-parsley-validate
                novalidate>
                @csrf

                <!-- Email Input -->
                <div class="mb-4">
                    <label for="email"
                        class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email</label>
                    <div class="relative">
                        <div
                            class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <input type="email" name="email" id="email" required data-parsley-type="email"
                            data-parsley-required-message="Email wajib diisi."
                            data-parsley-type-message="Format email tidak valid."
                            value="{{ old('email', 'admin@ainurridlo.com') }}" placeholder="nama@email.com"
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:outline-none transition-colors">
                    </div>
                </div>

                <!-- Password Input -->
                <div class="mb-5">
                    <label for="password"
                        class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kata Sandi</label>
                    <div class="relative">
                        <div
                            class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" name="password" id="password" required
                            data-parsley-required-message="Kata sandi wajib diisi." placeholder="••••••••"
                            value="password"
                            class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:outline-none transition-colors">
                        <button type="button" id="togglePasswordBtn"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                            <svg id="eyeIcon" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Forgot -->
                <div class="flex items-center justify-between mb-6 text-xs">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember"
                            class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                        <span class="text-slate-600 font-medium">Ingat saya</span>
                    </label>
                    <span class="text-slate-400 text-[11px]">Default: ilhamyze@gmail.com / engkok123</span>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="submitBtn"
                    class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-lg shadow-emerald-700/25 transition-all transform hover:-translate-y-0.5 cursor-pointer flex items-center justify-center gap-2">
                    <span>Masuk ke Dashboard</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>
        </div>

        <!-- Back to Website -->
        <div class="text-center mt-6">
            <a href="{{ route('index') }}"
                class="text-xs font-semibold text-emerald-300/80 hover:text-white transition-colors inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Halaman Portofolio</span>
            </a>
        </div>
    </div>

    <!-- Local JS Libraries -->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/parsley.min.js') }}"></script>
    <script src="{{ asset('assets/js/sweetalert2.all.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Password Toggle
            $('#togglePasswordBtn').on('click', function() {
                var passInput = $('#password');
                if (passInput.attr('type') === 'password') {
                    passInput.attr('type', 'text');
                } else {
                    passInput.attr('type', 'password');
                }
            });

            // Handle AJAX Submit with Parsley Validation
            $('#loginForm').parsley();

            $('#loginForm').on('submit', function(e) {
                e.preventDefault();

                var form = $(this);
                if (form.parsley().isValid()) {
                    var submitBtn = $('#submitBtn');
                    var origHtml = submitBtn.html();

                    submitBtn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed').text(
                        'Memproses...');

                    $.ajax({
                        url: form.attr('action'),
                        type: 'POST',
                        data: form.serialize(),
                        success: function(res) {
                            if (res.status === 'success') {
                                Swal.fire({
                                    title: 'Berhasil!',
                                    text: res.message,
                                    icon: 'success',
                                    confirmButtonColor: '#059669',
                                    timer: 1500,
                                    showConfirmButton: false,
                                    customClass: {
                                        popup: 'rounded-2xl'
                                    }
                                });

                                setTimeout(function() {
                                    window.location.href = res.redirect;
                                }, 1000);
                            }
                        },
                        error: function(xhr) {
                            submitBtn.prop('disabled', false).removeClass(
                                'opacity-75 cursor-not-allowed').html(origHtml);

                            var errMsg = 'Kombinasi email dan kata sandi salah.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errMsg = xhr.responseJSON.message;
                            }

                            Swal.fire({
                                title: 'Gagal Masuk',
                                text: errMsg,
                                icon: 'error',
                                confirmButtonColor: '#059669',
                                customClass: {
                                    popup: 'rounded-2xl'
                                }
                            });
                        }
                    });
                }
            });
        });
    </script>
</body>

</html>
