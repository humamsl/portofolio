<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use LogsActivity, Sortable;

    protected $fillable = ['company', 'position', 'description', 'start_date', 'end_date', 'is_current', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date', 'is_current' => 'boolean', 'is_active' => 'boolean'];
    }

    public function activityLabel(): string
    {
        return 'pengalaman "'.$this->position.' - '.$this->company.'"';
    }

    public function period(): string
    {
        $end = $this->is_current ? 'Present' : $this->end_date?->format('M Y');

        return implode(' – ', array_filter([$this->start_date->format('M Y'), $end]));
    }
}
