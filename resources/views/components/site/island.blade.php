@props(['name', 'data' => []])
{{-- Titik pasang komponen React. Isi slot = fallback yang dirender server (SEO / tanpa JavaScript). --}}
<div data-island="{{ $name }}" data-props="{{ json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) }}">{{ $slot }}</div>
