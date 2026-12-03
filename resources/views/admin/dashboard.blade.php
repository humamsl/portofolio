@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
    <div class="stat-grid">
        @foreach ($stats as $stat)
            <a href="{{ $stat['url'] }}" class="stat-card">
                <span class="stat-icon"><i class="{{ $stat['icon'] }}"></i></span>
                <span>
                    <span class="stat-label">{{ $stat['label'] }}</span>
                    <span class="stat-value">{{ $stat['value'] }}</span>
                    <span class="stat-note">{{ $stat['note'] }}</span>
                </span>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="card">
            <div class="card-head"><h2>Aktivitas terbaru</h2></div>
            @forelse ($activities as $activity)
                <div class="list-row">
                    <span class="list-icon"><i class="{{ ['created' => 'ri-add-line', 'updated' => 'ri-pencil-line', 'deleted' => 'ri-delete-bin-line'][$activity->action] ?? 'ri-history-line' }}"></i></span>
                    <div class="min-w-0">
                        <p class="text-sm break-words">{{ $activity->description }}</p>
                        <p class="text-xs text-slate-500">{{ $activity->user?->name ?? 'Sistem' }} · {{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            @empty
                <div class="empty"><i class="ri-history-line"></i><p>Belum ada aktivitas.</p></div>
            @endforelse
        </section>

        <section class="card">
            <div class="card-head"><h2>Pesan terbaru</h2><a href="{{ route('admin.messages.index') }}" class="text-sm text-violet-700 hover:underline">Lihat semua</a></div>
            @forelse ($messages as $message)
                <a href="{{ route('admin.messages.show', $message) }}" class="list-row hover:bg-slate-50">
                    <span class="list-icon"><i class="{{ $message->read_at ? 'ri-mail-open-line' : 'ri-mail-unread-line' }}"></i></span>
                    <div class="min-w-0">
                        <p @class(['text-sm truncate', 'font-semibold' => ! $message->read_at])>{{ $message->name }} — {{ $message->message }}</p>
                        <p class="text-xs text-slate-500">{{ $message->created_at->diffForHumans() }}</p>
                    </div>
                </a>
            @empty
                <div class="empty"><i class="ri-mail-line"></i><p>Belum ada pesan.</p></div>
            @endforelse
        </section>
    </div>
@endsection
