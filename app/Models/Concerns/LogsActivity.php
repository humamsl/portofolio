<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

/** Mencatat create/update/delete yang dilakukan admin untuk "Aktivitas terbaru". */
trait LogsActivity
{
    protected static function bootLogsActivity(): void
    {
        static::created(fn (Model $m) => ActivityLog::record('created', $m));
        static::updated(fn (Model $m) => ActivityLog::record('updated', $m));
        static::deleted(fn (Model $m) => ActivityLog::record('deleted', $m));
    }

    abstract public function activityLabel(): string;
}
