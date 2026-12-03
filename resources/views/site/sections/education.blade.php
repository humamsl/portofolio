<section class="mt-32" id="education">
    <x-site.heading :title="$settings['education_title']" :subtitle="$settings['education_subtitle']" />
    <div class="mt-14 grid md:grid-cols-2 grid-cols-1 gap-4">
        @foreach ($educations as $item)
            <x-site.timeline-card :title="$item->institution" :subtitle="$item->major" :period="$item->period()" :description="$item->description" :delay="min($loop->iteration * 100, 900)" />
        @endforeach
    </div>
</section>
