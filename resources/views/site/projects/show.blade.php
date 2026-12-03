@extends('site.layouts.app')

@section('content')
    <article class="pt-10 max-w-4xl mx-auto">
        <a href="{{ route('home') }}#project" class="text-violet-400 hover:text-violet-300 transition-colors"><i class="ri-arrow-left-line" aria-hidden="true"></i> Back to projects</a>

        <h1 class="text-4xl font-bold mt-6 mb-2" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">{{ $project->title }}</h1>
        <p class="text-zinc-400 mb-8">
            {{ implode(' · ', array_filter([$project->category?->is_active ? $project->category->name : null, $project->completed_at?->format('F Y')])) }}
        </p>

        @if ($project->thumbnail)
            <img src="{{ $project->thumbnail->url() }}" width="{{ $project->thumbnail->width }}" height="{{ $project->thumbnail->height }}"
                alt="{{ $project->thumbnail->alt_text ?: $project->title }}" class="w-full rounded-2xl border border-violet-500/50 shadow-2xl shadow-violet-500/20">
        @endif

        <p class="mt-8 text-zinc-300 text-base md:text-lg leading-relaxed">{!! nl2br(e($project->description)) !!}</p>

        @if ($project->technologies)
            <ul class="mt-6 flex flex-wrap gap-2" aria-label="Technologies">
                @foreach ($project->technologies as $technology)
                    <li class="text-sm px-4 py-1 rounded-full border border-zinc-700 bg-zinc-900/60">{{ $technology }}</li>
                @endforeach
            </ul>
        @endif

        <div class="mt-8 flex flex-wrap gap-4">
            @if ($project->repository_url)
                <a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 font-semibold bg-violet-600 p-3 px-5 rounded-full hover:bg-violet-700 transition-colors"><i class="ri-github-line" aria-hidden="true"></i> Source Code</a>
            @endif
            @if ($project->demo_url)
                <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 font-semibold bg-[#1a1a1a] p-3 px-5 rounded-full border border-gray-700 hover:bg-[#222] transition-colors"><i class="ri-external-link-line" aria-hidden="true"></i> Live Demo</a>
            @endif
        </div>

        @if ($project->images->isNotEmpty())
            <div class="mt-12 grid sm:grid-cols-2 grid-cols-1 gap-4">
                @foreach ($project->images as $image)
                    <figure data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
                        <a href="{{ $image->media->url() }}" target="_blank" rel="noopener"><img src="{{ $image->media->url(800) }}" alt="{{ $image->media->alt_text ?: $project->title }}" loading="lazy" class="w-full rounded-xl border border-zinc-700"></a>
                        @if ($image->caption)
                            <figcaption class="mt-2 text-sm text-zinc-400">{{ $image->caption }}</figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        @endif
    </article>
@endsection
