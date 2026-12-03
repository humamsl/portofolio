@extends('admin.layouts.app')
@section('title', 'Pesan')

@section('content')
    <div class="card">
        <form method="GET" class="card-toolbar" role="search">
            <input type="search" name="q" value="{{ $search }}" class="input max-w-xs" placeholder="Cari nama, email, isi…" aria-label="Cari pesan">
            <select name="status" class="input max-w-48" aria-label="Status">
                <option value="">Semua status</option>
                @foreach (\App\Enums\MessageStatus::options() as $value => $label)
                    <option value="{{ $value }}" @selected($status?->value === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn btn-ghost"><i class="ri-filter-line"></i>Terapkan</button>
        </form>
        @if ($messages->isEmpty())
            <div class="empty"><i class="ri-mail-line"></i><p>Tidak ada pesan.</p></div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Pengirim</th><th>Pesan</th><th>Status</th><th>Diterima</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($messages as $message)
                            @php
                                $unread = $message->status === \App\Enums\MessageStatus::Unread;
                            @endphp
                            <tr>
                                <td><span @class(['block', 'font-semibold' => $unread])>{{ $message->name }}</span><span class="text-xs text-slate-500">{{ $message->email }}</span></td>
                                <td><a href="{{ route('admin.messages.show', $message) }}" class="line-clamp-2 hover:underline">{{ \Illuminate\Support\Str::limit($message->message, 120) }}</a></td>
                                <td><span @class(['badge', 'badge-violet' => $unread, 'badge-green' => $message->status === \App\Enums\MessageStatus::Replied])>{{ $message->status->label() }}</span></td>
                                <td class="whitespace-nowrap">{{ $message->created_at->translatedFormat('d M Y H:i') }}</td>
                                <td>
                                    <div class="row-actions">
                                        <form method="POST" action="{{ route('admin.messages.update', $message) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $unread ? 'read' : 'unread' }}">
                                            <button class="icon-btn" title="Tandai {{ $unread ? 'sudah' : 'belum' }} dibaca" aria-label="Tandai {{ $unread ? 'sudah' : 'belum' }} dibaca"><i class="{{ $unread ? 'ri-mail-check-line' : 'ri-mail-unread-line' }}"></i></button>
                                        </form>
                                        <a href="{{ route('admin.messages.show', $message) }}" class="icon-btn" title="Baca" aria-label="Baca pesan {{ $message->name }}"><i class="ri-eye-line"></i></a>
                                        <button type="button" class="icon-btn text-red-600" data-delete="{{ route('admin.messages.destroy', $message) }}" data-name="Pesan dari {{ $message->name }}" title="Hapus" aria-label="Hapus pesan {{ $message->name }}"><i class="ri-delete-bin-line"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $messages->links() }}
        @endif
    </div>
@endsection
