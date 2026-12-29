<?php

namespace App\Support;

use App\Models\Media;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Cache;

/** Pengaturan website (key/value) beserta definisi field untuk form admin. */
class Settings
{
    private const CACHE_KEY = 'website_settings';

    /** Kunci bertipe media beserta label pemakaiannya. */
    public const MEDIA_KEYS = [
        'logo_id' => 'Logo website',
        'favicon_id' => 'Favicon',
        'og_image_id' => 'Open Graph image',
        'lanyard_texture_id' => 'Tekstur tali lanyard',
        'card_texture_id' => 'Tekstur kartu lanyard',
    ];

    /**
     * Definisi pengaturan. Tiap field: [label, tipe, nilai bawaan, aturan validasi, bantuan].
     *
     * @return array<string, array{title: string, fields: array<string, array{0: string, 1: string, 2: ?string, 3: array<int, string>, 4?: string}>}>
     */
    public static function groups(): array
    {
        $line = ['nullable', 'string', 'max:255'];
        $text = ['nullable', 'string', 'max:2000'];
        $media = ['nullable', 'integer', 'exists:media,id'];
        $bool = ['boolean'];

        return [
            'general' => ['title' => 'Umum', 'fields' => [
                'site_title' => ['Judul website', 'text', 'Ris Portofolio', ['required', 'string', 'max:120'], 'Tampil di tab browser dan mesin pencari.'],
                'site_description' => ['Deskripsi website', 'textarea', null, ['nullable', 'string', 'max:320']],
                'brand_text' => ['Teks logo navbar', 'text', 'Portofolio', ['required', 'string', 'max:60'], 'Dipakai bila gambar logo kosong.'],
                'logo_id' => ['Gambar logo', 'image', null, $media],
                'favicon_id' => ['Favicon', 'image', null, $media, 'PNG atau ICO.'],
            ]],
            'seo' => ['title' => 'SEO & Analytics', 'fields' => [
                'meta_title' => ['Meta title beranda', 'text', null, ['nullable', 'string', 'max:120'], 'Kosongkan untuk memakai judul website.'],
                'meta_keywords' => ['Meta keywords', 'text', null, $line],
                'meta_author' => ['Meta author', 'text', null, $line],
                'og_image_id' => ['Open Graph image', 'image', null, $media, 'Disarankan 1200×630 piksel.'],
                'allow_indexing' => ['Izinkan mesin pencari mengindeks website', 'bool', '1', $bool],
                'google_analytics_id' => ['Google Analytics ID', 'text', null, ['nullable', 'regex:/^G-[A-Z0-9]{4,20}$/'], 'Opsional, contoh: G-XXXXXXXXXX.'],
            ]],
            'sections' => ['title' => 'Judul Section', 'fields' => [
                'skills_title' => ['Skills — judul', 'text', 'Tools & Technologies', $line],
                'skills_subtitle' => ['Skills — subjudul', 'text', 'My Professional Skills', $line],
                'services_title' => ['Services — judul', 'text', 'Services', $line],
                'services_subtitle' => ['Services — subjudul', 'text', null, $line],
                'projects_title' => ['Project — judul', 'text', 'Project', $line],
                'projects_subtitle' => ['Project — subjudul', 'textarea', 'Showcasing a selection of projects that reflect my skills, creativity, and passion for building meaningful digital experiences.', $text],
                'experience_title' => ['Experience — judul', 'text', 'Experience', $line],
                'experience_subtitle' => ['Experience — subjudul', 'text', null, $line],
                'education_title' => ['Education — judul', 'text', 'Education', $line],
                'education_subtitle' => ['Education — subjudul', 'text', null, $line],
                'certifications_title' => ['Certifications — judul', 'text', 'Certifications', $line],
                'certifications_subtitle' => ['Certifications — subjudul', 'text', null, $line],
                'contact_title' => ['Contact — judul', 'text', 'Contact & Chat', $line],
                'contact_subtitle' => ['Contact — subjudul', 'text', 'Get in touch with me or chat in real-time', $line],
            ]],
            'display' => ['title' => 'Tampilan', 'fields' => [
                'preloader_enabled' => ['Tampilkan preloader animasi', 'bool', '0', $bool],
                'skills_grouped' => ['Kelompokkan skill berdasarkan kategori', 'bool', '0', $bool],
                'skills_show_level' => ['Tampilkan bar level skill', 'bool', '0', $bool],
                'project_filter_enabled' => ['Tampilkan filter kategori project', 'bool', '1', $bool],
                'home_featured_only' => ['Beranda hanya menampilkan featured project', 'bool', '0', $bool, 'Project lainnya tetap tersedia di halaman /projects.'],
                'contact_info_enabled' => ['Tampilkan email, WhatsApp, dan alamat di section kontak', 'bool', '0', $bool],
                'professional_info_enabled' => ['Tampilkan biografi & informasi profesional di About', 'bool', '0', $bool],
                'lanyard_texture_id' => ['Tekstur tali lanyard 3D', 'image', null, $media, 'Kosongkan untuk memakai tekstur asli.'],
                'card_texture_id' => ['Tekstur kartu lanyard 3D', 'image', null, $media, 'Gambar persegi (mis. 1500×1500): kiri = sisi depan, kanan = sisi belakang. Kosongkan untuk memakai tekstur asli.'],
            ]],
            'contact' => ['title' => 'Kontak & Chat', 'fields' => [
                'contact_form_enabled' => ['Aktifkan formulir kontak', 'bool', '1', $bool],
                'notification_email' => ['Email notifikasi pesan baru', 'text', null, ['nullable', 'email', 'max:255'], 'Kosongkan bila tidak ingin menerima email. Memerlukan konfigurasi MAIL_* di .env.'],
                'chat_enabled' => ['Tampilkan Chat Room', 'bool', '1', $bool],
                'chat_title' => ['Judul Chat Room', 'text', '💬 Chat Room', $line],
                'firebase_api_key' => ['Firebase apiKey', 'text', null, $line, 'Konfigurasi web app dari Firebase Console. Chat nonaktif selama apiKey, authDomain, projectId, dan appId belum lengkap.'],
                'firebase_auth_domain' => ['Firebase authDomain', 'text', null, $line],
                'firebase_project_id' => ['Firebase projectId', 'text', null, $line],
                'firebase_storage_bucket' => ['Firebase storageBucket', 'text', null, $line],
                'firebase_messaging_sender_id' => ['Firebase messagingSenderId', 'text', null, $line],
                'firebase_app_id' => ['Firebase appId', 'text', null, $line],
            ]],
            'footer' => ['title' => 'Footer', 'fields' => [
                'footer_brand' => ['Judul footer', 'text', 'Portofolio', $line],
                'copyright_text' => ['Teks copyright', 'text', null, $line, 'Kosongkan untuk menyembunyikan.'],
                'footer_info' => ['Informasi footer', 'textarea', null, $text, 'Kosongkan untuk menyembunyikan.'],
            ]],
        ];
    }

    /** @return array<string, ?string> */
    public static function defaults(): array
    {
        $defaults = [];

        foreach (self::groups() as $group) {
            foreach ($group['fields'] as $key => $field) {
                $defaults[$key] = $field[2];
            }
        }

        return $defaults;
    }

    /** @return array<string, ?string> */
    public static function all(): array
    {
        $stored = Cache::rememberForever(self::CACHE_KEY, fn () => WebsiteSetting::query()->pluck('value', 'key')->all());

        return array_merge(self::defaults(), $stored);
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return self::all()[$key] ?? $default;
    }

    public static function bool(string $key): bool
    {
        return self::get($key) === '1';
    }

    public static function media(string $key): ?Media
    {
        $id = (int) self::get($key);

        return $id ? Media::find($id) : null;
    }

    /** @param array<string, mixed> $values */
    public static function put(array $values): void
    {
        foreach (array_intersect_key($values, self::defaults()) as $key => $value) {
            if (is_bool($value)) {
                $value = $value ? '1' : '0';
            }

            WebsiteSetting::updateOrCreate(['key' => $key], ['value' => $value === null ? null : (string) $value]);
        }

        Cache::forget(self::CACHE_KEY);
    }

    /** @return array<string, string>|null konfigurasi Firebase, atau null bila belum lengkap */
    public static function firebase(): ?array
    {
        $config = [
            'apiKey' => (string) self::get('firebase_api_key'),
            'authDomain' => (string) self::get('firebase_auth_domain'),
            'projectId' => (string) self::get('firebase_project_id'),
            'storageBucket' => (string) self::get('firebase_storage_bucket'),
            'messagingSenderId' => (string) self::get('firebase_messaging_sender_id'),
            'appId' => (string) self::get('firebase_app_id'),
        ];

        foreach (['apiKey', 'authDomain', 'projectId', 'appId'] as $required) {
            if ($config[$required] === '') {
                return null;
            }
        }

        return $config;
    }
}
