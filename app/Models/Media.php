<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use App\Support\Settings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;

class Media extends Model
{
    use LogsActivity;

    protected $table = 'media';

    protected $fillable = [
        'disk', 'path', 'variants', 'original_name', 'mime_type', 'size', 'width', 'height', 'alt_text', 'uploaded_by',
    ];

    /** Kolom yang mereferensikan media: [model, kolom, label]. */
    private const REFERENCES = [
        [Profile::class, 'avatar_id', 'Foto profil'],
        [Profile::class, 'quote_image_id', 'Foto kutipan hero'],
        [Profile::class, 'cv_id', 'Berkas CV'],
        [Skill::class, 'icon_id', 'Ikon skill'],
        [Project::class, 'thumbnail_id', 'Thumbnail project'],
        [ProjectImage::class, 'media_id', 'Galeri project'],
        [Certification::class, 'file_id', 'Berkas sertifikat'],
        [Service::class, 'image_id', 'Ikon layanan'],
    ];

    protected function casts(): array
    {
        return ['variants' => 'array', 'size' => 'integer'];
    }

    public function activityLabel(): string
    {
        return 'media "'.$this->original_name.'"';
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    public function url(?int $variant = null): string
    {
        $path = $variant ? ($this->variants[$variant] ?? $this->path) : $this->path;

        return asset('storage/'.$path);
    }

    public function srcset(): ?string
    {
        if (! $this->variants) {
            return null;
        }

        return collect($this->variants)->map(fn ($path, $width) => asset('storage/'.$path)." {$width}w")->implode(', ');
    }

    public function humanSize(): string
    {
        return Number::fileSize($this->size, precision: 1);
    }

    /** @return Collection<int, string> daftar tempat media dipakai */
    public function usages(): Collection
    {
        $usages = collect(self::REFERENCES)
            ->filter(fn ($ref) => $ref[0]::query()->where($ref[1], $this->getKey())->exists())
            ->map(fn ($ref) => $ref[2]);

        foreach (Settings::MEDIA_KEYS as $key => $label) {
            if ((int) Settings::get($key) === $this->getKey()) {
                $usages->push($label);
            }
        }

        return $usages->values();
    }

    public function deleteFiles(): void
    {
        Storage::disk($this->disk)->delete([$this->path, ...array_values($this->variants ?? [])]);
    }

    /** @return array<string, mixed> representasi untuk media picker */
    public function toPicker(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->original_name,
            'alt' => $this->alt_text,
            'size' => $this->humanSize(),
            'is_image' => $this->isImage(),
            'thumb' => $this->isImage() ? $this->url(400) : null,
            'url' => $this->url(),
        ];
    }
}
