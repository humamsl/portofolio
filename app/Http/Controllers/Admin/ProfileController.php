<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Rules\ImageMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Menyunting satu-satunya baris profil, dibagi menjadi tiga halaman. */
class ProfileController extends Controller
{
    private const TITLES = [
        'profile' => ['Profile', 'Hero section, identitas, foto, dan tombol CTA.'],
        'about' => ['About', 'Isi section About Me dan informasi profesional.'],
        'contact' => ['Contact Information', 'Email, WhatsApp, dan alamat. Penampilannya diatur di Pengaturan → Tampilan.'],
    ];

    public function edit(string $section): View
    {
        $profile = Profile::current() ?? new Profile;

        $fields = array_map(fn (array $f) => $f + [
            'value' => $profile->{$f['name']},
            'mediaItem' => isset($f['media']) ? $profile->{$f['media']} : null,
            'required' => in_array('required', $f['rules'], true),
        ], $this->fields($section));

        return view('admin.profile.edit', [
            'section' => $section,
            'title' => self::TITLES[$section][0],
            'description' => self::TITLES[$section][1],
            'fields' => $fields,
        ]);
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        $fields = collect($this->fields($section));
        $data = $request->validate($fields->pluck('rules', 'name')->all(), [], $fields->pluck('label', 'name')->map(fn ($l) => mb_strtolower($l))->all());

        $profile = Profile::query()->orderBy('id')->first();

        if ($profile) {
            $profile->update($data);
        } else {
            // Instalasi tanpa seeder: kolom wajib dari halaman lain diisi nilai awal.
            abort_unless($section === 'profile', 409, 'Lengkapi halaman Profile terlebih dahulu.');
            Profile::create($data + ['about_title' => 'About Me', 'about_description' => $data['short_description']]);
        }

        return redirect()->route('admin.content.edit', $section)->with('success', self::TITLES[$section][0].' berhasil disimpan.');
    }

    /** @return array<int, array<string, mixed>> */
    private function fields(string $section): array
    {
        $line = fn (bool $required = false, int $max = 255) => [$required ? 'required' : 'nullable', 'string', 'max:'.$max];
        $media = ['nullable', 'integer', 'exists:media,id'];
        $image = [...$media, new ImageMedia];

        return match ($section) {
            'profile' => [
                ['name' => 'full_name', 'label' => 'Nama lengkap', 'type' => 'text', 'rules' => $line(true), 'half' => true],
                ['name' => 'display_name', 'label' => 'Nama di kartu profil', 'type' => 'text', 'rules' => $line(true, 60), 'half' => true],
                ['name' => 'profession', 'label' => 'Profesi', 'type' => 'text', 'rules' => $line(true, 120), 'half' => true],
                ['name' => 'handle', 'label' => 'Handle', 'type' => 'text', 'rules' => $line(false, 60), 'half' => true, 'help' => 'Tanpa tanda @.'],
                ['name' => 'status_text', 'label' => 'Status', 'type' => 'text', 'rules' => $line(false, 60), 'half' => true],
                ['name' => 'contact_button_text', 'label' => 'Teks tombol kartu', 'type' => 'text', 'rules' => $line(false, 40), 'half' => true, 'help' => 'Menuju section kontak.'],
                ['name' => 'headline', 'label' => 'Judul hero', 'type' => 'text', 'rules' => $line(true)],
                ['name' => 'short_description', 'label' => 'Deskripsi singkat', 'type' => 'textarea', 'rules' => $line(true, 1000), 'rows' => 3],
                ['name' => 'quote', 'label' => 'Kutipan', 'type' => 'text', 'rules' => $line()],
                ['name' => 'avatar_id', 'label' => 'Foto profil', 'type' => 'image', 'rules' => $image, 'media' => 'avatar', 'half' => true],
                ['name' => 'quote_image_id', 'label' => 'Foto kutipan', 'type' => 'image', 'rules' => $image, 'media' => 'quoteImage', 'half' => true],
                ['name' => 'cv_button_text', 'label' => 'Teks tombol CV', 'type' => 'text', 'rules' => $line(false, 60), 'half' => true],
                ['name' => 'cv_download_name', 'label' => 'Nama berkas saat CV diunduh', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:120', 'regex:/^[\pL\pN _.\-]+$/u'], 'half' => true],
                ['name' => 'cv_id', 'label' => 'Berkas CV', 'type' => 'file', 'rules' => $media, 'media' => 'cv'],
                ['name' => 'cta_text', 'label' => 'Teks tombol CTA', 'type' => 'text', 'rules' => $line(false, 60), 'half' => true],
                ['name' => 'cta_url', 'label' => 'Tujuan tombol CTA', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255', 'regex:~^(#[\w-]+|/(?!/)\S*|https?://\S+)$~'], 'half' => true, 'help' => 'Contoh: #project, /projects, atau https://…'],
            ],
            'about' => [
                ['name' => 'about_title', 'label' => 'Judul', 'type' => 'text', 'rules' => $line(true, 120)],
                ['name' => 'about_description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => $line(true, 5000), 'rows' => 8],
                ['name' => 'tagline', 'label' => 'Tagline', 'type' => 'text', 'rules' => $line()],
                ['name' => 'biography', 'label' => 'Biografi', 'type' => 'textarea', 'rules' => $line(false, 10000), 'rows' => 6, 'help' => 'Biografi dan informasi profesional tampil bila diaktifkan di Pengaturan → Tampilan.'],
                ['name' => 'location', 'label' => 'Lokasi', 'type' => 'text', 'rules' => $line(), 'half' => true],
                ['name' => 'availability', 'label' => 'Ketersediaan kerja', 'type' => 'text', 'rules' => $line(), 'half' => true],
                ['name' => 'languages', 'label' => 'Bahasa', 'type' => 'text', 'rules' => $line()],
            ],
            'contact' => [
                ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'rules' => ['nullable', 'email', 'max:255'], 'half' => true],
                ['name' => 'whatsapp', 'label' => 'Nomor WhatsApp', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9 ()-]{8,}$/'], 'half' => true, 'help' => 'Contoh: 0812 3456 7890 atau +62812…'],
                ['name' => 'address', 'label' => 'Alamat', 'type' => 'textarea', 'rules' => $line(false, 1000), 'rows' => 3],
            ],
        };
    }
}
