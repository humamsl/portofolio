<footer class="mt-32 pb-8 flex flex-col items-center relative z-10">
    <div class="w-full flex flex-col md:flex-row items-center md:justify-between gap-6">
        <div class="text-2xl font-bold order-1 md:order-none">{{ $settings['footer_brand'] }}</div>

        <div class="flex gap-3 order-2 md:order-none">
            @foreach ($socialLinks as $link)
                <a href="{{ $link->url }}" aria-label="{{ $link->platform }}" rel="me noopener"><i class="{{ $link->icon }} ri-2x"></i></a>
            @endforeach
        </div>

        <div class="order-3 md:order-none mt-15 md:mt-0  md:mb-0">
            <x-site.island name="FooterDock" :data="[
                'homeUrl' => route('home'),
                'items' => [
                    ['id' => 'home', 'label' => 'Home'],
                    ['id' => 'about', 'label' => 'About Me'],
                    ['id' => 'project', 'label' => 'Project'],
                ],
            ]" />
        </div>
    </div>

    @if ($settings['footer_info'])
        <p class="mt-10 text-sm text-zinc-400 text-center">{!! nl2br(e($settings['footer_info'])) !!}</p>
    @endif
    @if ($settings['copyright_text'])
        <p class="mt-4 text-sm text-zinc-500 text-center">{{ $settings['copyright_text'] }}</p>
    @endif
</footer>
