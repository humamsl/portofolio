<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

/** Satu-satunya jalur penyimpanan berkas: nama acak + ekstensi dari MIME terdeteksi. */
class MediaService
{
    private const DISK = 'public';

    public function store(UploadedFile|File $file, ?string $alt = null, ?string $originalName = null): Media
    {
        $attributes = $this->persist($file);

        return Media::create($attributes + [
            'original_name' => $this->cleanName($originalName ?? ($file instanceof UploadedFile ? $file->getClientOriginalName() : $file->getFilename())),
            'alt_text' => $alt,
            'uploaded_by' => Auth::id(),
        ]);
    }

    /** Mengganti isi berkas tanpa mengubah id, sehingga semua konten ikut terbarui. */
    public function replace(Media $media, UploadedFile $file): Media
    {
        $old = clone $media;

        $media->update($this->persist($file) + [
            'original_name' => $this->cleanName($file->getClientOriginalName()),
        ]);
        $old->deleteFiles();

        return $media;
    }

    public function delete(Media $media): void
    {
        $media->delete();
        $media->deleteFiles();
    }

    /** @return array<string, mixed> */
    private function persist(UploadedFile|File $file): array
    {
        $mime = (string) $file->getMimeType();
        $extension = config('portfolio.media.extensions')[$mime] ?? null;

        if ($extension === null) {
            throw ValidationException::withMessages(['file' => 'Format berkas tidak diizinkan.']);
        }

        $base = 'media/'.now()->format('Y/m').'/'.Str::lower(Str::random(32));
        $path = "{$base}.{$extension}";
        Storage::disk(self::DISK)->put($path, file_get_contents($file->getRealPath()));

        [$width, $height] = str_starts_with($mime, 'image/') ? (@getimagesize($file->getRealPath()) ?: [null, null]) : [null, null];

        return [
            'disk' => self::DISK,
            'path' => $path,
            'mime_type' => $mime,
            'size' => $file->getSize(),
            'width' => $width,
            'height' => $height,
            'variants' => $this->makeVariants($file->getRealPath(), $mime, $base, (int) $width) ?: null,
        ];
    }

    /** @return array<int, string> lebar => path */
    private function makeVariants(string $source, string $mime, string $base, int $width): array
    {
        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true) || ! function_exists('imagewebp')) {
            return [];
        }

        $variants = [];

        try {
            $image = imagecreatefromstring((string) file_get_contents($source));

            if ($image === false) {
                return [];
            }

            // Terapkan orientasi EXIF agar foto ponsel tidak miring.
            if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
                $angle = [3 => 180, 6 => -90, 8 => 90][@exif_read_data($source)['Orientation'] ?? 0] ?? 0;
                $image = $angle ? imagerotate($image, $angle, 0) : $image;
                $width = imagesx($image);
            }

            imagepalettetotruecolor($image);

            foreach (config('portfolio.media.variant_widths') as $target) {
                if ($width <= $target) {
                    continue;
                }

                $scaled = imagescale($image, $target, -1, IMG_BICUBIC);
                imagealphablending($scaled, false);
                imagesavealpha($scaled, true);

                ob_start();
                $ok = imagewebp($scaled, null, config('portfolio.media.variant_quality'));
                $binary = (string) ob_get_clean();

                if ($ok && $binary !== '') {
                    $path = "{$base}-{$target}.webp";
                    Storage::disk(self::DISK)->put($path, $binary);
                    $variants[$target] = $path;
                }
            }
        } catch (Throwable $e) {
            report($e); // Varian bersifat opsional; berkas asli tetap dipakai.
        }

        return $variants;
    }

    private function cleanName(string $name): string
    {
        return Str::limit(trim(preg_replace('/[^\pL\pN\-_. ()]+/u', '', basename($name))) ?: 'berkas', 180, '');
    }
}
