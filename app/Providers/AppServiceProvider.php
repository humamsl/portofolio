<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\User;
use App\View\SiteComposer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());

        Gate::define('access-admin', fn (User $user) => $user->is_admin);

        RateLimiter::for('contact', fn (Request $request) => [
            Limit::perMinute(3)->by('minute:'.$request->ip()),
            Limit::perDay(20)->by('day:'.$request->ip()),
        ]);

        Paginator::defaultView('admin.partials.pagination');

        View::composer(['site.home', 'site.projects.index', 'site.projects.show', 'errors::404'], SiteComposer::class);
        View::composer('admin.layouts.app', fn ($view) => $view->with('unreadCount', ContactMessage::unread()->count()));
    }
}
