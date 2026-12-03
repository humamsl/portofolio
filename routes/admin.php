<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\CertificationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProfileStatController;
use App\Http\Controllers\Admin\ProjectCategoryController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SkillCategoryController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\SocialLinkController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    // Profil: profile | about | contact
    Route::get('content/{section}', [ProfileController::class, 'edit'])->name('content.edit')->whereIn('section', ['profile', 'about', 'contact']);
    Route::put('content/{section}', [ProfileController::class, 'update'])->name('content.update')->whereIn('section', ['profile', 'about', 'contact']);

    foreach ([
        'stats' => ProfileStatController::class,
        'skills' => SkillController::class,
        'skill-categories' => SkillCategoryController::class,
        'projects' => ProjectController::class,
        'project-categories' => ProjectCategoryController::class,
        'experiences' => ExperienceController::class,
        'educations' => EducationController::class,
        'certifications' => CertificationController::class,
        'services' => ServiceController::class,
        'social-links' => SocialLinkController::class,
    ] as $uri => $controller) {
        Route::resource($uri, $controller)->except('show')->parameters([$uri => 'id'])->whereNumber('id');
        Route::patch("{$uri}/{id}/toggle", [$controller, 'toggle'])->name("{$uri}.toggle")->whereNumber('id');
    }

    Route::get('media', [MediaController::class, 'index'])->name('media.index');
    Route::post('media', [MediaController::class, 'store'])->name('media.store');
    Route::get('media/{media}/edit', [MediaController::class, 'edit'])->name('media.edit');
    Route::put('media/{media}', [MediaController::class, 'update'])->name('media.update');
    Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');

    Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [MessageController::class, 'show'])->name('messages.show');
    Route::patch('messages/{message}', [MessageController::class, 'update'])->name('messages.update');
    Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

    Route::get('settings/{group?}', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings/{group}', [SettingController::class, 'update'])->name('settings.update');

    Route::get('account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('account', [AccountController::class, 'update'])->name('account.update');
    Route::put('account/password', [AccountController::class, 'password'])->name('account.password');
});
