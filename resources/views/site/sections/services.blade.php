<section class="mt-32" id="services">
    <x-site.heading :title="$settings['services_title']" :subtitle="$settings['services_subtitle']" />
    <div class="mt-14 grid lg:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-4">
        @foreach ($services as $service)
            <article data-aos="fade-up" data-aos-duration="1000" data-aos-delay="{{ min($loop->iteration * 100, 900) }}" data-aos-once="true"
                class="p-6 border border-zinc-700 rounded-xl bg-zinc-900/60 backdrop-blur-md hover:bg-zinc-800/80 transition-all duration-300 group shadow-lg">
                @if ($service->image)
                    <img src="{{ $service->image->url(400) }}" alt="{{ $service->image->alt_text ?: $service->name }}" loading="lazy" class="w-16 h-16 object-contain bg-zinc-800 p-2 rounded-lg mb-4">
                @elseif ($service->icon)
                    <i class="{{ $service->icon }} ri-2x text-violet-400" aria-hidden="true"></i>
                @endif
                <h3 class="text-lg font-semibold mb-2">{{ $service->name }}</h3>
                <p class="text-sm text-zinc-400 leading-relaxed">{!! nl2br(e($service->description)) !!}</p>
            </article>
        @endforeach
    </div>
</section>
