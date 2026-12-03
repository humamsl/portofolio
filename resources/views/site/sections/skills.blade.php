<div class="tools mt-32" id="skills">
    <h2 class="text-4xl/snug font-bold mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">{{ $settings['skills_title'] }}</h2>
    @if ($settings['skills_subtitle'])
        <p class="w-2/5 text-base/loose opacity-50" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300" data-aos-once="true">{{ $settings['skills_subtitle'] }}</p>
    @endif

    @php
        $groups = $settings['skills_grouped'] === '1' ? $skills->groupBy(fn ($s) => $s->category->name) : collect(['' => $skills]);
    @endphp
    @foreach ($groups as $group => $items)
        @if ($group !== '')
            <h3 class="mt-10 -mb-8 text-xl font-semibold" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">{{ $group }}</h3>
        @endif
        <div class="tools-box mt-14 grid lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-4">
            @foreach ($items as $skill)
                <div data-aos="fade-up" data-aos-duration="1000" data-aos-delay="{{ min($loop->iteration * 100, 3000) }}" data-aos-once="true"
                    class="flex items-center gap-4 p-4 border border-zinc-700 rounded-xl bg-zinc-900/60 backdrop-blur-md hover:bg-zinc-800/80 transition-all duration-300 group shadow-lg">
                    @if ($skill->icon)
                        <img src="{{ $skill->icon->url(400) }}" alt="{{ $skill->icon->alt_text ?: $skill->name }}" loading="lazy" width="64" height="64"
                            class="w-16 h-16 object-contain bg-zinc-800 p-2 rounded-lg group-hover:bg-zinc-900 transition-all duration-300">
                    @endif
                    <div class="flex flex-col overflow-hidden">
                        <div class="truncate">
                            <x-site.shiny-text :text="$skill->name" class="text-lg font-semibold block" />
                        </div>
                        <p class="text-sm text-zinc-400 truncate">{{ $skill->category->name }}</p>
                        @if ($skill->level !== null && $settings['skills_show_level'] === '1')
                            <div class="mt-2 h-1.5 w-full rounded-full bg-zinc-700" role="meter" aria-valuenow="{{ $skill->level }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $skill->name }}">
                                <div class="h-full rounded-full bg-violet-500" style="width: {{ $skill->level }}%"></div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach
</div>
