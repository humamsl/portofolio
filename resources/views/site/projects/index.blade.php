@extends('site.layouts.app')

@section('content')
    <div class="pt-10" id="project">
        <h1 class="text-center text-4xl font-bold mb-2" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">{{ $settings['projects_title'] }}</h1>
        @if ($settings['projects_subtitle'])
            <p class="text-base/loose text-center opacity-50" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300" data-aos-once="true">{{ $settings['projects_subtitle'] }}</p>
        @endif
    </div>
    <div class="proyek-box mt-14" style="position: relative" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400" data-aos-once="true">
        @include('site.partials.project-showcase')
    </div>
@endsection
