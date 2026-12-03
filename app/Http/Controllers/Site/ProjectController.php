<?php

namespace App\Http\Controllers\Site;

use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Support\Settings;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::published()->ordered()->with(['thumbnail', 'category', 'images'])->get();

        return view('site.projects.index', [
            'projects' => $projects,
            'projectCategories' => self::filterCategories($projects),
            'seo' => ['title' => Settings::get('projects_title').' — '.Settings::get('site_title'), 'description' => Settings::get('projects_subtitle')],
        ]);
    }

    public function show(Project $project): View
    {
        abort_unless($project->status === ProjectStatus::Published, 404);

        $project->load(['thumbnail', 'category', 'images.media']);

        return view('site.projects.show', [
            'project' => $project,
            'seo' => [
                'title' => $project->title.' — '.Settings::get('site_title'),
                'description' => Str::limit($project->description, 160),
                'image' => $project->thumbnail?->url(),
                'type' => 'article',
            ],
        ]);
    }

    /**
     * Kategori aktif yang benar-benar memiliki project pada daftar.
     *
     * @param  Collection<int, Project>  $projects
     * @return array<int, array{slug: string, name: string}>
     */
    public static function filterCategories(Collection $projects): array
    {
        if (! Settings::bool('project_filter_enabled')) {
            return [];
        }

        return $projects->pluck('category')->filter()->unique('id')
            ->filter(fn (ProjectCategory $c) => $c->is_active)
            ->sortBy([['sort_order', 'asc'], ['id', 'asc']])
            ->map(fn (ProjectCategory $c) => ['slug' => $c->slug, 'name' => $c->name])
            ->values()->all();
    }
}
