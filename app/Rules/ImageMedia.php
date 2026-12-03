<?php

namespace App\Rules;

use App\Models\Media;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Media yang dipilih harus ada dan berupa gambar. */
class ImageMedia implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $media = is_numeric($value) ? Media::find((int) $value) : null;

        if (! $media?->isImage()) {
            $fail('Berkas yang dipilih harus berupa gambar.');
        }
    }
}
