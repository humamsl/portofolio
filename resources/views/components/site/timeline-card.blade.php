@props(['title', 'subtitle', 'period' => null, 'description' => null, 'delay' => 100])
<article data-aos="fade-up" data-aos-duration="1000" data-aos-delay="{{ $delay }}" data-aos-once="true"
    class="p-6 border border-zinc-700 rounded-xl bg-zinc-900/60 backdrop-blur-md hover:bg-zinc-800/80 transition-all duration-300 shadow-lg">
    <div class="flex flex-wrap items-start justify-between gap-2">
        <h3 class="text-lg font-semibold">{{ $title }}</h3>
        @if ($period)
            <span class="text-sm text-violet-400">{{ $period }}</span>
        @endif
    </div>
    <p class="text-sm text-zinc-400">{{ $subtitle }}</p>
    @if ($description)
        <p class="mt-3 text-zinc-300 text-base leading-relaxed">{!! nl2br(e($description)) !!}</p>
    @endif
    {{ $slot }}
</article>
