<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Rules\ImageMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ProjectController extends ResourceController
{
    protected string $model = Project::class;

    protected string $route = 'projects';

    protected string $title = 'Projects';

    protected string $singular = 'Project';

    protected string $description = 'Karya yang ditampilkan di website.';

    protected array $with = ['category', 'thumbnail', 'images.media'];

    protected array $searchable = ['title', 'subtitle'];

    protected array $toggleable = ['is_featured'];

    protected function columns(): array
    {
        return [
            ['label' => 'Thumbnail', 'type' => 'image', 'value' => fn ($i) => $i->thumbnail],
            ['label' => 'Nama', 'type' => 'text', 'key' => 'title'],
            ['label' => 'Kategori', 'type' => 'badge', 'value' => fn ($i) => $i->category?->name ?? '—'],
            ['label' => 'Status', 'type' => 'status', 'value' => fn ($i) => [$i->status->label(), $i->status === ProjectStatus::Published]],
            ['label' => 'Urutan', 'type' => 'number', 'key' => 'sort_order'],
            ['label' => 'Featured', 'type' => 'toggle', 'key' => 'is_featured'],
        ];
    }

    protected function fields(Model $item): array
    {
        return [
            ['name' => 'title', 'label' => 'Nama project', 'type' => 'text', 'rules' => ['required', 'string', 'max:180'], 'half' => true],
            $this->slugField($item),
            ['name' => 'subtitle', 'label' => 'Ringkasan kartu', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
            ['name' => 'description', 'label' => 'Deskripsi lengkap', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:10000'], 'rows' => 7],
            ['name' => 'project_category_id', 'label' => 'Kategori', 'type' => 'select', 'rules' => ['nullable', 'integer', 'exists:project_categories,id'], 'options' => ['' => '— Tanpa kategori —'] + ProjectCategory::ordered()->pluck('name', 'id')->all(), 'half' => true],
            ['name' => 'status', 'label' => 'Status publikasi', 'type' => 'select', 'rules' => ['required', Rule::enum(ProjectStatus::class)], 'options' => ProjectStatus::options(), 'default' => 'draft', 'half' => true],
            ['name' => 'thumbnail_id', 'label' => 'Thumbnail', 'type' => 'image', 'rules' => ['nullable', 'integer', 'exists:media,id'], 'media' => 'thumbnail'],
            ['name' => 'gallery', 'label' => 'Galeri gambar', 'type' => 'gallery', 'rules' => ['nullable', 'array', 'max:30'], 'nested' => ['*.media_id' => ['required', 'integer', 'distinct', new ImageMedia], '*.caption' => ['nullable', 'string', 'max:255']], 'help' => 'Tampil di halaman detail project.'],
            ['name' => 'technologies', 'label' => 'Teknologi', 'type' => 'tags', 'rules' => ['nullable', 'string', 'max:1000'], 'help' => 'Pisahkan dengan koma, contoh: Laravel, MySQL, React'],
            ['name' => 'demo_url', 'label' => 'Link demo', 'type' => 'url', 'rules' => ['nullable', 'url:http,https', 'max:255'], 'half' => true],
            ['name' => 'repository_url', 'label' => 'Link repository GitHub', 'type' => 'url', 'rules' => ['nullable', 'url:http,https', 'max:255'], 'half' => true],
            ['name' => 'completed_at', 'label' => 'Tanggal pengerjaan', 'type' => 'date', 'rules' => ['nullable', 'date'], 'half' => true],
            $this->sortField(),
            ['name' => 'accent_color', 'label' => 'Warna aksen kartu', 'type' => 'color', 'rules' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'], 'default' => '#3B82F6', 'half' => true],
            ['name' => 'gradient_angle', 'label' => 'Sudut gradien (derajat)', 'type' => 'number', 'rules' => ['required', 'integer', 'between:0,360'], 'default' => 145, 'half' => true],
            ['name' => 'is_featured', 'label' => 'Featured project', 'type' => 'bool', 'rules' => ['boolean'], 'default' => false],
        ];
    }

    protected function prepare(array $data): array
    {
        $data['technologies'] = collect(explode(',', (string) ($data['technologies'] ?? '')))
            ->map(fn (string $t) => trim($t))->filter()->unique()->values()->all() ?: null;

        return $data;
    }

    protected function afterSave(Model $item, array $data): void
    {
        $rows = collect($data['gallery'] ?? [])->values();
        $item->images()->whereNotIn('media_id', $rows->pluck('media_id'))->delete();

        foreach ($rows as $i => $row) {
            $item->images()->updateOrCreate(
                ['media_id' => $row['media_id']],
                ['caption' => $row['caption'] ?? null, 'sort_order' => $i + 1],
            );
        }
    }
}
