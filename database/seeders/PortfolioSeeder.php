<?php

namespace Database\Seeders;

use App\Enums\ProjectStatus;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Services\MediaService;
use App\Support\Settings;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;

/**
 * Memindahkan konten ASLI website React lama ke database.
 * Aman dijalankan ulang: berhenti bila profil sudah ada.
 */
class PortfolioSeeder extends Seeder
{
    public function run(MediaService $media): void
    {
        if (Profile::query()->exists()) {
            $this->command?->warn('Konten sudah ada, seeding dilewati.');

            return;
        }

        $data = require database_path('seeders/data/portfolio.php');
        $import = function (string $path, string $alt) use ($media): ?int {
            $file = public_path('assets/'.$path);

            // Aset yang sudah dihapus dilewati; gambarnya bisa diunggah lewat dashboard.
            if (! is_file($file)) {
                $this->command?->warn("Aset {$path} tidak ditemukan, dilewati.");

                return null;
            }

            return $media->store(new File($file), $alt)->id;
        };

        $profile = Profile::create([
            'full_name' => 'Faris Edrik Prayoga',
            'display_name' => 'Faris Edrik P',
            'profession' => 'Web Developer',
            'handle' => 'farisedrikp',
            'status_text' => 'Online',
            'headline' => "Hi I'm Faris Edrik Prayoga",
            'quote' => 'Avoid or just undertake it',
            'short_description' => 'A passionate application and web developer dedicated to crafting modern, high-performance digital experiences through innovative and user-friendly solutions.',
            'cv_button_text' => 'Download CV',
            'cv_download_name' => 'Faris_Edrik_Prayoga_CV.pdf',
            'cta_text' => 'Explore My Projects',
            'cta_url' => '#project',
            'contact_button_text' => 'Contact Me',
            'about_title' => 'About Me',
            'about_description' => 'I’m Faris Edrik Prayoga, a full-stack developer passionate about building modern, high-performance applications with an intuitive user experience. I enjoy working with the latest technologies like Artificial Intelligence, Machine Learning, and cloud-based development, blending creativity with precision to deliver impactful solutions. With over three years of experience and more than 20 completed projects, I’m committed to helping users and businesses grow in the digital era through functional, aesthetic, and scalable digital products.',
            'tagline' => 'Working with heart, creating with mind.',
            'email' => 'rissoppa21@gmail.com', // tujuan formulir kontak lama (formsubmit.co)
            'avatar_id' => $import('faris.png', 'Faris Edrik P avatar'),
            'quote_image_id' => $import('faris1.png', 'Faris Edrik P'),
            'cv_id' => $import('CV.pdf', 'CV Faris Edrik Prayoga'),
        ]);

        foreach ([['20', '+', 'Project Finished'], ['3', '+', 'Years of Experience'], ['3.81', '/4.00', 'GPA']] as $i => [$value, $suffix, $label]) {
            $profile->stats()->create(compact('value', 'suffix', 'label') + ['sort_order' => $i + 1]);
        }

        // LinkedIn berasal dari README lama namun tidak tampil di footer, sehingga disimpan nonaktif.
        foreach ([
            ['GitHub', 'https://github.com/rissss21', 'ri-github-fill', true],
            ['Instagram', 'https://www.instagram.com/farisedrikprayoga/', 'ri-instagram-fill', true],
            ['YouTube', 'https://www.youtube.com/@FarisEdrikPrayoga', 'ri-youtube-fill', true],
            ['LinkedIn', 'https://www.linkedin.com/in/farisedp/', 'ri-linkedin-fill', false],
        ] as $i => [$platform, $url, $icon, $active]) {
            SocialLink::create(compact('platform', 'url', 'icon') + ['sort_order' => $i + 1, 'is_active' => $active]);
        }

        foreach ($data['skills'] as $i => [$name, $categoryName, $icon]) {
            $category = SkillCategory::firstOrCreate(['name' => $categoryName], ['sort_order' => SkillCategory::count() + 1]);
            Skill::create([
                'skill_category_id' => $category->id,
                'icon_id' => $import("tools/{$icon}", $name),
                'name' => $name,
                'sort_order' => $i + 1,
            ]);
        }

        foreach ($data['projects'] as $i => $row) {
            $category = ProjectCategory::firstOrCreate(['name' => $row['category']], ['sort_order' => ProjectCategory::count() + 1]);
            Project::create([
                'project_category_id' => $category->id,
                'thumbnail_id' => $import("proyek/{$row['image']}", $row['title']),
                'status' => ProjectStatus::Published,
                'sort_order' => $i + 1,
            ] + collect($row)->except(['category', 'image'])->all());
        }

        Settings::put([
            'site_description' => $profile->short_description,
            'meta_author' => $profile->full_name,
            'notification_email' => $profile->email,
            'favicon_id' => $import('favicon.ico', 'Favicon'),
            'og_image_id' => $profile->avatar_id,
        ]);
    }
}
