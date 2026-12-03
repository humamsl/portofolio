<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certification extends Model
{
    use LogsActivity, Sortable;

    protected $fillable = ['file_id', 'name', 'issuer', 'issued_at', 'credential_number', 'credential_url', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['issued_at' => 'date', 'is_active' => 'boolean'];
    }

    public function activityLabel(): string
    {
        return 'sertifikat "'.$this->name.'"';
    }

    public function file(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'file_id');
    }
}
