@extends('admin.layouts.app')
@section('title', $title)

@section('content')
    <div class="page-head">
        <p class="text-slate-500">{{ $description }}</p>
        <a href="{{ route($route.'.create') }}" class="btn btn-primary"><i class="ri-add-line"></i>Tambah {{ mb_strtolower($singular) }}</a>
    </div>

    <div class="card">
        <form method="GET" class="card-toolbar" role="search">
            <input type="search" name="q" value="{{ $search }}" class="input max-w-xs" placeholder="Cari…" aria-label="Cari">
            <button class="btn btn-ghost"><i class="ri-search-line"></i>Cari</button>
            @if ($search !== '')<a href="{{ route($route.'.index') }}" class="btn btn-ghost">Reset</a>@endif
        </form>

        @if ($items->isEmpty())
            <div class="empty"><i class="ri-inbox-line"></i><p>{{ $search !== '' ? 'Tidak ada data yang cocok.' : 'Belum ada data.' }}</p></div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            @foreach ($columns as $column)<th>{{ $column['label'] }}</th>@endforeach
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            @php
                                $label = $item->title ?? $item->name ?? $item->label ?? $item->position ?? $item->institution ?? $item->platform;
                            @endphp
                            <tr>
                                @foreach ($columns as $column)
                                    @php
                                        $value = isset($column['value']) ? $column['value']($item) : $item->{$column['key']};
                                    @endphp
                                    <td>
                                        @switch($column['type'])
                                            @case('image')
                                                @if ($value?->isImage())
                                                    <img src="{{ $value->url(400) }}" alt="" class="thumb" loading="lazy">
                                                @else
                                                    <span class="thumb thumb-empty"><i class="{{ $value ? 'ri-file-pdf-2-line' : 'ri-image-line' }}"></i></span>
                                                @endif
                                                @break
                                            @case('icon')
                                                @if ($value instanceof \App\Models\Media)
                                                    <img src="{{ $value->url(400) }}" alt="" class="thumb" loading="lazy">
                                                @else
                                                    <span class="thumb thumb-empty"><i class="{{ $value }}"></i></span>
                                                @endif
                                                @break
                                            @case('badge')
                                                <span class="badge">{{ $value }}</span>
                                                @break
                                            @case('status')
                                                <span @class(['badge', 'badge-green' => $value[1]])>{{ $value[0] }}</span>
                                                @break
                                            @case('toggle')
                                                <input type="checkbox" class="switch" @checked($value) data-toggle="{{ route($route.'.toggle', $item->id) }}" data-field="{{ $column['key'] }}" aria-label="{{ $column['label'] }}: {{ $label }}">
                                                @break
                                            @default
                                                <span class="line-clamp-2 break-words">{{ $value }}</span>
                                        @endswitch
                                    </td>
                                @endforeach
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route($route.'.edit', $item->id) }}" class="icon-btn" aria-label="Edit {{ $label }}" title="Edit"><i class="ri-pencil-line"></i></a>
                                        <button type="button" class="icon-btn text-red-600" data-delete="{{ route($route.'.destroy', $item->id) }}" data-name="{{ $label }}" aria-label="Hapus {{ $label }}" title="Hapus"><i class="ri-delete-bin-line"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $items->links() }}
        @endif
    </div>
@endsection
