<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') — Admin</title>
    <link rel="icon" href="{{ \App\Support\Settings::media('favicon_id')?->url() ?? 'data:,' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body>
    <div class="admin-shell">
        @include('admin.partials.sidebar')
        <div class="sidebar-backdrop" data-sidebar-close></div>

        <div class="admin-main">
            <header class="topbar">
                <button type="button" class="icon-btn lg:hidden" data-sidebar-open aria-label="Buka menu"><i class="ri-menu-line"></i></button>
                <div class="min-w-0 flex-1">
                    <h1 class="truncate text-lg font-semibold">@yield('title')</h1>
                </div>
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-ghost"><i class="ri-external-link-line"></i><span class="hidden sm:inline">Lihat website</span></a>
                <a href="{{ route('admin.messages.index') }}" class="icon-btn relative" aria-label="Pesan masuk, {{ $unreadCount }} belum dibaca">
                    <i class="ri-notification-3-line"></i>
                    @if ($unreadCount)<span class="dot">{{ min($unreadCount, 99) }}</span>@endif
                </a>
                <a href="{{ route('admin.account.edit') }}" class="avatar" title="{{ auth()->user()->name }}" aria-label="Akun saya">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</a>
            </header>

            <main class="content">
                @foreach (['success' => 'ri-checkbox-circle-line', 'error' => 'ri-error-warning-line'] as $type => $icon)
                    @if (session($type))
                        <div class="alert alert-{{ $type }}" role="status"><i class="{{ $icon }}"></i><span class="flex-1">{{ session($type) }}</span><button type="button" data-dismiss aria-label="Tutup"><i class="ri-close-line"></i></button></div>
                    @endif
                @endforeach
                @if ($errors->any())
                    <div class="alert alert-error" role="alert"><i class="ri-error-warning-line"></i><span class="flex-1">Periksa kembali isian: {{ $errors->first() }}</span></div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @include('admin.partials.modals')
</body>
</html>
