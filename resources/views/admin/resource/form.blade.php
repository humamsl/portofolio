@extends('admin.layouts.app')
@section('title', ($item->exists ? 'Edit ' : 'Tambah ').mb_strtolower($singular))

@section('content')
    <a href="{{ route($route.'.index') }}" class="back-link"><i class="ri-arrow-left-line"></i>Kembali ke {{ $title }}</a>

    <form method="POST" action="{{ $item->exists ? route($route.'.update', $item->getKey()) : route($route.'.store') }}" class="card">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="form-grid">
            @foreach ($fields as $field)
                @php
                    $raw = $item->exists ? $item->{$field['name']} : value($field['default'] ?? null);
                    if ($raw instanceof \BackedEnum) $raw = $raw->value;
                    if ($raw instanceof \DateTimeInterface) $raw = $raw->format('Y-m-d');
                    if ($field['type'] === 'tags') $raw = implode(', ', (array) $raw);
                    if ($field['type'] === 'gallery') {
                        $old = old($field['name']);
                        $raw = is_array($old)
                            ? collect($old)->map(fn ($r) => ['media' => \App\Models\Media::find((int) ($r['media_id'] ?? 0)), 'caption' => $r['caption'] ?? ''])->values()
                            : ($item->exists ? $item->images->map(fn ($i) => ['media' => $i->media, 'caption' => $i->caption]) : []);
                    }
                    $field['value'] = $raw;
                    $field['required'] = in_array('required', $field['rules'], true);
                    if (isset($field['media']) && $item->exists) $field['mediaItem'] = $item->{$field['media']};
                @endphp
                @include('admin.partials.field', ['field' => $field])
            @endforeach
        </div>

        <div class="card-footer">
            <a href="{{ route($route.'.index') }}" class="btn btn-ghost">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="ri-save-line"></i>Simpan</button>
        </div>
    </form>
@endsection
