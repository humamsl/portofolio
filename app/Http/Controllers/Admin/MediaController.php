<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Rules\SafeMediaFile;
use App\Services\MediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function __construct(private readonly MediaService $service) {}

    public function index(Request $request): View|JsonResponse
    {
        $search = trim($request->string('q')->limit(100, '')->toString());
        $type = $request->string('type')->toString();

        $items = Media::query()
            ->when($search !== '', function ($q) use ($search) {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $q->where(fn ($q) => $q->where('original_name', 'like', $like)->orWhere('alt_text', 'like', $like));
            })
            ->when($type === 'image', fn ($q) => $q->where('mime_type', 'like', 'image/%'))
            ->when($type === 'document', fn ($q) => $q->where('mime_type', 'application/pdf'))
            ->latest()->latest('id')
            ->paginate(24)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'items' => $items->getCollection()->map->toPicker()->values(),
                'next' => $items->hasMorePages() ? $items->currentPage() + 1 : null,
            ]);
        }

        return view('admin.media.index', compact('items', 'search', 'type'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:'.config('portfolio.media.max_files_per_upload')],
            'files.*' => ['required', 'file', new SafeMediaFile],
            'alts' => ['nullable', 'array'],
            'alts.*' => ['nullable', 'string', 'max:255'],
        ]);

        $media = [];

        foreach ($data['files'] as $i => $file) {
            $media[] = $this->service->store($file, $data['alts'][$i] ?? null);
        }

        if ($request->expectsJson()) {
            return response()->json(['items' => collect($media)->map->toPicker()], 201);
        }

        return redirect()->route('admin.media.index')->with('success', count($media).' berkas berhasil diunggah.');
    }

    public function edit(Media $media): View
    {
        return view('admin.media.edit', ['media' => $media, 'usages' => $media->usages()]);
    }

    public function update(Request $request, Media $media): RedirectResponse
    {
        $data = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:255'],
            'file' => ['nullable', 'file', new SafeMediaFile],
        ]);

        if ($file = $request->file('file')) {
            // Gambar tidak boleh diganti PDF (dan sebaliknya) karena konten lain bergantung padanya.
            if (str_starts_with((string) $file->getMimeType(), 'image/') !== $media->isImage()) {
                return back()->withErrors(['file' => 'Berkas pengganti harus berjenis sama (gambar dengan gambar, PDF dengan PDF).']);
            }

            $this->service->replace($media, $file);
        }

        $media->update(['alt_text' => $data['alt_text'] ?? null]);

        return redirect()->route('admin.media.edit', $media)->with('success', 'Media berhasil diperbarui.');
    }

    public function destroy(Media $media): RedirectResponse
    {
        $usages = $media->usages();

        if ($usages->isNotEmpty()) {
            return back()->with('error', 'Media masih dipakai pada: '.$usages->implode(', ').'. Ganti atau lepaskan dulu sebelum menghapus.');
        }

        $this->service->delete($media);

        return redirect()->route('admin.media.index')->with('success', 'Media berhasil dihapus.');
    }
}
