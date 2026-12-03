<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use Illuminate\Database\Eloquent\Model;

class ServiceController extends ResourceController
{
    protected string $model = Service::class;

    protected string $route = 'services';

    protected string $title = 'Services';

    protected string $singular = 'Layanan';

    protected string $description = 'Layanan yang ditawarkan.';

    protected array $with = ['image'];

    protected array $searchable = ['name'];

    protected function columns(): array
    {
        return [
            ['label' => 'Ikon', 'type' => 'icon', 'value' => fn ($i) => $i->image ?? $i->icon],
            ['label' => 'Nama', 'type' => 'text', 'key' => 'name'],
            ['label' => 'Urutan', 'type' => 'number', 'key' => 'sort_order'],
            ['label' => 'Aktif', 'type' => 'toggle', 'key' => 'is_active'],
        ];
    }

    protected function fields(Model $item): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama layanan', 'type' => 'text', 'rules' => ['required', 'string', 'max:120'], 'half' => true],
            ['name' => 'icon', 'label' => 'Ikon Remix Icon', 'type' => 'icon', 'rules' => ['nullable', 'string', 'max:60', 'regex:/^ri-[a-z0-9-]+$/'], 'help' => 'Contoh: ri-code-s-slash-line (lihat remixicon.com).', 'half' => true],
            ['name' => 'image_id', 'label' => 'Ikon gambar', 'type' => 'image', 'rules' => ['nullable', 'integer', 'exists:media,id'], 'media' => 'image', 'help' => 'Bila diisi, dipakai menggantikan Remix Icon.'],
            ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:2000']],
            $this->sortField(),
            $this->activeField(),
        ];
    }
}
