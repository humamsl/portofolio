<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Project;
use App\Support\Settings;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $projects = Project::published()->ordered()->get(['id', 'slug', 'updated_at']);
        $lastProject = $projects->max('updated_at');

        $urls = [
            [route('home'), Profile::current()?->updated_at?->max($lastProject) ?? $lastProject],
            [route('projects.index'), $lastProject],
            ...$projects->map(fn (Project $p) => [route('projects.show', $p), $p->updated_at]),
        ];

        return response()->view('site.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $lines = Settings::bool('allow_indexing')
            ? ['User-agent: *', 'Disallow: /admin', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain');
    }
}
