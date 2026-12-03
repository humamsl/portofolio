@extends('admin.layouts.app')
@section('title', $title)

@section('content')
    <div class="page-head"><p class="text-slate-500">{{ $description }}</p></div>
    <form method="POST" action="{{ route('admin.content.update', $section) }}" class="card">
        @csrf
        @method('PUT')
        <div class="form-grid">
            @foreach ($fields as $field)
                @include('admin.partials.field', ['field' => $field])
            @endforeach
        </div>
        <div class="card-footer"><button type="submit" class="btn btn-primary"><i class="ri-save-line"></i>Simpan</button></div>
    </form>
@endsection
