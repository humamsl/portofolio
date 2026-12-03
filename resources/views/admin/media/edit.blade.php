@extends('admin.layouts.app')
@section('title', 'Detail media')

@section('content')
    <a href="{{ route('admin.media.index') }}" class="back-link"><i class="ri-arrow-left-line"></i>Kembali ke Media</a>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="card p-5">
            <div class="media-preview">
                @if ($media->isImage())
                    <img src="{{ $media->url() }}" alt="{{ $media->alt_text }}">
                @else
                    <a href="{{ $media->url() }}" target="_blank" rel="noopener" class="btn btn-ghost"><i class="ri-file-pdf-2-line"></i>Buka dokumen</a>
                @endif
            </div>
            <dl class="meta-list">
                <div><dt>Nama</dt><dd class="break-all">{{ $media->original_name }}</dd></div>
                <div><dt>Format</dt><dd>{{ $media->mime_type }}</dd></div>
                <div><dt>Ukuran</dt><dd>{{ $media->humanSize() }} {{ $media->width ? "· {$media->width}×{$media->height} px" : '' }}</dd></div>
                <div><dt>Diunggah</dt><dd>{{ $media->created_at->translatedFormat('d M Y H:i') }}</dd></div>
                <div><dt>Dipakai pada</dt><dd>{{ $usages->implode(', ') ?: 'Belum dipakai' }}</dd></div>
                <div><dt>URL</dt><dd><a class="text-violet-700 hover:underline break-all" href="{{ $media->url() }}" target="_blank" rel="noopener">{{ $media->url() }}</a></dd></div>
            </dl>
        </section>

        <form method="POST" action="{{ route('admin.media.update', $media) }}" enctype="multipart/form-data" class="card self-start">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="field">
                    <label class="label" for="alt_text">Alt text</label>
                    <input type="text" id="alt_text" name="alt_text" value="{{ old('alt_text', $media->alt_text) }}" class="input" maxlength="255">
                    <p class="help">Deskripsi gambar untuk aksesibilitas dan SEO.</p>
                    @error('alt_text')<p class="error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label class="label" for="file">Ganti berkas</label>
                    <input type="file" id="file" name="file" class="input" accept="{{ $media->isImage() ? '.jpg,.jpeg,.png,.webp,.gif,.ico' : '.pdf' }}" data-replace-input>
                    <p class="help">Semua konten yang memakai media ini ikut diperbarui.</p>
                    @error('file')<p class="error">{{ $message }}</p>@enderror
                    <img class="mt-3 max-h-48 rounded-lg" alt="Pratinjau berkas pengganti" data-replace-preview hidden>
                </div>
            </div>
            <div class="card-footer">
                <button type="button" class="btn btn-ghost mr-auto text-red-600" data-delete="{{ route('admin.media.destroy', $media) }}" data-name="{{ $media->original_name }}"><i class="ri-delete-bin-line"></i>Hapus</button>
                <button type="submit" class="btn btn-primary"><i class="ri-save-line"></i>Simpan</button>
            </div>
        </form>
    </div>
@endsection
