<title>{{ $seo['title'] }}</title>
@if ($seo['description'])
    <meta name="description" content="{{ $seo['description'] }}">
@endif
@if ($settings['meta_keywords'])
    <meta name="keywords" content="{{ $settings['meta_keywords'] }}">
@endif
@if ($settings['meta_author'])
    <meta name="author" content="{{ $settings['meta_author'] }}">
@endif
<meta name="robots" content="{{ $settings['allow_indexing'] === '1' ? 'index, follow' : 'noindex, nofollow' }}">
<link rel="canonical" href="{{ url()->current() }}">

<meta property="og:type" content="{{ $seo['type'] }}">
<meta property="og:site_name" content="{{ $settings['site_title'] }}">
<meta property="og:title" content="{{ $seo['title'] }}">
<meta property="og:url" content="{{ url()->current() }}">
@if ($seo['description'])
    <meta property="og:description" content="{{ $seo['description'] }}">
@endif
@if ($seo['image'])
    <meta property="og:image" content="{{ $seo['image'] }}">
@endif
<meta name="twitter:card" content="{{ $seo['image'] ? 'summary_large_image' : 'summary' }}">

<link rel="icon" href="{{ $favicon?->url() ?? 'data:,' }}">

{{-- Font Poppins (situs) dan Cinzel (nama pada kartu profil) --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

@if ($profile)
    <script type="application/ld+json">{!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $profile->full_name,
        'jobTitle' => $profile->profession,
        'url' => route('home'),
        'image' => $profile->avatar?->url(),
        'sameAs' => $socialLinks->pluck('url')->all(),
    ]), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif

@if ($settings['google_analytics_id'] && app()->isProduction())
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $settings['google_analytics_id'] }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', @json($settings['google_analytics_id']));
    </script>
@endif
