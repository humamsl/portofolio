<?php

namespace App\Http\Controllers\Admin;

use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\Database\Eloquent\Model;

class SkillController extends ResourceController
{
    protected string $model = Skill::class;

    protected string $route = 'skills';

    protected string $title = 'Skills';

    protected string $singular = 'Skill';

    protected string $description = 'Tools dan teknologi yang dikuasai.';

    protected array $with = ['category', 'icon'];

    protected array $searchable = ['name'];

    protected function columns(): array
    {
        return [
            ['label' => 'Ikon', 'type' => 'image', 'value' => fn ($i) => $i->icon],
            ['label' => 'Nama', 'type' => 'text', 'key' => 'name'],
            ['label' => 'Kategori', 'type' => 'badge', 'value' => fn ($i) => $i->category->name],
            ['label' => 'Level', 'type' => 'text', 'value' => fn ($i) => $i->level === null ? '—' : $i->level.'%'],
            ['label' => 'Urutan', 'type' => 'number', 'key' => 'sort_order'],
            ['label' => 'Aktif', 'type' => 'toggle', 'key' => 'is_active'],
        ];
    }

    protected function fields(Model $item): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama skill', 'type' => 'text', 'rules' => ['required', 'string', 'max:120'], 'half' => true],
            ['name' => 'skill_category_id', 'label' => 'Kategori', 'type' => 'select', 'rules' => ['required', 'integer', 'exists:skill_categories,id'], 'options' => SkillCategory::ordered()->pluck('name', 'id')->all(), 'half' => true],
            ['name' => 'icon_id', 'label' => 'Ikon', 'type' => 'image', 'rules' => ['nullable', 'integer', 'exists:media,id'], 'media' => 'icon'],
            ['name' => 'level', 'label' => 'Level kemampuan (%)', 'type' => 'number', 'rules' => ['nullable', 'integer', 'between:0,100'], 'help' => 'Opsional. Bar level tampil bila diaktifkan di Pengaturan → Tampilan.', 'half' => true],
            $this->sortField(),
            $this->activeField(),
        ];
    }
}
