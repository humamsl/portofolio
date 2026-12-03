<?php

namespace App\Http\Controllers\Admin;

use App\Models\Education;
use Illuminate\Database\Eloquent\Model;

class EducationController extends ResourceController
{
    protected string $model = Education::class;

    protected string $route = 'educations';

    protected string $title = 'Education';

    protected string $singular = 'Pendidikan';

    protected string $description = 'Riwayat pendidikan.';

    protected array $searchable = ['institution', 'major'];

    protected function columns(): array
    {
        return [
            ['label' => 'Institusi', 'type' => 'text', 'key' => 'institution'],
            ['label' => 'Jurusan', 'type' => 'text', 'key' => 'major'],
            ['label' => 'Periode', 'type' => 'text', 'value' => fn ($i) => $i->period()],
            ['label' => 'Urutan', 'type' => 'number', 'key' => 'sort_order'],
            ['label' => 'Aktif', 'type' => 'toggle', 'key' => 'is_active'],
        ];
    }

    protected function fields(Model $item): array
    {
        return [
            ['name' => 'institution', 'label' => 'Nama institusi', 'type' => 'text', 'rules' => ['required', 'string', 'max:160'], 'half' => true],
            ['name' => 'major', 'label' => 'Jurusan', 'type' => 'text', 'rules' => ['required', 'string', 'max:160'], 'half' => true],
            ['name' => 'start_year', 'label' => 'Tahun masuk', 'type' => 'number', 'rules' => ['required', 'integer', 'between:1950,2100'], 'half' => true],
            ['name' => 'end_year', 'label' => 'Tahun lulus', 'type' => 'number', 'rules' => ['nullable', 'integer', 'between:1950,2100', 'gte:start_year'], 'help' => 'Kosongkan bila masih berlangsung.', 'half' => true],
            ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:5000']],
            $this->sortField(),
            $this->activeField(),
        ];
    }
}
