<div class="hero grid md:grid-cols-2 items-center pt-10 xl:gap-0 gap-6 grid-cols-1">
    <div class="min-w-0 animate__animated animate__fadeInUp animate__delay-3s">
        @if ($profile->quote)
            <div class="flex items-center gap-3 mb-6 bg bg-zinc-800 w-fit p-4 rounded-2xl">
                @if ($profile->quoteImage)
                    <img src="{{ $profile->quoteImage->url(400) }}" alt="{{ $profile->quoteImage->alt_text }}" class="w-10 rounded-md">
                @endif
                <q>{{ $profile->quote }}</q>
            </div>
        @endif
        <h1 class="text-[clamp(2.25rem,11.5vw,3rem)] leading-none font-bold mb-6 wrap-break-word">
            <x-site.shiny-text :text="$profile->headline" class="custom-class" />
        </h1>
        <x-site.island name="BlurText" :data="['text' => $profile->short_description, 'delay' => 150, 'animateBy' => 'words', 'direction' => 'top', 'className' => ' mb-6']"><p class="mb-6">{{ $profile->short_description }}</p></x-site.island>
        <div class="flex items-center sm:gap-4 gap-2">
            @if ($profile->cv && $profile->cv_button_text)
                <a href="{{ $profile->cv->url() }}" download="{{ $profile->cv_download_name ?: $profile->cv->original_name }}"
                    class="font-semibold bg-[#1a1a1a] p-4 sm:px-6 rounded-full border border-gray-700 hover:bg-[#222] transition-colors">
                    <x-site.shiny-text :text="$profile->cv_button_text" class="custom-class" />
                </a>
            @endif
            @if ($profile->cta_text && $profile->cta_url)
                <a href="{{ $profile->cta_url }}"
                    class="font-semibold bg-[#1a1a1a] p-4 sm:px-6 rounded-full border border-gray-700 hover:bg-[#222] transition-colors">
                    <x-site.shiny-text :text="$profile->cta_text" class="custom-class" />
                </a>
            @endif
        </div>
    </div>
    <div class="min-w-0 md:ml-auto animate__animated animate__fadeInUp animate__delay-4s">
        <x-site.island name="ProfileCard" :data="[
            'name' => $profile->display_name,
            'title' => $profile->profession,
            'handle' => $profile->handle,
            'status' => $profile->status_text,
            'contactText' => $profile->contact_button_text ?: 'Contact Me',
            'avatarUrl' => $profile->avatar?->url(800) ?? '',
            'miniAvatarUrl' => $profile->avatar?->url(400) ?? '',
            'showUserInfo' => true,
            'enableTilt' => true,
            'enableMobileTilt' => false,
            'contactTarget' => 'contact',
        ]" />
    </div>
</div>
