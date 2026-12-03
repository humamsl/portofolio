@extends('admin.layouts.app')
@section('title', 'Pengaturan')

@section('content')
    <nav class="tabs" aria-label="Kelompok pengaturan">
        @foreach ($groups as $key => $item)
            <a href="{{ route('admin.settings.edit', $key) }}" @class(['tab', 'is-active' => $key === $group]) @if ($key === $group) aria-current="page" @endif>{{ $item['title'] }}</a>
        @endforeach
    </nav>

    <form method="POST" action="{{ route('admin.settings.update', $group) }}" class="card">
        @csrf
        @method('PUT')
        <div class="form-grid">
            @foreach ($fields as $field)
                @include('admin.partials.field', ['field' => $field])
            @endforeach
        </div>
        <div class="card-footer"><button type="submit" class="btn btn-primary"><i class="ri-save-line"></i>Simpan pengaturan</button></div>
    </form>
@endsection
