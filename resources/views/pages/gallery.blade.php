@extends('layouts.app')
@section('title', 'Gallery | Umerkot Events')
@section('meta_description', 'Umerkot Events - event planning, stage decoration, sound, lighting and tent services in Umerkot, Sindh.')
@section('content')
<section class="page-hero">
    <div class="container position-relative">
        <div class="hero-kicker">
            Our inspiration
        </div>
        <h1 class="mt-2">
            Moments Worth<br><span style="color:#f0c4d3">Remembering.</span>
        </h1>
        <p class="text-white-50 col-lg-7 mt-3">
            A glimpse of the celebrations and creative ideas that inspire our work.
        </p>
    </div>
</section>
@if (count($gallery))
    <section class="section-pad">
        <div class="container">
            <div class="row g-3">
                @foreach ($gallery as $image)
                    <div class="col-6 col-lg-4">
                        <img alt="{{ data_get($image, 'title', 'Umerkot Events gallery') }}" class="gallery-img" src="{{ data_get($image, 'image_url') }}">
                        <div class="small text-secondary mt-2">
                            {{ data_get($image, 'title') }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@else
    <section class="section-pad">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-lg-4">
                    <img class="gallery-img" src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=900&q=80" alt="Wedding celebration">
                    <div class="small text-secondary mt-2">
                        Wedding celebration
                    </div>
                </div>
                <div class="col-6 col-lg-4">
                    <img class="gallery-img" src="https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=900&q=80" alt="Elegant reception">
                    <div class="small text-secondary mt-2">
                        Elegant reception
                    </div>
                </div>
                <div class="col-6 col-lg-4">
                    <img class="gallery-img" src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=900&q=80" alt="Event styling">
                    <div class="small text-secondary mt-2">
                        Event styling
                    </div>
                </div>
                <div class="col-6 col-lg-4">
                    <img class="gallery-img" src="https://images.unsplash.com/photo-1507504031003-b417219a0?auto=format&fit=crop&w=900&q=80" alt="Stage inspiration">
                    <div class="small text-secondary mt-2">
                        Stage inspiration
                    </div>
                </div>
                <div class="col-6 col-lg-4">
                    <img class="gallery-img" src="https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=900&q=80" alt="Lighting and music">
                    <div class="small text-secondary mt-2">
                        Lighting and music
                    </div>
                </div>
                <div class="col-6 col-lg-4">
                    <img class="gallery-img" src="https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=900&q=80" alt="Special occasions">
                    <div class="small text-secondary mt-2">
                        Special occasions
                    </div>
                </div>
                <div class="col-6 col-lg-4">
                    <img class="gallery-img" src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=900&q=80" alt="Table details">
                    <div class="small text-secondary mt-2">
                        Table details
                    </div>
                </div>
                <div class="col-6 col-lg-4">
                    <img class="gallery-img" src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=900&q=80" alt="Celebration venue">
                    <div class="small text-secondary mt-2">
                        Celebration venue
                    </div>
                </div>
                <div class="col-6 col-lg-4">
                    <img class="gallery-img" src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=900&q=80" alt="Wedding decor">
                    <div class="small text-secondary mt-2">
                        Wedding decor
                    </div>
                </div>
            </div>
            <div class="alert alert-light border mt-4 small">
                These are illustrative stock photos. Replace them with your own event photographs to showcase Umerkot Events’ actual work.
            </div>
        </div>
    </section>
@endif
@endsection
