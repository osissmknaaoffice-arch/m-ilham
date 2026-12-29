@extends('layouts.admin')

@section('title', 'Kelola Proyek')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Kelola Proyek</h1>
            <p class="text-xs text-slate-500 mt-1">Daftar semua proyek portofolio yang dapat ditampilkan kepada pengunjung.</p>
        </div>
        <button type="button" id="btnOpenAddModal" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-700/20 transition-all cursor-pointer flex items-center gap-2 self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Proyek Baru</span>
        </button>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold uppercase tracking-wider">
                        <th class="py-4 px-6">Nama Proyek</th>
                        <th class="py-4 px-6">Klien</th>
                        <th class="py-4 px-6">Tanggal</th>
                        <th class="py-4 px-6">Teknologi</th>
                        <th class="py-4 px-6">Tautan</th>
                        <th class="py-4 px-6 text-center">Unggulan</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($projects as $p)
                        <tr class="hover:bg-slate-50/70 transition-colors" id="project-row-{{ $p->id }}">
                            <td class="py-4 px-6 font-bold text-slate-900">
                                <div>{{ $p->title }}</div>
                                <div class="text-[11px] font-normal text-slate-400 max-w-xs truncate">{{ $p->excerpt }}</div>
                            </td>
                            <td class="py-4 px-6 text-slate-600">{{ $p->client_name ?? '-' }}</td>
                            <td class="py-4 px-6 text-slate-500">
                                {{ $p->project_date ? \Carbon\Carbon::parse($p->project_date)->format('d M Y') : '-' }}
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex flex-wrap gap-1">
                                    @forelse($p->technologies as $t)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            {{ $t->name }}
                                        </span>
                                    @empty
                                        <span class="text-slate-400 text-[11px]">-</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2">
                                    @if($p->demo_url)
                                        <a href="{{ $p->demo_url }}" target="_blank" class="p-1.5 rounded-lg text-emerald-600 hover:bg-emerald-50" title="Demo">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                            </svg>
                                        </a>
                                    @endif
                                    @if($p->github_url)
                                        <a href="{{ $p->github_url }}" target="_blank" class="p-1.5 rounded-lg text-slate-600 hover:bg-slate-100" title="GitHub">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($p->is_featured)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-500">
                                        Tidak
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" class="btn-edit p-1.5 rounded-lg text-blue-600 hover:bg-blue-50 cursor-pointer"
                                            data-id="{{ $p->id }}"
                                            data-title="{{ $p->title }}"
                                            data-excerpt="{{ $p->excerpt }}"
                                            data-client="{{ $p->client_name }}"
                                            data-date="{{ $p->project_date ? \Carbon\Carbon::parse($p->project_date)->format('Y-m-d') : '' }}"
                                            data-demo="{{ $p->demo_url }}"
                                            data-github="{{ $p->github_url }}"
                                            data-featured="{{ $p->is_featured ? '1' : '0' }}"
                                            data-techs="{{ json_encode($p->technologies->pluck('id')) }}">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button type="button" class="btn-delete p-1.5 rounded-lg text-red-600 hover:bg-red-50 cursor-pointer" data-id="{{ $p->id }}" data-title="{{ $p->title }}">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Belum ada proyek yang ditambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Form Proyek (Tambah / Edit) -->
<div id="projectModal" class="fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
            <h3 id="modalTitle" class="text-lg font-bold text-slate-900">Tambah Proyek Baru</h3>
            <button type="button" id="btnCloseModal" class="p-2 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="projectForm" method="POST" data-parsley-validate novalidate>
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" id="projectId">

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Judul Proyek</label>
                    <input type="text" name="title" id="pTitle" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Klien / Lembaga</label>
                    <input type="text" name="client_name" id="pClient" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal Pengerjaan</label>
                    <input type="date" name="project_date" id="pDate" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ringkasan Singkat (Excerpt)</label>
                    <textarea name="excerpt" id="pExcerpt" rows="2" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Demo URL</label>
                        <input type="url" name="demo_url" id="pDemo" placeholder="https://" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">GitHub URL</label>
                        <input type="url" name="github_url" id="pGithub" placeholder="https://" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                </div>

                <!-- Technologies Checkboxes -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Teknologi / Stack</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 max-h-36 overflow-y-auto p-2 border border-slate-100 rounded-xl bg-slate-50/60">
                        @foreach($skills as $sk)
                            <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                                <input type="checkbox" name="technologies[]" value="{{ $sk->id }}" class="tech-checkbox rounded text-emerald-600 focus:ring-emerald-500">
                                <span>{{ $sk->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Featured Checkbox -->
                <div class="pt-2">
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_featured" id="pFeatured" value="1" checked class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                        <span class="text-xs font-semibold text-slate-700">Tampilkan sebagai Proyek Unggulan di Portofolio</span>
                    </label>
                </div>
            </div>

            <div class="mt-8 pt-4 border-t border-slate-100 flex justify-end gap-3">
                <button type="button" id="btnCancelModal" class="px-5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer">Batal</button>
                <button type="submit" id="btnSubmitProject" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-700/20 cursor-pointer">Simpan Proyek</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        var modal = $('#projectModal');
        var form = $('#projectForm');

        $('#btnOpenAddModal').on('click', function() {
            $('#modalTitle').text('Tambah Proyek Baru');
            $('#formMethod').val('POST');
            form.attr('action', "{{ route('admin.projects.store') }}");
            form[0].reset();
            $('.tech-checkbox').prop('checked', false);
            modal.removeClass('hidden');
        });

        $('#btnCloseModal, #btnCancelModal').on('click', function() {
            modal.addClass('hidden');
        });

        // Edit Button Click
        $('.btn-edit').on('click', function() {
            var id = $(this).data('id');
            $('#modalTitle').text('Edit Proyek');
            $('#formMethod').val('PUT');
            form.attr('action', '/admin/projects/' + id);

            $('#pTitle').val($(this).data('title'));
            $('#pClient').val($(this).data('client'));
            $('#pDate').val($(this).data('date'));
            $('#pExcerpt').val($(this).data('excerpt'));
            $('#pDemo').val($(this).data('demo'));
            $('#pGithub').val($(this).data('github'));
            $('#pFeatured').prop('checked', $(this).data('featured') == 1);

            $('.tech-checkbox').prop('checked', false);
            var techs = $(this).data('techs');
            if (Array.isArray(techs)) {
                techs.forEach(function(tId) {
                    $('.tech-checkbox[value="' + tId + '"]').prop('checked', true);
                });
            }

            modal.removeClass('hidden');
        });

        // Form Submit AJAX
        form.parsley();
        form.on('submit', function(e) {
            e.preventDefault();
            if (form.parsley().isValid()) {
                var btn = $('#btnSubmitProject');
                var orig = btn.html();
                btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed').text('Menyimpan...');

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: form.serialize(),
                    success: function(res) {
                        btn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed').html(orig);
                        modal.addClass('hidden');
                        Swal.fire({
                            title: 'Berhasil!',
                            text: res.message,
                            icon: 'success',
                            confirmButtonColor: '#059669',
                            customClass: { popup: 'rounded-2xl' }
                        }).then(function() {
                            location.reload();
                        });
                    },
                    error: function() {
                        btn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed').html(orig);
                        Swal.fire({
                            title: 'Gagal',
                            text: 'Gagal menyimpan proyek. Periksa kembali formulir.',
                            icon: 'error',
                            confirmButtonColor: '#059669',
                            customClass: { popup: 'rounded-2xl' }
                        });
                    }
                });
            }
        });

        // Delete AJAX
        $('.btn-delete').on('click', function() {
            var id = $(this).data('id');
            var title = $(this).data('title');

            Swal.fire({
                title: 'Hapus Proyek?',
                text: 'Apakah Anda yakin ingin menghapus proyek "' + title + '"?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl' }
            }).then(function(result) {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/admin/projects/' + id,
                        type: 'DELETE',
                        success: function(res) {
                            Swal.fire({
                                title: 'Terhapus!',
                                text: res.message,
                                icon: 'success',
                                confirmButtonColor: '#059669',
                                customClass: { popup: 'rounded-2xl' }
                            });
                            $('#project-row-' + id).remove();
                        }
                    });
                }
            });
        });
    });
</script>
@endpush
