@extends('admin.layouts.app')
@section('title', 'Detail pesan')

@section('content')
    <a href="{{ route('admin.messages.index') }}" class="back-link"><i class="ri-arrow-left-line"></i>Kembali ke Pesan</a>

    <article class="card">
        <div class="card-head">
            <div class="min-w-0">
                <h2 class="break-words">{{ $message->name }}</h2>
                <a href="mailto:{{ $message->email }}" class="text-sm text-violet-700 hover:underline break-all">{{ $message->email }}</a>
            </div>
            <span class="badge">{{ $message->status->label() }}</span>
        </div>
        <div class="p-5 whitespace-pre-wrap break-words leading-relaxed">{{ $message->message }}</div>
        <dl class="meta-list px-5 pb-5">
            <div><dt>Diterima</dt><dd>{{ $message->created_at->translatedFormat('d M Y H:i') }}</dd></div>
            <div><dt>Alamat IP</dt><dd>{{ $message->ip_address ?? '—' }}</dd></div>
            <div><dt>Browser</dt><dd class="break-all">{{ $message->user_agent ?: '—' }}</dd></div>
        </dl>
        <div class="card-footer flex-wrap">
            <button type="button" class="btn btn-ghost mr-auto text-red-600" data-delete="{{ route('admin.messages.destroy', $message) }}" data-name="Pesan dari {{ $message->name }}"><i class="ri-delete-bin-line"></i>Hapus</button>
            <form method="POST" action="{{ route('admin.messages.update', $message) }}" class="flex gap-2">
                @csrf
                @method('PATCH')
                <select name="status" class="input" aria-label="Ubah status">
                    @foreach (\App\Enums\MessageStatus::options() as $value => $label)
                        <option value="{{ $value }}" @selected($message->status->value === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="btn btn-ghost">Ubah status</button>
            </form>
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: pesan Anda') }}" class="btn btn-primary"><i class="ri-reply-line"></i>Balas via email</a>
        </div>
    </article>
@endsection
