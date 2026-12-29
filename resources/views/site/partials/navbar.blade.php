@php($base = request()->routeIs('home') ? '' : route('home'))
<nav class="navbar relative z-50 py-7 flex items-center justify-between px-6 md:px-12" aria-label="Main">
    <div class="logo">
        @if ($logo)
            <a href="{{ route('home') }}"><img src="{{ $logo->url() }}" alt="{{ $logo->alt_text ?: $settings['brand_text'] }}" class="h-11 w-auto p-1"></a>
        @else
            <div class="text-3xl font-bold text-white p-1 md:bg-transparent md:text-white">{{ $settings['brand_text'] }}</div>
        @endif
    </div>

    <ul data-navbar-menu
        class="flex items-center sm:gap-10 gap-4
          md:static fixed left-1/2 -translate-x-1/2 md:translate-x-0
          md:opacity-100 bg-white/10 backdrop-blur-md
          md:bg-transparent md:backdrop-blur-none
          p-4 rounded-br-2xl rounded-bl-2xl
          transition-all md:transition-none
          md:visible -top-10 opacity-0 invisible">
        @foreach (['home' => 'Home', 'about' => 'About', 'project' => 'Project', 'contact' => 'Contact'] as $id => $label)
            <li><a href="{{ $base }}#{{ $id }}" class="sm:text-lg text-base font-medium">{{ $label }}</a></li>
        @endforeach
    </ul>
</nav>
