<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Login — Admin</title>
    <link rel="icon" href="{{ \App\Support\Settings::media('favicon_id')?->url() ?? 'data:,' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="login-body">
    <main class="login-card">
        <span class="brand-mark mx-auto">{{ mb_strtoupper(mb_substr(\App\Support\Settings::get('brand_text'), 0, 1)) }}</span>
        <h1 class="mt-4 text-center text-xl font-semibold">Masuk ke Dashboard</h1>
        <p class="mt-1 text-center text-sm text-slate-500">Khusus administrator website.</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf
            <div class="field">
                <label class="label" for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="input" autocomplete="username" required autofocus>
                @error('email')<p class="error" role="alert">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label class="label" for="password">Password</label>
                <input type="password" id="password" name="password" class="input" autocomplete="current-password" required>
                @error('password')<p class="error" role="alert">{{ $message }}</p>@enderror
            </div>
            <label class="switch-row"><input type="checkbox" name="remember" value="1" class="switch"><span>Ingat saya</span></label>
            <button type="submit" class="btn btn-primary w-full justify-center">Masuk</button>
        </form>
        <a href="{{ route('home') }}" class="back-link mt-6 justify-center"><i class="ri-arrow-left-line"></i>Kembali ke website</a>
    </main>
</body>
</html>
