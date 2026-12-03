<?php

namespace App\Http\Controllers\Admin;

use App\Models\Experience;
use Illuminate\Database\Eloquent\Model;

class ExperienceController extends ResourceController
{
    protected string $model = Experience::class;

    protected string $route = 'experiences';

    protected string $title = 'Experience';

    protected string $singular = 'Pengalaman';

    protected string $description = 'Riwayat pekerjaan.';

    protected array $searchable = ['company', 'position'];

    protected function columns(): array
    {
        return [
            ['label' => 'Posisi', 'type' => 'text', 'key' => 'position'],
            ['label' => 'Perusahaan', 'type' => 'text', 'key' => 'company'],
            ['label' => 'Periode', 'type' => 'text', 'value' => fn ($i) => $i->period()],
            ['label' => 'Urutan', 'type' => 'number', 'key' => 'sort_order'],
            ['label' => 'Aktif', 'type' => 'toggle', 'key' => 'is_active'],
        ];
    }

    protected function fields(Model $item): array
    {
        return [
            ['name' => 'position', 'label' => 'Posisi pekerjaan', 'type' => 'text', 'rules' => ['required', 'string', 'max:160'], 'half' => true],
            ['name' => 'company', 'label' => 'Nama perusahaan', 'type' => 'text', 'rules' => ['required', 'string', 'max:160'], 'half' => true],
            ['name' => 'description', 'label' => 'Deskripsi pekerjaan', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:5000']],
            ['name' => 'start_date', 'label' => 'Tanggal mulai', 'type' => 'date', 'rules' => ['required', 'date'], 'half' => true],
            ['name' => 'end_date', 'label' => 'Tanggal selesai', 'type' => 'date', 'rules' => ['nullable', 'required_unless:is_current,1', 'date', 'after_or_equal:start_date'], 'half' => true, 'help' => 'Diabaikan bila masih bekerja.'],
            ['name' => 'is_current', 'label' => 'Masih bekerja di sini', 'type' => 'bool', 'rules' => ['boolean'], 'default' => false],
            $this->sortField(),
            $this->activeField(),
        ];
    }

    protected function prepare(array $data): array
    {
        if (! empty($data['is_current'])) {
            $data['end_date'] = null;
        }

        return $data;
    }
}
