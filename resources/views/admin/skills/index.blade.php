@extends('layouts.admin')

@section('title', 'Tech Stack & Skills')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Tech Stack & Skills</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola daftar keahlian, ikon tech stack, dan progress bar kemahiran.</p>
        </div>
        <button type="button" id="btnOpenAddModal" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-700/20 transition-all cursor-pointer flex items-center gap-2 self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Keahlian Baru</span>
        </button>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold uppercase tracking-wider">
                        <th class="py-4 px-6">Nama Keahlian</th>
                        <th class="py-4 px-6">Kemahiran</th>
                        <th class="py-4 px-6 text-center">Tech Stack (Grid)</th>
                        <th class="py-4 px-6 text-center">Skill Bar (Info)</th>
                        <th class="py-4 px-6 text-center">Urutan</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($skills as $s)
                        <tr class="hover:bg-slate-50/70 transition-colors" id="skill-row-{{ $s->id }}">
                            <td class="py-4 px-6 font-bold text-slate-900">{{ $s->name }}</td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-28 bg-slate-100 rounded-full h-2 overflow-hidden">
                                        <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ $s->proficiency_percentage }}%"></div>
                                    </div>
                                    <span class="font-semibold text-slate-600">{{ $s->proficiency_percentage }}%</span>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($s->is_tech_stack)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">Ya</span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($s->is_skill_bar)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Ya</span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center font-semibold text-slate-500">{{ $s->sort_order }}</td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" class="btn-edit p-1.5 rounded-lg text-blue-600 hover:bg-blue-50 cursor-pointer"
                                            data-id="{{ $s->id }}"
                                            data-name="{{ $s->name }}"
                                            data-proficiency="{{ $s->proficiency_percentage }}"
                                            data-techstack="{{ $s->is_tech_stack ? '1' : '0' }}"
                                            data-skillbar="{{ $s->is_skill_bar ? '1' : '0' }}"
                                            data-order="{{ $s->sort_order }}">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button type="button" class="btn-delete p-1.5 rounded-lg text-red-600 hover:bg-red-50 cursor-pointer" data-id="{{ $s->id }}" data-name="{{ $s->name }}">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">Belum ada keahlian yang ditambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Skill -->
<div id="skillModal" class="fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
            <h3 id="modalTitle" class="text-lg font-bold text-slate-900">Tambah Keahlian Baru</h3>
            <button type="button" id="btnCloseModal" class="p-2 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="skillForm" method="POST" data-parsley-validate novalidate>
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Keahlian / Teknologi</label>
                    <input type="text" name="name" id="sName" required placeholder="Contoh: Laravel, Docker, PostgreSQL" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-xs font-bold text-slate-700 uppercase tracking-wider">Persentase Kemahiran</label>
                        <span id="rangeValue" class="text-xs font-bold text-emerald-600">80%</span>
                    </div>
                    <input type="range" name="proficiency_percentage" id="sProficiency" min="10" max="100" value="80" class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-emerald-600">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Urutan Tampil (Sort Order)</label>
                    <input type="number" name="sort_order" id="sOrder" value="0" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>

                <div class="space-y-2 pt-2">
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_tech_stack" id="sTechStack" value="1" checked class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                        <span class="text-xs font-semibold text-slate-700">Tampilkan di Kartu Tech Stack Grid</span>
                    </label>
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_skill_bar" id="sSkillBar" value="1" checked class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                        <span class="text-xs font-semibold text-slate-700">Tampilkan di Kolom Skill Progress Bar</span>
                    </label>
                </div>
            </div>

            <div class="mt-8 pt-4 border-t border-slate-100 flex justify-end gap-3">
                <button type="button" id="btnCancelModal" class="px-5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer">Batal</button>
                <button type="submit" id="btnSubmitSkill" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-700/20 cursor-pointer">Simpan Keahlian</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        var modal = $('#skillModal');
        var form = $('#skillForm');

        $('#sProficiency').on('input', function() {
            $('#rangeValue').text($(this).val() + '%');
        });

        $('#btnOpenAddModal').on('click', function() {
            $('#modalTitle').text('Tambah Keahlian Baru');
            $('#formMethod').val('POST');
            form.attr('action', "{{ route('admin.skills.store') }}");
            form[0].reset();
            $('#sProficiency').val(80);
            $('#rangeValue').text('80%');
            modal.removeClass('hidden');
        });

        $('#btnCloseModal, #btnCancelModal').on('click', function() {
            modal.addClass('hidden');
        });

        $('.btn-edit').on('click', function() {
            var id = $(this).data('id');
            $('#modalTitle').text('Edit Keahlian');
            $('#formMethod').val('PUT');
            form.attr('action', '/admin/skills/' + id);

            $('#sName').val($(this).data('name'));
            var prof = $(this).data('proficiency');
            $('#sProficiency').val(prof);
            $('#rangeValue').text(prof + '%');
            $('#sOrder').val($(this).data('order'));
            $('#sTechStack').prop('checked', $(this).data('techstack') == 1);
            $('#sSkillBar').prop('checked', $(this).data('skillbar') == 1);

            modal.removeClass('hidden');
        });

        form.parsley();
        form.on('submit', function(e) {
            e.preventDefault();
            if (form.parsley().isValid()) {
                var btn = $('#btnSubmitSkill');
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
                            text: 'Gagal menyimpan keahlian.',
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
            var name = $(this).data('name');

            Swal.fire({
                title: 'Hapus Keahlian?',
                text: 'Apakah Anda yakin ingin menghapus keahlian "' + name + '"?',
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
                        url: '/admin/skills/' + id,
                        type: 'DELETE',
                        success: function(res) {
                            Swal.fire({
                                title: 'Terhapus!',
                                text: res.message,
                                icon: 'success',
                                confirmButtonColor: '#059669',
                                customClass: { popup: 'rounded-2xl' }
                            });
                            $('#skill-row-' + id).remove();
                        }
                    });
                }
            });
        });
    });
</script>
@endpush
