<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    use LogsActivity, Sortable;

    protected $fillable = ['platform', 'url', 'icon', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function activityLabel(): string
    {
        return 'social media "'.$this->platform.'"';
    }
}
