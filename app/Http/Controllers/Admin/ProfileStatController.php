<?php

namespace App\Http\Controllers\Admin;

use App\Models\Profile;
use App\Models\ProfileStat;
use Illuminate\Database\Eloquent\Model;

class ProfileStatController extends ResourceController
{
    protected string $model = ProfileStat::class;

    protected string $route = 'stats';

    protected string $title = 'Statistik About';

    protected string $singular = 'Statistik';

    protected string $description = 'Angka ringkas di section About, misalnya jumlah project.';

    protected array $searchable = ['label', 'value'];

    protected function columns(): array
    {
        return [
            ['label' => 'Nilai', 'type' => 'text', 'value' => fn ($i) => $i->value.$i->suffix],
            ['label' => 'Label', 'type' => 'text', 'key' => 'label'],
            ['label' => 'Urutan', 'type' => 'number', 'key' => 'sort_order'],
            ['label' => 'Aktif', 'type' => 'toggle', 'key' => 'is_active'],
        ];
    }

    protected function fields(Model $item): array
    {
        return [
            ['name' => 'value', 'label' => 'Nilai', 'type' => 'text', 'rules' => ['required', 'string', 'max:20'], 'half' => true],
            ['name' => 'suffix', 'label' => 'Akhiran berwarna', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:20'], 'half' => true, 'help' => 'Contoh: + atau /4.00'],
            ['name' => 'label', 'label' => 'Label', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
            $this->sortField(),
            $this->activeField(),
        ];
    }

    protected function prepare(array $data): array
    {
        return $data + ['profile_id' => Profile::query()->orderBy('id')->valueOrFail('id')];
    }
}
