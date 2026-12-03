@php
    $menu = [
        '' => [
            ['Dashboard', 'ri-dashboard-line', route('admin.dashboard'), 'admin.dashboard'],
            ['Pesan', 'ri-mail-line', route('admin.messages.index'), 'admin.messages.*'],
            ['Media', 'ri-image-2-line', route('admin.media.index'), 'admin.media.*'],
        ],
        'Konten' => [
            ['Profile', 'ri-user-line', route('admin.content.edit', 'profile'), 'profile'],
            ['About', 'ri-information-line', route('admin.content.edit', 'about'), 'about'],
            ['Statistik About', 'ri-bar-chart-line', route('admin.stats.index'), 'admin.stats.*'],
            ['Skills', 'ri-tools-line', route('admin.skills.index'), 'admin.skills.*'],
            ['Kategori Skill', 'ri-price-tag-3-line', route('admin.skill-categories.index'), 'admin.skill-categories.*'],
            ['Projects', 'ri-folder-3-line', route('admin.projects.index'), 'admin.projects.*'],
            ['Kategori Project', 'ri-bookmark-line', route('admin.project-categories.index'), 'admin.project-categories.*'],
            ['Services', 'ri-service-line', route('admin.services.index'), 'admin.services.*'],
            ['Experience', 'ri-briefcase-line', route('admin.experiences.index'), 'admin.experiences.*'],
            ['Education', 'ri-graduation-cap-line', route('admin.educations.index'), 'admin.educations.*'],
            ['Certifications', 'ri-award-line', route('admin.certifications.index'), 'admin.certifications.*'],
            ['Social Media', 'ri-share-line', route('admin.social-links.index'), 'admin.social-links.*'],
            ['Contact Information', 'ri-contacts-line', route('admin.content.edit', 'contact'), 'contact'],
        ],
        'Sistem' => [
            ['Pengaturan', 'ri-settings-3-line', route('admin.settings.edit'), 'admin.settings.*'],
            ['Akun', 'ri-shield-user-line', route('admin.account.edit'), 'admin.account.*'],
        ],
    ];
    $isActive = fn (string $p) => str_contains($p, '.') ? request()->routeIs($p) : (request()->routeIs('admin.content.*') && request()->route('section') === $p);
@endphp
<aside class="sidebar" data-sidebar aria-label="Navigasi admin">
    <div class="sidebar-brand">
        <span class="brand-mark">{{ mb_strtoupper(mb_substr(\App\Support\Settings::get('brand_text'), 0, 1)) }}</span>
        <span class="truncate">{{ \App\Support\Settings::get('brand_text') }}</span>
        <button type="button" class="icon-btn ml-auto lg:hidden" data-sidebar-close aria-label="Tutup menu"><i class="ri-close-line"></i></button>
    </div>
    <nav class="sidebar-nav">
        @foreach ($menu as $heading => $links)
            @if ($heading)<p class="sidebar-heading">{{ $heading }}</p>@endif
            @foreach ($links as [$label, $icon, $url, $pattern])
                <a href="{{ $url }}" @class(['sidebar-link', 'is-active' => $isActive($pattern)]) @if ($isActive($pattern)) aria-current="page" @endif>
                    <i class="{{ $icon }}"></i><span class="truncate">{{ $label }}</span>
                    @if ($label === 'Pesan' && $unreadCount)<span class="badge-count">{{ $unreadCount }}</span>@endif
                </a>
            @endforeach
        @endforeach
    </nav>
    <form method="POST" action="{{ route('logout') }}" class="sidebar-footer">
        @csrf
        <button type="submit" class="sidebar-link w-full"><i class="ri-logout-box-r-line"></i>Keluar</button>
    </form>
</aside>
