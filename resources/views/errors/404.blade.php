@extends('site.layouts.app')

@section('content')
    <div class="py-40 text-center">
        <h1 class="text-6xl font-bold mb-4">404</h1>
        <p class="text-base/loose opacity-50 mb-8">The page you are looking for could not be found.</p>
        <a href="{{ route('home') }}" class="inline-block font-semibold bg-violet-600 p-3 px-5 rounded-full hover:bg-violet-700 transition-colors">Back to Home</a>
    </div>
@endsection
