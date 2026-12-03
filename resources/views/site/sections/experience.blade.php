<section class="mt-32" id="experience">
    <x-site.heading :title="$settings['experience_title']" :subtitle="$settings['experience_subtitle']" />
    <div class="mt-14 grid md:grid-cols-2 grid-cols-1 gap-4">
        @foreach ($experiences as $item)
            <x-site.timeline-card :title="$item->position" :subtitle="$item->company" :period="$item->period()" :description="$item->description" :delay="min($loop->iteration * 100, 900)" />
        @endforeach
    </div>
</section>
