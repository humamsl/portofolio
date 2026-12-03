<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfileStat extends Model
{
    use LogsActivity, Sortable;

    protected $fillable = ['profile_id', 'value', 'suffix', 'label', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function activityLabel(): string
    {
        return 'statistik "'.$this->label.'"';
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}
