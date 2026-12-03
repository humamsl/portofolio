@php
    $mapped = ['Location' => $profile->location, 'Availability' => $profile->availability, 'Languages' => $profile->languages];
@endphp
<div class="mt-15 mx-auto w-full max-w-[1600px] rounded-3xl border-[5px] border-violet-500/40 shadow-[0_0_30px_rgba(168,85,247,0.4)] bg-gradient-to-br from-[#0a0a0a] via-[#111111] to-[#1a1a1a] p-6" id="about">
    <div class="flex flex-col md:flex-row items-center justify-between gap-10 pt-0 px-8" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
        <div class="basis-full md:basis-7/12 pr-0 md:pr-8 border-b md:border-b-0 md:border-r border-violet-500/30">
            <div class="flex-1 text-left">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-5">{{ $profile->about_title }}</h2>

                <x-site.island name="BlurText" :data="['text' => $profile->about_description, 'delay' => 150, 'animateBy' => 'words', 'direction' => 'top', 'className' => 'text-base md:text-lg leading-relaxed mb-10 text-gray-300']"><p class="text-base md:text-lg leading-relaxed mb-10 text-gray-300">{{ $profile->about_description }}</p></x-site.island>

                @if ($settings['professional_info_enabled'] === '1')
                    @if ($profile->biography)
                        <p class="text-base leading-relaxed mb-8 text-gray-300">{!! nl2br(e($profile->biography)) !!}</p>
                    @endif
                    @if (array_filter($mapped))
                        <dl class="grid sm:grid-cols-2 gap-4 mb-10">
                            @foreach (array_filter($mapped) as $label => $value)
                                <div>
                                    <dt class="text-sm text-violet-400">{{ $label }}</dt>
                                    <dd>{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif
                @endif

                <div class="flex flex-col sm:flex-row items-center sm:justify-between text-center sm:text-left gap-y-8 sm:gap-y-0 mb-4 w-full">
                    @foreach ($stats as $stat)
                        <div @if ($loop->last && $loop->count > 1) data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600" data-aos-once="true" @endif>
                            <div class="text-3xl md:text-4xl mb-1">{{ $stat->value }}<span class="text-violet-500">{{ $stat->suffix }}</span></div>
                            <p>{{ $stat->label }}</p>
                        </div>
                    @endforeach
                </div>

                @if ($profile->tagline)
                    <x-site.shiny-text :text="$profile->tagline" class="text-sm md:text-base text-violet-400" />
                @endif
            </div>
        </div>

        <div class="basis-full md:basis-5/12 pl-0 md:pl-8 overflow-hidden max-w-full flex justify-center ">
            <x-site.island name="Lanyard" :data="[
                'position' => [0, 0, 15],
                'gravity' => [0, -40, 0],
                'model' => asset('assets/card.glb'),
                'strapTexture' => $lanyardTexture?->url() ?? asset('assets/lanyard.png'),
                'cardTexture' => $cardTexture?->url(),
            ]"><div class="lanyard-wrapper" style="width: 200vh; height: 70vh"></div></x-site.island>
        </div>
    </div>
</div>
