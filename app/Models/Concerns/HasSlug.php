<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** Membuat slug unik secara otomatis ketika slug dikosongkan. */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::saving(function (Model $model) {
            if (blank($model->slug)) {
                $model->slug = static::uniqueSlug((string) $model->{static::slugSource()}, $model->getKey());
            }
        });
    }

    protected static function slugSource(): string
    {
        return 'name';
    }

    protected static function uniqueSlug(string $value, int|string|null $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($value) ?: 'item', 200, '');
        $slug = $base;

        for ($i = 2; static::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
