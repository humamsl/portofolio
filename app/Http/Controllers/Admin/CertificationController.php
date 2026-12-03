<?php

namespace App\Http\Controllers\Admin;

use App\Models\Certification;
use Illuminate\Database\Eloquent\Model;

class CertificationController extends ResourceController
{
    protected string $model = Certification::class;

    protected string $route = 'certifications';

    protected string $title = 'Certifications';

    protected string $singular = 'Sertifikat';

    protected string $description = 'Sertifikat dan kredensial.';

    protected array $with = ['file'];

    protected array $searchable = ['name', 'issuer', 'credential_number'];

    protected function columns(): array
    {
        return [
            ['label' => 'Berkas', 'type' => 'image', 'value' => fn ($i) => $i->file],
            ['label' => 'Nama', 'type' => 'text', 'key' => 'name'],
            ['label' => 'Penerbit', 'type' => 'text', 'key' => 'issuer'],
            ['label' => 'Diterbitkan', 'type' => 'text', 'value' => fn ($i) => $i->issued_at->translatedFormat('d M Y')],
            ['label' => 'Urutan', 'type' => 'number', 'key' => 'sort_order'],
            ['label' => 'Aktif', 'type' => 'toggle', 'key' => 'is_active'],
        ];
    }

    protected function fields(Model $item): array
    {
        return [
            ['name' => 'name', 'label' => 'Nama sertifikat', 'type' => 'text', 'rules' => ['required', 'string', 'max:180'], 'half' => true],
            ['name' => 'issuer', 'label' => 'Penerbit', 'type' => 'text', 'rules' => ['required', 'string', 'max:180'], 'half' => true],
            ['name' => 'issued_at', 'label' => 'Tanggal diterbitkan', 'type' => 'date', 'rules' => ['required', 'date'], 'half' => true],
            ['name' => 'credential_number', 'label' => 'Nomor sertifikat', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:120'], 'half' => true],
            ['name' => 'credential_url', 'label' => 'Credential URL', 'type' => 'url', 'rules' => ['nullable', 'url:http,https', 'max:255']],
            ['name' => 'file_id', 'label' => 'Gambar atau PDF sertifikat', 'type' => 'file', 'rules' => ['nullable', 'integer', 'exists:media,id'], 'media' => 'file'],
            $this->sortField(),
            $this->activeField(),
        ];
    }
}
