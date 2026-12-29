@extends('layouts.admin')

@section('title', 'Pesan Kontak')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pesan Kontak</h1>
            <p class="text-xs text-slate-500 mt-1">Daftar semua pesan masuk dari form kontak di halaman portofolio.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs font-semibold px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200">
                Total: {{ $messages->count() }} Pesan
            </span>
            <span class="text-xs font-semibold px-3 py-1.5 rounded-xl bg-blue-50 text-blue-800 border border-blue-200">
                Belum Dibaca: {{ $unreadMessagesCount }}
            </span>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold uppercase tracking-wider">
                        <th class="py-4 px-6">Pengirim</th>
                        <th class="py-4 px-6">Pesan Masuk</th>
                        <th class="py-4 px-6">Tanggal</th>
                        <th class="py-4 px-6 text-center">Status</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($messages as $index => $m)
                        @php
                            $colors = ['bg-emerald-400', 'bg-blue-400', 'bg-purple-500', 'bg-amber-500'];
                            $bg = $colors[$index % 4];
                            $initial = strtoupper(substr($m->name, 0, 1));
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors {{ !$m->is_read ? 'bg-emerald-50/20' : '' }}" id="message-row-{{ $m->id }}">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full {{ $bg }} text-white font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $initial }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $m->name }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $m->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-semibold text-slate-800">{{ $m->subject ?? 'Pesan Kontak' }}</div>
                                <div class="text-[11px] text-slate-500 truncate max-w-md">{{ $m->message }}</div>
                            </td>
                            <td class="py-4 px-6 text-slate-500">
                                {{ $m->created_at->format('d M Y H:i') }}
                            </td>
                            <td class="py-4 px-6 text-center" id="status-badge-{{ $m->id }}">
                                @if(!$m->is_read)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        Baru
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-500">
                                        Dibaca
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Tombol Baca Detail -->
                                    <button type="button" class="btn-read px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-[11px] cursor-pointer flex items-center gap-1" data-id="{{ $m->id }}">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span>Buka</span>
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <button type="button" class="btn-delete p-1.5 rounded-lg text-red-600 hover:bg-red-50 cursor-pointer" data-id="{{ $m->id }}" data-name="{{ $m->name }}">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">Belum ada pesan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Baca Pesan Modal SweetAlert2
        $('.btn-read').on('click', function() {
            var id = $(this).data('id');
            var row = $('#message-row-' + id);

            $.ajax({
                url: '/admin/messages/' + id,
                type: 'GET',
                success: function(res) {
                    if (res.status === 'success') {
                        var d = res.data;
                        Swal.fire({
                            title: d.name,
                            html: '<div class="text-left text-xs text-slate-600 space-y-2.5">' +
                                  '<p><strong>Email:</strong> <a href="mailto:' + d.email + '" class="text-emerald-600 underline">' + d.email + '</a></p>' +
                                  '<p><strong>Waktu Masuk:</strong> ' + d.created_at + '</p>' +
                                  '<p><strong>Subjek:</strong> ' + d.subject + '</p>' +
                                  '<div class="mt-3 p-3.5 bg-slate-50 rounded-xl border border-slate-100 text-slate-800 text-sm leading-relaxed whitespace-pre-wrap">' + d.message + '</div>' +
                                  '</div>',
                            showCancelButton: true,
                            confirmButtonColor: '#059669',
                            cancelButtonColor: '#64748b',
                            confirmButtonText: 'Balas via Email',
                            cancelButtonText: 'Tutup',
                            customClass: {
                                popup: 'rounded-3xl border border-slate-100 max-w-lg',
                                confirmButton: 'px-5 py-2.5 rounded-xl text-xs font-bold',
                                cancelButton: 'px-5 py-2.5 rounded-xl text-xs font-semibold'
                            }
                        }).then(function(result) {
                            if (result.isConfirmed) {
                                window.location.href = 'mailto:' + d.email + '?subject=Re: ' + encodeURIComponent(d.subject);
                            }
                        });

                        // Update Status UI
                        $('#status-badge-' + id).html('<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-500">Dibaca</span>');
                        row.removeClass('bg-emerald-50/20');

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

        // Hapus Pesan AJAX
        $('.btn-delete').on('click', function() {
            var id = $(this).data('id');
            var name = $(this).data('name');

            Swal.fire({
                title: 'Hapus Pesan?',
                text: 'Hapus pesan dari "' + name + '"?',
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
                        url: '/admin/messages/' + id,
                        type: 'DELETE',
                        success: function(res) {
                            Swal.fire({
                                title: 'Terhapus!',
                                text: res.message,
                                icon: 'success',
                                confirmButtonColor: '#059669',
                                customClass: { popup: 'rounded-2xl' }
                            });
                            $('#message-row-' + id).remove();

                            if (res.unreadCount !== undefined) {
                                $('#sidebarUnreadBadge').text(res.unreadCount);
                                if (res.unreadCount <= 0) {
                                    $('#sidebarUnreadBadge').remove();
                                }
                            }
                        }
                    });
                }
            });
        });
    });
</script>
@endpush
