<x-site.island name="ProjectShowcase" :data="['items' => $projects->map->toCard()->all(), 'categories' => $projectCategories]">
    <div class="chroma-grid">
        @foreach ($projects as $project)
            <article class="chroma-card" style="--card-border: {{ $project->accent_color }}; --card-gradient: {{ $project->gradient() }}">
                <div class="chroma-img-wrapper">
                    @if ($project->thumbnail)
                        <img src="{{ $project->thumbnail->url() }}" @if ($project->thumbnail->srcset()) srcset="{{ $project->thumbnail->srcset() }}" sizes="320px" @endif
                            width="{{ $project->thumbnail->width }}" height="{{ $project->thumbnail->height }}"
                            alt="{{ $project->thumbnail->alt_text ?: $project->title }}" loading="lazy">
                    @endif
                </div>
                <footer class="chroma-info">
                    <h3 class="name"><a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a></h3>
                    <p class="role">{{ $project->subtitle }}</p>
                </footer>
            </article>
        @endforeach
    </div>
</x-site.island>
