@extends('site.layouts.app')

@section('content')
    @include('site.sections.hero')
    @include('site.sections.about')
    @include('site.sections.skills')
    @includeWhen($services->isNotEmpty(), 'site.sections.services')
    @include('site.sections.projects')
    @includeWhen($experiences->isNotEmpty(), 'site.sections.experience')
    @includeWhen($educations->isNotEmpty(), 'site.sections.education')
    @includeWhen($certifications->isNotEmpty(), 'site.sections.certifications')
    @include('site.sections.contact')
@endsection
