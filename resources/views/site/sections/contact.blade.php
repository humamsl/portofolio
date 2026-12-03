@php
    $showChat = $settings['chat_enabled'] === '1';
    $showForm = $settings['contact_form_enabled'] === '1';
    $contactItems = $settings['contact_info_enabled'] === '1' ? array_filter([
        $profile->email ? ['ri-mail-line', $profile->email, 'mailto:'.$profile->email] : null,
        $profile->whatsappUrl() ? ['ri-whatsapp-line', $profile->whatsapp, $profile->whatsappUrl()] : null,
        $profile->address ? ['ri-map-pin-line', $profile->address, null] : null,
    ]) : [];
@endphp
<div class="kontak mt-32 sm:p-10 p-0" id="contact">
    <h2 class="text-4xl mb-2 font-bold text-center" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">{{ $settings['contact_title'] }}</h2>
    <p class="text-base/loose text-center mb-10 opacity-50" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300" data-aos-once="true">{{ $settings['contact_subtitle'] }}</p>

    @if ($contactItems)
        <ul class="flex flex-wrap justify-center gap-x-8 gap-y-3 mb-10" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">
            @foreach ($contactItems as [$icon, $text, $href])
                <li class="flex items-center gap-2">
                    <i class="{{ $icon }} text-violet-400" aria-hidden="true"></i>
                    @if ($href)
                        <a href="{{ $href }}" class="hover:text-violet-300 transition-colors">{{ $text }}</a>
                    @else
                        <span>{{ $text }}</span>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif

    <div class="flex flex-col md:flex-row gap-8">
        @if ($showChat)
            <div class="flex-1 bg-zinc-800 p-6 rounded-md" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400" data-aos-once="true">
                @if ($firebase)
                    <x-site.island name="ChatRoom" :data="['config' => $firebase, 'title' => $settings['chat_title']]" />
                @else
                    {{-- Firebase belum dikonfigurasi: panel tetap tampil tanpa tombol yang tidak berfungsi. --}}
                    <div class="bg-zinc-900 border border-gray-700 p-6 rounded-xl shadow-lg max-w-xl mx-auto mt-5">
                        <h3 class="text-2xl font-bold text-center mb-4 text-white">{{ $settings['chat_title'] }}</h3>
                        <div class="h-72 overflow-y-auto border border-gray-700 p-3 rounded-lg bg-zinc-800 mb-4 space-y-3"></div>
                        <div class="flex flex-col items-center justify-center gap-4">
                            <p class="text-sm text-gray-400">Chat is currently offline.</p>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        @if ($showForm)
            <div class="flex-1">
                <form action="{{ route('contact.store') }}" method="POST" data-contact-form class="bg-zinc-800 p-10 w-full rounded-md" autocomplete="off"
                    data-aos="fade-up" data-aos-duration="1000" data-aos-delay="500" data-aos-once="true">
                    @csrf
                    {{-- Honeypot anti-bot --}}
                    <div class="hidden" aria-hidden="true">
                        <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>
                    <div class="flex flex-col gap-6">
                        <div class="flex flex-col gap-2">
                            <label for="contact-name" class="font-semibold">Full Name</label>
                            <input type="text" name="name" id="contact-name" value="{{ old('name') }}" maxlength="120" placeholder="Input Name..." class="border border-zinc-500 p-2 rounded-md" required>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="contact-email" class="font-semibold">Email</label>
                            <input type="email" name="email" id="contact-email" value="{{ old('email') }}" maxlength="255" placeholder="Input Email..." class="border border-zinc-500 p-2 rounded-md" required>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="message" class="font-semibold">Message</label>
                            <textarea name="message" id="message" cols="45" rows="7" maxlength="5000" placeholder="Message..." class="border border-zinc-500 p-2 rounded-md" required>{{ old('message') }}</textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="font-semibold bg-[#1a1a1a] p-4 px-6 rounded-full w-full cursor-pointer border border-gray-700 hover:bg-[#222] transition-colors">
                                <x-site.shiny-text text="Send" class="custom-class" />
                            </button>
                        </div>
                        <p data-form-status role="status" aria-live="polite"
                            class="{{ session('contact_success') ? 'text-sm text-center text-green-400' : ($errors->any() ? 'text-sm text-center text-red-400' : 'hidden') }}">{{ session('contact_success') ?? implode(' ', $errors->all()) }}</p>
                    </div>
                </form>
            </div>
        @endif
    </div>
</div>
