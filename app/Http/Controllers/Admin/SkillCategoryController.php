<?php

namespace App\Http\Controllers\Admin;

use App\Models\SkillCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SkillCategoryController extends ResourceController
{
    protected string $model = SkillCategory::class;

    protected string $route = 'skill-categories';

    protected string $title = 'Kategori Skill';

    protected string $singular = 'Kategori skill';

    protected string $description = 'Kelompok untuk skill.';

    protected array $searchable = ['name'];

    protected function columns(): array
    {
        return [
            ['label' => 'Nama', 'type' => 'text', 'key' => 'name'],
            ['label' => 'Slug', 'type' => 'text', 'key' => 'slug'],
            ['label' => 'Jumlah skill', 'type' => 'number', 'key' => 'skills_count'],
            ['label' => 'Urutan', 'type' => 'number', 'key' => 'sort_order'],
            ['label' => 'Aktif', 'type' => 'toggle', 'key' => 'is_active'],
        ];
    }

    protected function query(): Builder
    {
        return parent::query()->withCount('skills');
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

    protected function deletionBlocker(Model $item): ?string
    {
        return $item->skills()->exists() ? 'Kategori masih dipakai oleh skill. Pindahkan atau hapus skill tersebut lebih dulu.' : null;
    }
}
