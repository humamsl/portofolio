<?php

namespace Tests\Feature;

use App\Enums\MessageStatus;
use App\Mail\ContactMessageReceived;
use App\Models\Certification;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Service;
use App\Support\Settings;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PortfolioSeeder::class);
    }

    public function test_home_renders_original_content(): void
    {
        $response = $this->get('/')->assertOk();

        foreach (["Hi I'm Faris Edrik Prayoga", 'Avoid or just undertake it', 'About Me', 'Tools & Technologies', 'Visual Studio Code', 'MySql', 'AIS Detection App', 'Coffee Shop Website', 'Get in touch with me', '3.81'] as $text) {
            $response->assertSee($text);
        }

        // Section tanpa data dan fitur yang belum diaktifkan tidak mengubah desain asli.
        $response->assertDontSee('id="services"', false)
            ->assertDontSee('id="experience"', false)
            ->assertDontSee('id="education"', false)
            ->assertDontSee('id="certifications"', false)
            ->assertDontSee('id="preloader"', false)
            ->assertDontSee('Login with Google');
    }

    public function test_seeder_is_idempotent(): void
    {
        $this->seed(PortfolioSeeder::class);
        $this->assertSame(6, Project::count());
    }

    public function test_new_sections_appear_once_they_have_content(): void
    {
        Service::create(['name' => 'Web Development', 'description' => 'Desc', 'icon' => 'ri-code-line']);
        Experience::create(['company' => 'Acme', 'position' => 'Engineer', 'start_date' => '2024-01-01', 'is_current' => true]);
        Education::create(['institution' => 'Universitas X', 'major' => 'Informatika', 'start_year' => 2020, 'end_year' => 2024]);
        Certification::create(['name' => 'Sertifikat A', 'issuer' => 'Penerbit B', 'issued_at' => '2025-02-01']);
        Service::create(['name' => 'Layanan Nonaktif', 'description' => 'x', 'is_active' => false]);

        $this->get('/')->assertOk()
            ->assertSee('Web Development')->assertSee('Acme')->assertSee('Present')
            ->assertSee('Universitas X')->assertSee('Penerbit B')
            ->assertDontSee('Layanan Nonaktif');
    }

    public function test_home_does_not_have_n_plus_one_queries(): void
    {
        $this->get('/');
        DB::enableQueryLog();
        $this->get('/')->assertOk();
        $this->assertLessThan(30, count(DB::getQueryLog()));
    }

    public function test_project_detail_and_draft_visibility(): void
    {
        $project = Project::first();
        $this->assertSame('ais-detection-app', $project->slug);
        $this->get('/projects/ais-detection-app')->assertOk()
            ->assertSee('<title>AIS Detection App — Ris Portofolio</title>', false)
            ->assertSee('property="og:type" content="article"', false);

        $project->update(['status' => 'draft']);
        $this->get('/projects/ais-detection-app')->assertNotFound();
        $this->get('/')->assertDontSee('ais-detection-app');
        $this->get('/projects')->assertOk()->assertDontSee('AIS Detection App');
        $this->get('/sitemap.xml')->assertDontSee('ais-detection-app');
    }

    public function test_featured_only_mode_links_to_all_projects(): void
    {
        Settings::put(['home_featured_only' => true]);
        Project::first()->update(['is_featured' => true]);

        $this->get('/')->assertSee('AIS Detection App')->assertDontSee('coffee-shop-website')->assertSee('View All Projects');
        $this->get('/projects')->assertSee('Coffee Shop Website');
    }

    public function test_sitemap_and_robots(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml')->assertSee('/projects/coffee-shop-website');
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('sitemap.xml');

        Settings::put(['allow_indexing' => false]);
        $this->get('/robots.txt')->assertDontSee('Sitemap');
        $this->get('/')->assertSee('noindex, nofollow');
    }

    public function test_content_is_escaped(): void
    {
        $payload = '<script>alert(1)</script>';
        Project::first()->update(['title' => $payload, 'description' => $payload]);
        Settings::put(['footer_info' => $payload, 'projects_title' => $payload]);

        $this->get('/')->assertOk()->assertDontSee($payload, false);
        $this->get('/projects/ais-detection-app')->assertOk()->assertDontSee($payload, false);
    }

    public function test_chat_is_mounted_only_when_firebase_is_configured(): void
    {
        $this->get('/')->assertDontSee('data-island="ChatRoom"', false)->assertDontSee('Contact & Chat')->assertDontSee('chat in real-time');

        Settings::put(['firebase_api_key' => 'k', 'firebase_auth_domain' => 'd', 'firebase_project_id' => 'p', 'firebase_app_id' => 'a']);
        $this->get('/')->assertSee('data-island="ChatRoom"', false)->assertSee('Contact & Chat')->assertSee('chat in real-time');
    }

    public function test_contact_message_is_stored_and_emailed(): void
    {
        Mail::fake();
        $this->postJson('/contact', ['name' => 'Budi', 'email' => 'budi@example.com', 'message' => 'Halo'])->assertOk()->assertJsonStructure(['message']);

        $this->assertSame(MessageStatus::Unread, ContactMessage::sole()->status);
        Mail::assertSent(ContactMessageReceived::class, fn ($mail) => $mail->hasTo('rissoppa21@gmail.com') && $mail->hasReplyTo('budi@example.com'));
    }

    public function test_contact_mail_failure_still_stores_message(): void
    {
        config(['mail.default' => 'smtp', 'mail.mailers.smtp.host' => '127.0.0.1', 'mail.mailers.smtp.port' => 1, 'mail.mailers.smtp.timeout' => 1]);
        $this->postJson('/contact', ['name' => 'Budi', 'email' => 'budi@example.com', 'message' => 'Halo'])->assertOk();
        $this->assertSame(1, ContactMessage::count());
    }

    public function test_contact_works_without_javascript(): void
    {
        Mail::fake();
        $this->post('/contact', ['name' => 'Budi', 'email' => 'budi@example.com', 'message' => 'Halo'])
            ->assertRedirect(route('home').'#contact')->assertSessionHas('contact_success');
        $this->post('/contact', ['name' => ''])->assertRedirect(route('home').'#contact')->assertSessionHasErrors('name');
    }

    public function test_contact_validation_honeypot_and_throttle(): void
    {
        Mail::fake();
        $this->postJson('/contact', ['name' => '', 'email' => 'bukan-email', 'message' => ''])->assertUnprocessable()->assertJsonValidationErrors(['name', 'email', 'message']);
        $this->postJson('/contact', ['name' => 'Bot', 'email' => 'b@example.com', 'message' => 'x', 'website' => 'http://spam'])->assertOk();
        $this->assertSame(0, ContactMessage::count());

        $valid = ['name' => 'A', 'email' => 'a@example.com', 'message' => 'x'];
        $this->postJson('/contact', $valid)->assertOk();
        $this->postJson('/contact', $valid)->assertTooManyRequests();
    }

    public function test_security_headers(): void
    {
        $this->get('/')->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }
}
