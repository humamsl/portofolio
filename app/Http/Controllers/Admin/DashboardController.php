<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Certification;
use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Project', 'value' => Project::count(), 'note' => Project::published()->count().' dipublikasikan', 'icon' => 'ri-folder-3-line', 'url' => route('admin.projects.index')],
                ['label' => 'Skill', 'value' => Skill::count(), 'note' => Skill::active()->count().' aktif', 'icon' => 'ri-tools-line', 'url' => route('admin.skills.index')],
                ['label' => 'Sertifikat', 'value' => Certification::count(), 'note' => Certification::active()->count().' aktif', 'icon' => 'ri-award-line', 'url' => route('admin.certifications.index')],
                ['label' => 'Pengalaman', 'value' => Experience::count(), 'note' => Experience::active()->count().' aktif', 'icon' => 'ri-briefcase-line', 'url' => route('admin.experiences.index')],
                ['label' => 'Pesan masuk', 'value' => ContactMessage::count(), 'note' => ContactMessage::unread()->count().' belum dibaca', 'icon' => 'ri-mail-line', 'url' => route('admin.messages.index')],
            ],
            'activities' => ActivityLog::with('user')->latest('created_at')->latest('id')->limit(10)->get(),
            'messages' => ContactMessage::latest()->limit(5)->get(),
        ]);
    }
}
