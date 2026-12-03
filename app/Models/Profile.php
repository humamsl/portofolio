<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profile extends Model
{
    use LogsActivity;

    protected $guarded = ['id'];

    public function activityLabel(): string
    {
        return 'profil';
    }

    public function avatar(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'avatar_id');
    }

    public function quoteImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'quote_image_id');
    }

    public function cv(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cv_id');
    }

    public function stats(): HasMany
    {
        return $this->hasMany(ProfileStat::class);
    }

    /** Website hanya memiliki satu profil. */
    public static function current(): ?self
    {
        return static::query()->with(['avatar', 'quoteImage', 'cv'])->orderBy('id')->first();
    }

    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp);

        if ($digits === '') {
            return null;
        }

        return 'https://wa.me/'.(str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits);
    }
}
