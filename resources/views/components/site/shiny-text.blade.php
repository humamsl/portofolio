@props(['text', 'speed' => 3])
<div {{ $attributes->class(['shiny-text']) }} style="animation-duration: {{ $speed }}s">{{ $text }}</div>
