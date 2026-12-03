<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\ProfileStat;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Support\Settings;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $profile = Profile::current();
        abort_if($profile === null, 503, 'Konten website belum diisi.');

        $featuredOnly = Settings::bool('home_featured_only');
        $projects = Project::published()->ordered()
            ->with(['thumbnail', 'category', 'images'])
            ->when($featuredOnly, fn ($q) => $q->where('is_featured', true))
            ->get();

        return view('site.home', [
            'profile' => $profile,
            'stats' => ProfileStat::active()->ordered()->get(),
            'skills' => Skill::active()->ordered()->whereHas('category', fn ($q) => $q->active())->with(['icon', 'category'])->get(),
            'services' => Service::active()->ordered()->with('image')->get(),
            'projects' => $projects,
            'projectCategories' => ProjectController::filterCategories($projects),
            'hasMoreProjects' => $featuredOnly && Project::published()->where('is_featured', false)->exists(),
            'experiences' => Experience::active()->ordered()->get(),
            'educations' => Education::active()->ordered()->get(),
            'certifications' => Certification::active()->ordered()->with('file')->get(),
            'firebase' => Settings::firebase(),
        ]);
    }
}
