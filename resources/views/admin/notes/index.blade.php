@extends('layouts.admin')

@section('title', 'Catatan (Notes)')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Catatan (Notes)</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola artikel teknis, catatan pengembangan, dan tutorial yang dipublikasikan.</p>
        </div>
        <button type="button" id="btnOpenAddModal" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-700/20 transition-all cursor-pointer flex items-center gap-2 self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Catatan Baru</span>
        </button>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold uppercase tracking-wider">
                        <th class="py-4 px-6">Judul Catatan</th>
                        <th class="py-4 px-6">Kategori</th>
                        <th class="py-4 px-6 text-center">Status</th>
                        <th class="py-4 px-6 text-center">Views</th>
                        <th class="py-4 px-6">Tanggal Rilis</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($notes as $n)
                        <tr class="hover:bg-slate-50/70 transition-colors" id="note-row-{{ $n->id }}">
                            <td class="py-4 px-6 font-bold text-slate-900">
                                <div>{{ $n->title }}</div>
                                <div class="text-[11px] font-normal text-slate-400 max-w-sm truncate">{{ $n->summary }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $n->category->name ?? 'Umum' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($n->is_published)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        Terbit
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-500">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center font-semibold text-slate-600">{{ $n->views_count }}</td>
                            <td class="py-4 px-6 text-slate-500">
                                {{ $n->published_at ? \Carbon\Carbon::parse($n->published_at)->format('d M Y') : '-' }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" class="btn-edit p-1.5 rounded-lg text-blue-600 hover:bg-blue-50 cursor-pointer"
                                            data-id="{{ $n->id }}"
                                            data-title="{{ $n->title }}"
                                            data-category="{{ $n->category_id }}"
                                            data-summary="{{ $n->summary }}"
                                            data-content="{{ $n->content }}"
                                            data-published="{{ $n->is_published ? '1' : '0' }}">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button type="button" class="btn-delete p-1.5 rounded-lg text-red-600 hover:bg-red-50 cursor-pointer" data-id="{{ $n->id }}" data-title="{{ $n->title }}">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">Belum ada catatan yang ditambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Notes -->
<div id="noteModal" class="fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
            <h3 id="modalTitle" class="text-lg font-bold text-slate-900">Tambah Catatan Baru</h3>
            <button type="button" id="btnCloseModal" class="p-2 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="noteForm" method="POST" data-parsley-validate novalidate>
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Judul Catatan</label>
                    <input type="text" name="title" id="nTitle" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kategori</label>
                    <select name="category_id" id="nCategory" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ringkasan (Summary)</label>
                    <textarea name="summary" id="nSummary" rows="2" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Isi Konten Lengkap</label>
                    <textarea name="content" id="nContent" rows="5" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none font-mono text-xs"></textarea>
                </div>

                <div class="pt-2">
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_published" id="nPublished" value="1" checked class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                        <span class="text-xs font-semibold text-slate-700">Publikasikan Catatan Ini</span>
                    </label>
                </div>
            </div>

            <div class="mt-8 pt-4 border-t border-slate-100 flex justify-end gap-3">
                <button type="button" id="btnCancelModal" class="px-5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer">Batal</button>
                <button type="submit" id="btnSubmitNote" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-700/20 cursor-pointer">Simpan Catatan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        var modal = $('#noteModal');
        var form = $('#noteForm');

        $('#btnOpenAddModal').on('click', function() {
            $('#modalTitle').text('Tambah Catatan Baru');
            $('#formMethod').val('POST');
            form.attr('action', "{{ route('admin.notes.store') }}");
            form[0].reset();
            modal.removeClass('hidden');
        });

        $('#btnCloseModal, #btnCancelModal').on('click', function() {
            modal.addClass('hidden');
        });

        $('.btn-edit').on('click', function() {
            var id = $(this).data('id');
            $('#modalTitle').text('Edit Catatan');
            $('#formMethod').val('PUT');
            form.attr('action', '/admin/notes/' + id);

            $('#nTitle').val($(this).data('title'));
            $('#nCategory').val($(this).data('category'));
            $('#nSummary').val($(this).data('summary'));
            $('#nContent').val($(this).data('content'));
            $('#nPublished').prop('checked', $(this).data('published') == 1);

            modal.removeClass('hidden');
        });

        form.parsley();
        form.on('submit', function(e) {
            e.preventDefault();
            if (form.parsley().isValid()) {
                var btn = $('#btnSubmitNote');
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
                            text: 'Gagal menyimpan catatan.',
                            icon: 'error',
                            confirmButtonColor: '#059669',
                            customClass: { popup: 'rounded-2xl' }
                        });
                    }
                });
            }
        });

        $('.btn-delete').on('click', function() {
            var id = $(this).data('id');
            var title = $(this).data('title');

            Swal.fire({
                title: 'Hapus Catatan?',
                text: 'Apakah Anda yakin ingin menghapus catatan "' + title + '"?',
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
                        url: '/admin/notes/' + id,
                        type: 'DELETE',
                        success: function(res) {
                            Swal.fire({
                                title: 'Terhapus!',
                                text: res.message,
                                icon: 'success',
                                confirmButtonColor: '#059669',
                                customClass: { popup: 'rounded-2xl' }
                            });
                            $('#note-row-' + id).remove();
                        }
                    });
                }
            });
        });
    });
</script>
@endpush
