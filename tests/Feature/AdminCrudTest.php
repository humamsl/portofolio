<?php

namespace Tests\Feature;

use App\Enums\MessageStatus;
use App\Models\ActivityLog;
use App\Models\Certification;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Media;
use App\Models\Profile;
use App\Models\ProfileStat;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Services\MediaService;
use App\Support\Settings;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PortfolioSeeder::class);
        $this->actingAs($this->admin());
    }

    /** @return array<string, array{string, class-string, array<string, mixed>, array<string, mixed>, string}> */
    public static function modules(): array
    {
        $common = ['sort_order' => 9, 'is_active' => 1];

        return [
            'stats' => ['stats', ProfileStat::class, ['value' => '9', 'suffix' => '+', 'label' => 'Uji'] + $common, ['label' => 'Uji Dua'], 'value'],
            'skill-categories' => ['skill-categories', SkillCategory::class, ['name' => 'Uji'] + $common, ['name' => 'Uji Dua'], 'name'],
            'skills' => ['skills', Skill::class, ['name' => 'Laravel', 'level' => 80, 'skill_category_id' => 'first'] + $common, ['name' => 'Laravel 13'], 'skill_category_id'],
            'project-categories' => ['project-categories', ProjectCategory::class, ['name' => 'Uji'] + $common, ['name' => 'Uji Dua'], 'name'],
            'experiences' => ['experiences', Experience::class, ['position' => 'Dev', 'company' => 'Acme', 'start_date' => '2024-01-01', 'end_date' => '2025-01-01', 'is_current' => 0] + $common, ['position' => 'Senior Dev'], 'end_date'],
            'educations' => ['educations', Education::class, ['institution' => 'Univ', 'major' => 'TI', 'start_year' => 2020, 'end_year' => 2024] + $common, ['major' => 'SI'], 'institution'],
            'certifications' => ['certifications', Certification::class, ['name' => 'Cert', 'issuer' => 'X', 'issued_at' => '2025-01-01', 'credential_url' => 'https://example.com'] + $common, ['issuer' => 'Y'], 'issued_at'],
            'services' => ['services', Service::class, ['name' => 'Jasa', 'icon' => 'ri-code-line', 'description' => 'Desc'] + $common, ['name' => 'Jasa 2'], 'description'],
            'social-links' => ['social-links', SocialLink::class, ['platform' => 'X', 'icon' => 'ri-twitter-x-line', 'url' => 'https://x.com'] + $common, ['platform' => 'Threads'], 'url'],
        ];
    }

    #[DataProvider('modules')]
    public function test_crud_module(string $uri, string $model, array $data, array $changes, string $requiredField): void
    {
        if (isset($data['skill_category_id'])) {
            $data['skill_category_id'] = SkillCategory::first()->id;
        }

        $this->get("/admin/{$uri}")->assertOk();
        $this->get("/admin/{$uri}/create")->assertOk();

        $this->post("/admin/{$uri}", [$requiredField => ''] + $data)->assertSessionHasErrors($requiredField);

        $before = $model::count();
        $this->post("/admin/{$uri}", $data)->assertSessionHasNoErrors()->assertRedirect("/admin/{$uri}");
        $this->assertSame($before + 1, $model::count());

        $item = $model::latest('id')->first();
        $this->get("/admin/{$uri}/{$item->id}/edit")->assertOk();
        $this->put("/admin/{$uri}/{$item->id}", $changes + $data)->assertSessionHasNoErrors();
        $this->assertSame(reset($changes), $item->fresh()->{array_key_first($changes)});

        $this->patchJson("/admin/{$uri}/{$item->id}/toggle", ['field' => 'is_active'])->assertOk()->assertJson(['value' => false]);
        $this->patchJson("/admin/{$uri}/{$item->id}/toggle", ['field' => 'id'])->assertUnprocessable();
        $this->get("/admin/{$uri}")->assertOk();
        $this->get("/admin/{$uri}?q=zz%25zz")->assertOk()->assertSee('Tidak ada data yang cocok');

        $this->delete("/admin/{$uri}/{$item->id}")->assertRedirect("/admin/{$uri}");
        $this->assertNull($model::find($item->id));
        $this->get("/admin/{$uri}/{$item->id}/edit")->assertNotFound();
        $this->assertSame(4, ActivityLog::count());
    }

    /** @return array<int, int> */
    private function media(string ...$names): array
    {
        return array_map(fn (string $name) => app(MediaService::class)->store(UploadedFile::fake()->image($name, 100, 100))->id, $names);
    }

    private function projectData(array $override = []): array
    {
        return $override + [
            'title' => 'Project Baru', 'subtitle' => 'Ringkas', 'description' => 'Lengkap', 'status' => 'published',
            'project_category_id' => ProjectCategory::first()->id, 'technologies' => 'Laravel, MySQL , ,Laravel',
            'demo_url' => 'https://demo.example.com', 'repository_url' => '', 'completed_at' => '2026-01-02',
            'sort_order' => 7, 'accent_color' => '#AABBCC', 'gradient_angle' => 90, 'is_featured' => 1,
        ];
    }

    public function test_project_crud_with_gallery(): void
    {
        [$a, $b] = $this->media('a.jpg', 'b.jpg');

        $this->get('/admin/projects')->assertOk();
        $this->get('/admin/projects/create')->assertOk();
        $this->post('/admin/projects', $this->projectData(['gallery' => [['media_id' => $a, 'caption' => 'Satu'], ['media_id' => $b, 'caption' => '']]]))->assertSessionHasNoErrors();

        $project = Project::firstWhere('title', 'Project Baru');
        $this->assertSame('project-baru', $project->slug);
        $this->assertSame(['Laravel', 'MySQL'], $project->technologies);
        $this->assertSame([$a, $b], $project->images->pluck('media_id')->all());

        $this->get('/projects/project-baru')->assertOk()->assertSee('Satu')->assertSee('MySQL')->assertSee('https://demo.example.com')->assertSee('January 2026');
        $this->get('/')->assertSee('Project Baru');
        $this->get("/admin/projects/{$project->id}/edit")->assertOk()->assertSee('Laravel, MySQL')->assertSee('2026-01-02');

        // Urutan galeri dibalik, lalu semua gambar dilepas.
        $this->put("/admin/projects/{$project->id}", $this->projectData(['gallery' => [['media_id' => $b], ['media_id' => $a]]]))->assertSessionHasNoErrors();
        $this->assertSame([$b, $a], $project->images()->pluck('media_id')->all());
        $this->put("/admin/projects/{$project->id}", $this->projectData())->assertSessionHasNoErrors();
        $this->assertSame(0, $project->images()->count());

        $this->patchJson("/admin/projects/{$project->id}/toggle", ['field' => 'is_featured'])->assertJson(['value' => false]);
        $this->delete("/admin/projects/{$project->id}")->assertRedirect();
        $this->assertNull($project->fresh());
    }

    public function test_project_validation(): void
    {
        $pdf = Media::create(['disk' => 'public', 'path' => 'media/uji.pdf', 'original_name' => 'uji.pdf', 'mime_type' => 'application/pdf', 'size' => 1])->id;

        $this->post('/admin/projects', $this->projectData(['demo_url' => 'javascript:alert(1)', 'accent_color' => 'red;}', 'status' => 'x', 'slug' => 'Tidak Valid', 'thumbnail_id' => $pdf, 'gallery' => [['media_id' => $pdf]]]))
            ->assertSessionHasErrors(['demo_url', 'accent_color', 'status', 'slug', 'thumbnail_id', 'gallery.0.media_id']);
        // Form harus tetap bisa dirender ulang dengan input lama.
        $this->get('/admin/projects/create')->assertOk();
        $this->post('/admin/projects', $this->projectData(['slug' => 'ais-detection-app']))->assertSessionHasErrors('slug');
        $this->post('/admin/projects', $this->projectData(['title' => 'AIS Detection App']))->assertSessionHasNoErrors();
        $this->assertTrue(Project::where('slug', 'ais-detection-app-2')->exists());
    }

    public function test_skill_category_in_use_cannot_be_deleted(): void
    {
        $category = Skill::first()->load('category')->category;
        $this->delete("/admin/skill-categories/{$category->id}")->assertSessionHas('error');
        $this->assertNotNull($category->fresh());
    }

    public function test_deleting_project_category_keeps_projects(): void
    {
        $project = Project::first();
        $this->delete("/admin/project-categories/{$project->project_category_id}");
        $this->assertNull($project->fresh()->project_category_id);
        $this->get('/')->assertOk();
    }

    public function test_current_experience_clears_end_date(): void
    {
        $base = ['position' => 'Dev', 'company' => 'A', 'start_date' => '2024-01-01', 'sort_order' => 1, 'is_active' => 1];
        $this->post('/admin/experiences', $base + ['end_date' => '2025-01-01', 'is_current' => 1])->assertSessionHasNoErrors();
        $this->assertNull(Experience::sole()->end_date);
        $this->post('/admin/experiences', $base + ['end_date' => '2023-01-01', 'is_current' => 0])->assertSessionHasErrors('end_date');
    }

    public function test_profile_sections_update_the_site(): void
    {
        foreach (['profile', 'about', 'contact'] as $section) {
            $this->get("/admin/content/{$section}")->assertOk();
        }

        $profile = Profile::current();
        $data = collect($profile->getAttributes())->only(['full_name', 'display_name', 'profession', 'handle', 'headline', 'short_description', 'avatar_id', 'cv_id', 'cta_text', 'cta_url'])->all();

        $this->put('/admin/content/profile', ['headline' => 'Judul Hero Baru', 'quote' => ''] + $data)->assertSessionHasNoErrors();
        $this->put('/admin/content/profile', ['cta_url' => 'javascript:alert(1)'] + $data)->assertSessionHasErrors('cta_url');
        $this->put('/admin/content/about', ['about_title' => 'Tentang', 'about_description' => 'Deskripsi baru', 'biography' => 'Bio saya', 'location' => 'Jakarta'])->assertSessionHasNoErrors();
        $this->put('/admin/content/contact', ['email' => 'saya@example.com', 'whatsapp' => '0812 3456 7890', 'address' => 'Jl. Uji'])->assertSessionHasNoErrors();

        $this->get('/')->assertSee('Judul Hero Baru')->assertSee('Deskripsi baru')->assertDontSee('Bio saya')->assertDontSee('Jl. Uji');
        Settings::put(['contact_info_enabled' => true, 'professional_info_enabled' => true]);
        $this->get('/')->assertSee('Bio saya')->assertSee('Jakarta')->assertSee('Jl. Uji')->assertSee('https://wa.me/6281234567890');
    }

    public function test_settings_update(): void
    {
        foreach (array_keys(Settings::groups()) as $group) {
            $this->get("/admin/settings/{$group}")->assertOk();
        }
        $this->get('/admin/settings/tidak-ada')->assertNotFound();

        $this->put('/admin/settings/general', ['site_title' => 'Judul Baru', 'site_description' => 'Deskripsi SEO', 'brand_text' => 'Brand'])->assertSessionHasNoErrors();
        $this->put('/admin/settings/footer', ['footer_brand' => 'Footer Baru', 'copyright_text' => '© 2026 Uji'])->assertSessionHasNoErrors();
        $this->put('/admin/settings/seo', ['google_analytics_id' => "G-1');alert(1)//"])->assertSessionHasErrors('google_analytics_id');
        $this->put('/admin/settings/display', ['preloader_enabled' => 1, 'skills_grouped' => 1, 'skills_show_level' => 1, 'project_filter_enabled' => 0, 'home_featured_only' => 0, 'contact_info_enabled' => 0, 'professional_info_enabled' => 0])->assertSessionHasNoErrors();

        Skill::first()->update(['level' => 77]);
        $this->get('/')->assertSee('<title>Judul Baru</title>', false)->assertSee('Deskripsi SEO')->assertSee('Footer Baru')->assertSee('© 2026 Uji')
            ->assertSee('id="preloader"', false)->assertSee('logo-humam-studio.webp', false)->assertSee('aria-valuenow="77"', false);
    }

    public function test_messages_management(): void
    {
        $message = ContactMessage::create(['name' => 'Budi', 'email' => 'budi@example.com', 'message' => '<b>Halo</b>']);

        $this->get('/admin/messages')->assertOk()->assertSee('Belum dibaca');
        $this->get("/admin/messages/{$message->id}")->assertOk()->assertDontSee('<b>Halo</b>', false);
        $this->assertSame(MessageStatus::Read, $message->fresh()->status);
        $this->assertNotNull($message->fresh()->read_at);

        $this->patch("/admin/messages/{$message->id}", ['status' => 'unread']);
        $this->assertNull($message->fresh()->read_at);
        $this->patch("/admin/messages/{$message->id}", ['status' => 'replied']);
        $this->assertSame(MessageStatus::Replied, $message->fresh()->status);
        $this->patch("/admin/messages/{$message->id}", ['status' => 'palsu'])->assertSessionHasErrors('status');
        $this->get('/admin/messages?status=replied&q=budi')->assertSee('budi@example.com');
        $this->get('/admin/messages?status=archived')->assertDontSee('budi@example.com');

        $this->delete("/admin/messages/{$message->id}");
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_dashboard_shows_stats_and_activity(): void
    {
        $this->post('/admin/services', ['name' => 'Jasa Uji', 'description' => 'x', 'sort_order' => 1, 'is_active' => 1]);
        $this->get('/admin')->assertOk()->assertSee('Menambahkan layanan')->assertSee('Jasa Uji')->assertSee('19');
    }
}
