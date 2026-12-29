@extends('layouts.admin')

@section('title', 'Profil & Hero')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Profil & Hero</h1>
                <p class="text-xs text-slate-500 mt-1">Kelola foto hero section, data profil pribadi, kontak WhatsApp, dan
                    tautan media sosial.</p>
            </div>
            <a href="{{ route('index') }}" target="_blank"
                class="self-start sm:self-auto px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-semibold flex items-center gap-1.5 transition-colors border border-emerald-200">
                <span>Lihat Website</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </div>

        <div class="bg-white rounded-3xl border border-slate-100 p-6 sm:p-8 shadow-sm">
            <form id="profileForm" action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data"
                data-parsley-validate novalidate>
                @csrf

                <!-- Hidden Inputs for Resets -->
                <input type="hidden" name="reset_avatar" id="resetAvatarFlag" value="0">
                <input type="hidden" name="reset_resume" id="resetResumeFlag" value="0">

                <div class="space-y-8">
                    <!-- 1. SECTION FOTO HERO & AVATAR -->
                    <div class="p-5 sm:p-6 rounded-2xl bg-slate-50/80 border border-slate-200/80">
                        <div class="flex items-center gap-2 mb-4 pb-3 border-b border-slate-200">
                            <div
                                class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                <svg class="w-4 h-4 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-slate-800">Foto Hero Section & Profil</h2>
                                <p class="text-[11px] text-slate-500">Foto ini tampil sebagai gambar utama di Hero Landing
                                    Page dan avatar Admin Panel.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                            <!-- Preview Card (Emulating Landing Page Emerald Hero) -->
                            <div class="md:col-span-5 flex flex-col items-center">
                                <div
                                    class="w-full relative rounded-2xl bg-gradient-to-b from-[#062419] to-[#03150e] p-4 border border-emerald-900/60 shadow-lg flex flex-col items-center justify-end overflow-hidden min-h-[220px]">
                                    <!-- Subtle Glow Effect -->
                                    <div
                                        class="absolute -top-12 -left-12 w-32 h-32 bg-emerald-500/20 rounded-full blur-2xl pointer-events-none">
                                    </div>

                                    <!-- Floating Tagline Live Preview -->
                                    <div id="previewTaglineBadge"
                                        class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-emerald-950/80 border border-emerald-500/40 text-[10px] font-semibold text-emerald-300 flex items-center gap-1.5 shadow-sm">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                        <span id="previewTaglineText">{{ $profile->tagline ?: 'Hero Badge' }}</span>
                                    </div>

                                    <!-- Live Avatar Preview -->
                                    <img id="avatarPreview"
                                        src="{{ $profile->avatar_url ?? asset('assets/images/hero-person-clean.png') }}"
                                        alt="Preview Foto Hero"
                                        class="max-h-48 sm:max-h-52 w-auto object-contain object-bottom drop-shadow-xl transition-all">

                                    <div
                                        class="absolute bottom-2 left-2 px-2 py-0.5 rounded bg-black/60 text-white text-[10px] font-mono">
                                        Live Preview
                                    </div>
                                </div>
                                <span id="badgePhotoChanged"
                                    class="hidden mt-2 text-xs font-semibold text-emerald-600 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">
                                    Foto baru terpilih (Klik Simpan)
                                </span>
                            </div>

                            <!-- Upload Actions & Tips -->
                            <div class="md:col-span-7 space-y-4">
                                <div>
                                    <label
                                        class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Unggah
                                        Foto Baru</label>
                                    <div class="flex flex-wrap items-center gap-3">
                                        <label for="avatarInput"
                                            class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-2 cursor-pointer shadow-sm shadow-emerald-700/20 transition-all">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                            <span>Pilih File Gambar</span>
                                        </label>
                                        <input type="file" id="avatarInput" name="avatar"
                                            accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml" class="hidden">

                                        <button type="button" id="btnResetAvatar"
                                            class="px-4 py-2.5 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-semibold flex items-center gap-1.5 transition-colors cursor-pointer">
                                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                            </svg>
                                            <span>Kembalikan Foto Bawaan</span>
                                        </button>
                                    </div>
                                    <p id="fileNameDisplay" class="text-xs text-slate-500 mt-2 italic">Belum ada file baru
                                        dipilih.</p>
                                </div>

                                <div
                                    class="bg-emerald-50/60 border border-emerald-100 rounded-xl p-3.5 text-xs text-slate-600 space-y-1">
                                    <p class="font-bold text-emerald-900 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Tips Format Foto Hero:</span>
                                    </p>
                                    <ul class="list-disc list-inside text-[11px] text-slate-600 space-y-0.5">
                                        <li>Format: <strong>PNG (latar belakang transparan)</strong> sangat disarankan agar
                                            menyatu halus dengan warna hijau emerald.</li>
                                        <li>Bisa juga menggunakan JPG atau WebP resolusi potret (Maksimal 5MB).</li>
                                        <li>Perubahan foto akan langsung memperbarui landing page dan avatar admin setelah
                                            disimpan.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. SECTION INFORMASI HERO & UTAMA -->
                    <div>
                        <h3
                            class="text-xs font-bold text-emerald-700 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span>Informasi Utama Hero Landing Page</span>
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nama Lengkap -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama
                                    Lengkap & Gelar</label>
                                <input type="text" name="full_name" required
                                    value="{{ old('full_name', $profile->full_name ?? '') }}"
                                    placeholder="Contoh: Ainur Ridlo, S.Kom."
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                <span class="text-[11px] text-slate-400 mt-1 block">Gelar akademik setelah koma (,) akan
                                    otomatis dihiasi warna emerald cerah.</span>
                            </div>

                            <!-- Title / Profesi -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Profesi
                                    / Title</label>
                                <input type="text" name="title" required
                                    value="{{ old('title', $profile->title ?? '') }}"
                                    placeholder="Contoh: Web Developer & Educator"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>

                            <!-- Tagline Hero -->
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tagline
                                    Hero Badge</label>
                                <input type="text" id="taglineInput" name="tagline"
                                    value="{{ old('tagline', $profile->tagline ?? '') }}"
                                    placeholder="Contoh: Code Teach Build Better"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                <span class="text-[11px] text-slate-400 mt-1 block">Ditampilkan sebagai lencana elegan di
                                    samping teks hero section.</span>
                            </div>
                        </div>
                    </div>

                    <!-- 3. SECTION KONTAK & MEDIA SOSIAL -->
                    <div class="pt-6 border-t border-slate-100">
                        <h3
                            class="text-xs font-bold text-emerald-700 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span>Kontak WhatsApp & Media Sosial</span>
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- No. WhatsApp / Telepon -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                    <span class="text-emerald-700">●</span> No. WhatsApp / Telepon
                                </label>
                                <input type="text" name="phone" required
                                    value="{{ old('phone', $profile->phone ?? '') }}"
                                    placeholder="Contoh: +62 823-3737-0532 atau 082337370532"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                <span class="text-[11px] text-slate-400 mt-1 block">Tautan wa.me di Hero, Contact, & Footer
                                    otomatis disinkronkan ke nomor ini.</span>
                            </div>

                            <!-- Email Kontak -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email
                                    Kontak</label>
                                <input type="email" name="email" required
                                    value="{{ old('email', $profile->email ?? '') }}"
                                    placeholder="Contoh: ainurridlo99@gmail.com"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>

                            <!-- GitHub URL -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">GitHub
                                    URL</label>
                                <input type="url" name="github_url"
                                    value="{{ old('github_url', $profile->github_url ?? '') }}"
                                    placeholder="https://github.com/username"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>

                            <!-- LinkedIn URL -->
                            <div>
                                <label
                                    class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">LinkedIn
                                    URL</label>
                                <input type="url" name="linkedin_url"
                                    value="{{ old('linkedin_url', $profile->linkedin_url ?? '') }}"
                                    placeholder="https://linkedin.com/in/username"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>

                            <!-- YouTube URL -->
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">YouTube
                                    URL</label>
                                <input type="url" name="youtube_url"
                                    value="{{ old('youtube_url', $profile->youtube_url ?? '') }}"
                                    placeholder="https://youtube.com/@username"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- 4. SECTION DESKRIPSI & NARASI -->
                    <div class="pt-6 border-t border-slate-100">
                        <h3
                            class="text-xs font-bold text-emerald-700 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span>Narasi & Bio Halaman Depan</span>
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Hero Bio -->
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Bio
                                    Singkat Hero Section</label>
                                <textarea name="hero_bio" rows="3"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none leading-relaxed">{{ old('hero_bio', $profile->hero_bio ?? '') }}</textarea>
                                <span class="text-[11px] text-slate-400 mt-1 block">Paragraf pengantar di bawah nama pada
                                    Hero Section landing page.</span>
                            </div>

                            <!-- About Description -->
                            <div class="md:col-span-2">
                                <label
                                    class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Deskripsi
                                    Lengkap Tentang Saya</label>
                                <textarea name="about_description" rows="10"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none leading-relaxed">{{ old('about_description', $profile->about_description ?? '') }}</textarea>
                            </div>

                            <!-- Highlight Box -->
                            <div class="md:col-span-2">
                                <label
                                    class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Highlight
                                    Kutipan Tentang Saya</label>
                                <input type="text" name="about_highlight"
                                    value="{{ old('about_highlight', $profile->about_highlight ?? '') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>

                            <!-- Footer Quote -->
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kutipan
                                    Filosofi Footer</label>
                                <input type="text" name="footer_quote"
                                    value="{{ old('footer_quote', $profile->footer_quote ?? '') }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- 5. SECTION CURRICULUM VITAE (CV / RESUME) -->
                    <div class="pt-6 border-t border-slate-100">
                        <h3
                            class="text-xs font-bold text-emerald-700 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span>File CV / Resume (Opsional)</span>
                        </h3>
                        <div
                            class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold text-slate-800">Dokumen Resume / CV (PDF)</p>
                                @if (!empty($profile->resume_path))
                                    <p class="text-[11px] text-emerald-600 mt-0.5 flex items-center gap-1 font-medium">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Sudah ada file CV aktif: <a href="{{ $profile->resume_url }}"
                                                target="_blank" class="underline font-bold">Unduh / Lihat PDF</a></span>
                                    </p>
                                @else
                                    <p class="text-[11px] text-slate-500 mt-0.5">Belum ada file resume PDF yang diunggah.
                                    </p>
                                @endif
                            </div>
                            <div class="flex items-center gap-2">
                                <label for="resumeInput"
                                    class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold flex items-center gap-1.5 cursor-pointer shadow-xs transition-colors">
                                    <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                    <span>{{ !empty($profile->resume_path) ? 'Ganti File PDF' : 'Upload PDF' }}</span>
                                </label>
                                <input type="file" id="resumeInput" name="resume" accept="application/pdf"
                                    class="hidden">
                            </div>
                        </div>
                        <span id="resumeFileName" class="text-xs text-slate-500 mt-1.5 block italic"></span>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="submit" id="btnSaveProfile"
                        class="px-7 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-md shadow-emerald-700/20 transition-all cursor-pointer flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Simpan Perubahan Profil & Hero</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#profileForm').parsley();

            // Live Tagline preview on typing
            $('#taglineInput').on('input', function() {
                var val = $(this).val().trim();
                $('#previewTaglineText').text(val || 'Hero Badge');
            });

            // Live Image preview on file selection
            $('#avatarInput').on('change', function(e) {
                if (this.files && this.files[0]) {
                    var file = this.files[0];
                    $('#fileNameDisplay').text('File dipilih: ' + file.name + ' (' + (file.size / 1024 /
                        1024).toFixed(2) + ' MB)');

                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#avatarPreview').attr('src', e.target.result);
                        $('#resetAvatarFlag').val('0');
                        $('#badgePhotoChanged').removeClass('hidden').text(
                            'Foto baru terpilih (Klik Simpan Perubahan)');
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Reset Avatar Button
            $('#btnResetAvatar').on('click', function() {
                $('#resetAvatarFlag').val('1');
                $('#avatarInput').val('');
                $('#fileNameDisplay').text('Foto akan dikembalikan ke default bawaan setelah disimpan.');
                $('#avatarPreview').attr('src', "{{ asset('assets/images/hero-person-clean.png') }}");
                $('#badgePhotoChanged').removeClass('hidden').text(
                    'Akan direset ke foto bawaan (Klik Simpan Perubahan)');
            });

            // Resume file display
            $('#resumeInput').on('change', function() {
                if (this.files && this.files[0]) {
                    $('#resumeFileName').text('PDF dipilih: ' + this.files[0].name + ' (' + (this.files[0]
                        .size / 1024 / 1024).toFixed(2) + ' MB)');
                }
            });

            // Submit Form with AJAX (handling Multipart FormData for Image Uploads)
            $('#profileForm').on('submit', function(e) {
                e.preventDefault();
                var form = $(this);

                if (form.parsley().isValid()) {
                    var btn = $('#btnSaveProfile');
                    var orig = btn.html();
                    btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed').html(
                        '<span>Menyimpan Perubahan...</span>');

                    var formData = new FormData(this);

                    $.ajax({
                        url: form.attr('action'),
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(res) {
                            btn.prop('disabled', false).removeClass(
                                'opacity-75 cursor-not-allowed').html(orig);
                            if (res.status === 'success') {
                                // Update header profile in Admin layout dynamically if elements exist
                                if (res.avatar_url) {
                                    $('#adminHeaderAvatar').attr('src', res.avatar_url);
                                    $('#avatarPreview').attr('src', res.avatar_url);
                                }
                                if (res.full_name) {
                                    $('#adminHeaderName').text(res.full_name);
                                }
                                $('#badgePhotoChanged').addClass('hidden');
                                $('#fileNameDisplay').text('Tersimpan dengan sukses.');

                                Swal.fire({
                                    title: 'Berhasil Diperbarui!',
                                    text: res.message,
                                    icon: 'success',
                                    confirmButtonColor: '#059669',
                                    confirmButtonText: 'OK',
                                    customClass: {
                                        popup: 'rounded-2xl shadow-xl'
                                    }
                                });
                            }
                        },
                        error: function(xhr) {
                            btn.prop('disabled', false).removeClass(
                                'opacity-75 cursor-not-allowed').html(orig);
                            var errorMsg =
                                'Gagal menyimpan perubahan. Silakan periksa kembali formulir Anda.';
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                var errors = xhr.responseJSON.errors;
                                var errorList = Object.values(errors).flat().join('<br>');
                                errorMsg = errorList;
                            }

                            Swal.fire({
                                title: 'Gagal Menyimpan',
                                html: '<div class="text-sm text-red-600 text-left">' +
                                    errorMsg + '</div>',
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
@endpush
