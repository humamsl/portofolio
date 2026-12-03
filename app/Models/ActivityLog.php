<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ActivityLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'action', 'subject_type', 'subject_id', 'description'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Hanya mencatat perubahan oleh pengguna yang login (bukan seeder/console). */
    public static function record(string $action, Model $subject): void
    {
        if (! Auth::check()) {
            return;
        }

        $verb = ['created' => 'Menambahkan', 'updated' => 'Memperbarui', 'deleted' => 'Menghapus'][$action];

        static::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'subject_type' => class_basename($subject),
            'subject_id' => $subject->getKey(),
            'description' => Str::limit($verb.' '.$subject->activityLabel(), 240),
        ]);
    }
}
