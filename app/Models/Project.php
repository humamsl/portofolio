<?php

namespace App\Models;

use App\Enums\ProjectStatus;
use App\Models\Concerns\HasSlug;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasSlug, LogsActivity;

    protected $fillable = [
        'project_category_id', 'thumbnail_id', 'title', 'slug', 'subtitle', 'description', 'technologies',
        'demo_url', 'repository_url', 'completed_at', 'accent_color', 'gradient_angle', 'is_featured', 'status', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'technologies' => 'array',
            'completed_at' => 'date',
            'is_featured' => 'boolean',
            'status' => ProjectStatus::class,
        ];
    }

    protected static function slugSource(): string
    {
        return 'title';
    }

    public function activityLabel(): string
    {
        return 'project "'.$this->title.'"';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
    }

    public function thumbnail(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'thumbnail_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', ProjectStatus::Published);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    public function gradient(): string
    {
        return "linear-gradient({$this->gradient_angle}deg, {$this->accent_color}, #000)";
    }

    /** Halaman detail ditautkan dari modal hanya bila memuat informasi tambahan. */
    public function hasDetails(): bool
    {
        return filled($this->technologies) || $this->images->isNotEmpty();
    }

    /** @return array<string, mixed> props untuk komponen ChromaGrid/ProjectModal */
    public function toCard(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'fullDescription' => $this->description,
            'image' => $this->thumbnail?->url(),
            'srcSet' => $this->thumbnail?->srcset(),
            'alt' => $this->thumbnail?->alt_text ?: $this->title,
            'borderColor' => $this->accent_color,
            'gradient' => $this->gradient(),
            'url' => $this->repository_url,
            'demoUrl' => $this->demo_url,
            'detailUrl' => route('projects.show', $this),
            'hasDetails' => $this->hasDetails(),
            'category' => $this->category?->is_active ? $this->category->slug : null,
        ];
    }
}
