@extends('admin.layouts.app')
@section('title', 'Media')

@section('content')
    <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="card mb-6" data-upload-form>
        @csrf
        <div class="p-5">
            <label class="dropzone" data-dropzone>
                <i class="ri-upload-cloud-2-line"></i>
                <span><strong>Pilih berkas</strong> atau seret ke sini</span>
                <span class="help">JPG, PNG, WebP, GIF, ICO (maks. {{ round(config('portfolio.media.image_max_kb') / 1024, 1) }} MB) atau PDF (maks. {{ round(config('portfolio.media.document_max_kb') / 1024, 1) }} MB). Bisa beberapa sekaligus.</span>
                <input type="file" name="files[]" multiple class="sr-only" accept=".jpg,.jpeg,.png,.webp,.gif,.ico,.pdf" data-upload-input>
            </label>
            @error('files')<p class="error">{{ $message }}</p>@enderror
            @foreach ($errors->get('files.*') as $messages)
                @foreach ($messages as $message)<p class="error">{{ $message }}</p>@endforeach
            @endforeach
            <div class="upload-preview" data-upload-preview hidden></div>
        </div>
        <div class="card-footer" data-upload-actions hidden>
            <button type="button" class="btn btn-ghost" data-upload-reset>Batal</button>
            <button type="submit" class="btn btn-primary"><i class="ri-upload-2-line"></i>Unggah</button>
        </div>
    </form>

    <div class="card">
        <form method="GET" class="card-toolbar" role="search">
            <input type="search" name="q" value="{{ $search }}" class="input max-w-xs" placeholder="Cari nama atau alt text…" aria-label="Cari media">
            <select name="type" class="input max-w-40" aria-label="Jenis berkas">
                <option value="">Semua jenis</option>
                <option value="image" @selected($type === 'image')>Gambar</option>
                <option value="document" @selected($type === 'document')>Dokumen PDF</option>
            </select>
            <button class="btn btn-ghost"><i class="ri-filter-line"></i>Terapkan</button>
        </form>
        @if ($items->isEmpty())
            <div class="empty"><i class="ri-image-line"></i><p>Tidak ada media.</p></div>
        @else
            <div class="media-grid p-5">
                @foreach ($items as $item)
                    <a href="{{ route('admin.media.edit', $item) }}" class="media-card">
                        <span class="media-thumb">
                            @if ($item->isImage())
                                <img src="{{ $item->url(400) }}" alt="{{ $item->alt_text }}" loading="lazy">
                            @else
                                <i class="ri-file-pdf-2-line"></i>
                            @endif
                        </span>
                        <span class="media-caption">{{ $item->original_name }}</span>
                        <span class="text-xs text-slate-500">{{ $item->humanSize() }}</span>
                    </a>
                @endforeach
            </div>
            {{ $items->links() }}
        @endif
    </div>
@endsection
