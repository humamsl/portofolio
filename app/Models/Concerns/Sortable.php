<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/** Scope bersama untuk konten yang memiliki urutan dan status aktif. */
trait Sortable
{
    public function scopeActive(Builder $query): void
    {
        $query->where($this->qualifyColumn('is_active'), true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy($this->qualifyColumn('sort_order'))->orderBy($this->qualifyColumn('id'));
    }
}
