<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use Throwable;

/** Memeriksa isi berkas (bukan nama): MIME, ukuran, dan dimensi gambar. */
class SafeMediaFile implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile || ! $value->isValid()) {
            $fail('Berkas gagal diunggah.');

            return;
        }

        $config = config('portfolio.media');
        $name = $value->getClientOriginalName();

        try {
            $mime = (string) $value->getMimeType();
        } catch (Throwable) {
            // Mis. berkas dikunci antivirus: isinya tidak bisa diperiksa, jadi ditolak.
            $fail("\"{$name}\" tidak dapat dibaca atau diblokir antivirus server.");

            return;
        }

        if (! isset($config['extensions'][$mime])) {
            $fail("Format \"{$name}\" tidak diizinkan. Gunakan JPG, PNG, WebP, GIF, ICO, atau PDF.");

            return;
        }

        $isImage = str_starts_with($mime, 'image/');
        $maxKb = $isImage ? $config['image_max_kb'] : $config['document_max_kb'];

        if ($value->getSize() > $maxKb * 1024) {
            $fail("Ukuran \"{$name}\" melebihi ".round($maxKb / 1024, 1).' MB.');

            return;
        }

        if ($isImage) {
            $size = @getimagesize($value->getRealPath());

            if ($size === false || $size[0] < 1 || $size[1] < 1) {
                $fail("\"{$name}\" bukan gambar yang valid.");
            } elseif ($size[0] > $config['max_dimension'] || $size[1] > $config['max_dimension']) {
                $fail("Dimensi \"{$name}\" melebihi {$config['max_dimension']} piksel.");
            }
        }
    }
}
