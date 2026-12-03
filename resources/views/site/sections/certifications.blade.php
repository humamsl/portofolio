<section class="mt-32" id="certifications">
    <x-site.heading :title="$settings['certifications_title']" :subtitle="$settings['certifications_subtitle']" />
    <div class="mt-14 grid lg:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-4">
        @foreach ($certifications as $item)
            <x-site.timeline-card :title="$item->name" :subtitle="$item->issuer" :period="$item->issued_at->format('M Y')" :delay="min($loop->iteration * 100, 900)">
                @if ($item->file?->isImage())
                    <img src="{{ $item->file->url(800) }}" alt="{{ $item->file->alt_text ?: $item->name }}" loading="lazy" class="mt-4 w-full rounded-lg object-cover">
                @endif
                @if ($item->credential_number)
                    <p class="mt-3 text-sm text-zinc-400">No. {{ $item->credential_number }}</p>
                @endif
                <div class="mt-3 flex flex-wrap gap-4 text-sm text-violet-400">
                    @if ($item->credential_url)
                        <a href="{{ $item->credential_url }}" target="_blank" rel="noopener noreferrer" class="hover:text-violet-300"><i class="ri-external-link-line"></i> Credential</a>
                    @endif
                    @if ($item->file)
                        <a href="{{ $item->file->url() }}" target="_blank" rel="noopener" class="hover:text-violet-300"><i class="ri-file-line"></i> View certificate</a>
                    @endif
                </div>
            </x-site.timeline-card>
        @endforeach
    </div>
</section>
