<?php

namespace App\Http\Controllers\Admin;

use App\Models\ProjectCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ProjectCategoryController extends ResourceController
{
    protected string $model = ProjectCategory::class;

    protected string $route = 'project-categories';

    protected string $title = 'Kategori Project';

    protected string $singular = 'Kategori project';

    protected string $description = 'Kelompok untuk project.';

    protected array $searchable = ['name'];

    protected function columns(): array
    {
        return [
            ['label' => 'Nama', 'type' => 'text', 'key' => 'name'],
            ['label' => 'Slug', 'type' => 'text', 'key' => 'slug'],
            ['label' => 'Jumlah project', 'type' => 'number', 'key' => 'projects_count'],
            ['label' => 'Urutan', 'type' => 'number', 'key' => 'sort_order'],
            ['label' => 'Aktif', 'type' => 'toggle', 'key' => 'is_active'],
        ];
    }

    protected function query(): Builder
    {
        return parent::query()->withCount('projects');
    }

    protected function fields(Model $item): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'rules' => ['required', 'string', 'max:120'], 'half' => true],
            $this->slugField($item),
            $this->sortField(),
            $this->activeField(),
        ];
    }
}
