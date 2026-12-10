<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Project;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_and_site_work_when_original_assets_are_missing(): void
    {
        $this->app->usePublicPath(sys_get_temp_dir().'/portofolio-tanpa-aset');
        $this->seed(PortfolioSeeder::class);

        $this->assertSame(0, Media::count());
        $this->assertSame(6, Project::count());

        $this->get('/')->assertOk()->assertSee('rel="icon" href="data:,"', false);
        $this->get('/projects')->assertOk();
        $this->get('/projects/ais-detection-app')->assertOk();
        $this->get('/tidak-ada')->assertNotFound();
        $this->get('/admin/login')->assertOk();

        foreach (['projects', 'skills', 'content/profile', 'settings/general', 'media'] as $uri) {
            $this->actingAs($this->admin())->get("/admin/{$uri}")->assertOk();
        }
    }
}
