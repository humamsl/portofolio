<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use LogsActivity, Sortable;

    protected $table = 'educations';

    protected $fillable = ['institution', 'major', 'start_year', 'end_year', 'description', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function activityLabel(): string
    {
        return 'pendidikan "'.$this->institution.'"';
    }

    public function period(): string
    {
        return $this->start_year.' – '.($this->end_year ?? 'Present');
    }
}
