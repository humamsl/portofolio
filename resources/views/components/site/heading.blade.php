@props(['title', 'subtitle' => null])
<h2 class="text-4xl/snug font-bold mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">{{ $title }}</h2>
@if ($subtitle)
    <p class="text-base/loose opacity-50" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300" data-aos-once="true">{{ $subtitle }}</p>
@endif
