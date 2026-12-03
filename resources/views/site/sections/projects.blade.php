<div class="proyek mt-32 py-10" id="project" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true"></div>
<h2 class="text-center text-4xl font-bold mb-2" data-aos="fade-up" data-aos-duration="1000" data-aos-once="true">{{ $settings['projects_title'] }}</h2>
@if ($settings['projects_subtitle'])
    <p class="text-base/loose text-center opacity-50" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300" data-aos-once="true">{{ $settings['projects_subtitle'] }}</p>
@endif
<div class="proyek-box mt-14">
    <div style="height: auto; position: relative" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400" data-aos-once="true">
        @include('site.partials.project-showcase')
    </div>
    @if ($hasMoreProjects ?? false)
        <div class="text-center mt-10">
            <a href="{{ route('projects.index') }}" class="inline-block font-semibold bg-[#1a1a1a] p-4 px-6 rounded-full border border-gray-700 hover:bg-[#222] transition-colors">
                <x-site.shiny-text text="View All Projects" class="custom-class" />
            </a>
        </div>
    @endif
</div>
