<?php

namespace App\Http\Controllers\Admin;

use App\Models\SocialLink;
use Illuminate\Database\Eloquent\Model;

class SocialLinkController extends ResourceController
{
    protected string $model = SocialLink::class;

    protected string $route = 'social-links';

    protected string $title = 'Social Media';

    protected string $singular = 'Social media';

    protected string $description = 'Tautan yang tampil di footer.';

    protected array $searchable = ['platform', 'url'];

    protected function columns(): array
    {
        return [
            ['label' => 'Ikon', 'type' => 'icon', 'key' => 'icon'],
            ['label' => 'Platform', 'type' => 'text', 'key' => 'platform'],
            ['label' => 'URL', 'type' => 'text', 'key' => 'url'],
            ['label' => 'Urutan', 'type' => 'number', 'key' => 'sort_order'],
            ['label' => 'Aktif', 'type' => 'toggle', 'key' => 'is_active'],
        ];
    }

    protected function fields(Model $item): array
    {
        return [
            ['name' => 'platform', 'label' => 'Platform', 'type' => 'text', 'rules' => ['required', 'string', 'max:60'], 'half' => true],
            ['name' => 'icon', 'label' => 'Ikon Remix Icon', 'type' => 'icon', 'rules' => ['required', 'string', 'max:60', 'regex:/^ri-[a-z0-9-]+$/'], 'help' => 'Contoh: ri-linkedin-fill (lihat remixicon.com).', 'half' => true],
            ['name' => 'url', 'label' => 'URL', 'type' => 'url', 'rules' => ['required', 'url:http,https', 'max:255']],
            $this->sortField(),
            $this->activeField(),
        ];
    }
}
