<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_admin_route_rejects_guests_and_non_admins(): void
    {
        $user = User::factory()->create();
        $checked = 0;

        foreach (Route::getRoutes() as $route) {
            if (! str_starts_with((string) $route->getName(), 'admin.')) {
                continue;
            }

            $uri = '/'.preg_replace(['/\{section\}/', '/\{group\??\}/', '/\{\w+\}/'], ['profile', 'general', '1'], $route->uri());
            $method = strtolower(collect($route->methods())->first(fn ($m) => $m !== 'HEAD'));

            auth()->logout();
            $this->call($method, $uri)->assertRedirect(route('login'));
            $this->assertContains($this->actingAs($user)->call($method, $uri)->status(), [403, 404], "{$method} {$uri}");
            $checked++;
        }

        $this->assertGreaterThan(70, $checked);
    }

    public function test_login_logout_flow(): void
    {
        $admin = $this->admin();

        $this->get('/admin/login')->assertOk();
        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertNotNull($admin->fresh()->last_login_at);
        $this->get('/admin/login')->assertRedirect(route('admin.dashboard'));

        $this->post('/admin/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_non_admin_cannot_log_in(): void
    {
        $user = User::factory()->create();
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        $admin = $this->admin();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => $admin->email, 'password' => 'salah']);
        }

        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_no_public_registration(): void
    {
        $this->get('/register')->assertNotFound();
        $this->get('/admin/register')->assertNotFound();
    }

    public function test_is_admin_is_not_mass_assignable(): void
    {
        $this->assertFalse(User::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'x', 'is_admin' => true])->fresh()->is_admin);
    }

    public function test_account_and_password_changes_require_current_password(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);
        $this->get('/admin/account')->assertOk();

        $this->put('/admin/account', ['name' => 'Baru', 'email' => 'baru@example.com', 'account_password' => 'salah'])->assertSessionHasErrorsIn('account', 'account_password');
        $this->put('/admin/account', ['name' => 'Baru', 'email' => 'baru@example.com', 'account_password' => 'password'])->assertSessionHasNoErrors();
        $this->assertSame('baru@example.com', $admin->fresh()->email);

        $this->put('/admin/account/password', ['current_password' => 'password', 'password' => 'pendek1', 'password_confirmation' => 'pendek1'])->assertSessionHasErrorsIn('password', 'password');
        $this->put('/admin/account/password', ['current_password' => 'password', 'password' => 'rahasiaBaru123', 'password_confirmation' => 'rahasiaBaru123'])->assertSessionHas('success');
        $this->assertTrue(Hash::check('rahasiaBaru123', $admin->fresh()->password));
        $this->get('/admin')->assertOk();
    }

    public function test_admin_create_command(): void
    {
        $this->artisan('admin:create', ['--name' => 'Admin', '--email' => 'admin@example.com'])
            ->expectsQuestion('Password (min. 10 karakter, huruf & angka)', 'rahasia12345')
            ->expectsQuestion('Ulangi password', 'rahasia12345')
            ->assertSuccessful();

        $this->assertTrue(User::firstWhere('email', 'admin@example.com')->is_admin);

        $this->artisan('admin:create', ['--name' => 'X', '--email' => 'lemah@example.com'])
            ->expectsQuestion('Password (min. 10 karakter, huruf & angka)', 'lemah')
            ->expectsQuestion('Ulangi password', 'lemah')
            ->assertFailed();
    }
}
