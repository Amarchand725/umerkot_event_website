@extends('layouts.app')
@section('title', 'Blog | Umerkot Events')
@section('meta_description', 'Umerkot Events')
@section('content')
<section class="page-hero">
    <div class="container position-relative">
        <div class="hero-kicker">
            Ideas & inspiration
        </div>
        <h1 class="mt-2">
            The Umerkot Events<br><span style="color:#f0c4d3">Journal.</span>
        </h1>
        <p class="text-white-50 col-lg-7 mt-3">
            Helpful ideas, planning tips and inspiration for making your next celebration memorable.
        </p>
    </div>
</section>
@if (count($blogs))
    <section class="section-pad">
        <div class="container">
            <div class="row g-4">
                @foreach ($blogs as $blog)
                    <div class="col-md-6 col-lg-4">
                        <article class="blog-card">
                            @if (data_get($blog, 'image_url'))
                                <img alt="{{ data_get($blog, 'title') }}" src="{{ data_get($blog, 'image_url') }}">
                            @endif
                            <div class="card-body">
                                <div class="blog-meta">
                                    {{ data_get($blog, 'category', 'Umerkot Events') }} · {{ data_get($blog, 'reading_time', '') }}
                                </div>
                                <h5 class="mt-2">
                                    {{ data_get($blog, 'title') }}
                                </h5>
                                <p class="text-secondary">
                                    {{ data_get($blog, 'excerpt', data_get($blog, 'description')) }}
                                </p>
                                <a class="fw-bold" href="{{ route('blogs.show', data_get($blog, 'id', data_get($blog, 'slug'))) }}" style="color:var(--ue-pink-dark)">Read article →</a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@else
    <section class="section-pad">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <article class="blog-card">
                        <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=900&q=85" alt="Wedding planning">
                        <div class="card-body">
                            <div class="blog-meta">
                                EVENT PLANNING · 5 MIN READ
                            </div>
                            <h5 class="mt-2">
                                How to Start Planning a Memorable Wedding
                            </h5>
                            <p class="text-secondary">
                                Begin with your guest list, venue, date and the atmosphere you want to create. A clear plan makes every next decision easier.
                            </p>
                            <a href="{{ route('contact') }}" class="fw-bold" style="color:var(--ue-pink-dark)">Plan with us →</a>
                        </div>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4">
                    <article class="blog-card">
                        <img src="https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=900&q=85" alt="Event lighting">
                        <div class="card-body">
                            <div class="blog-meta">
                                DECOR & LIGHTING · 4 MIN READ
                            </div>
                            <h5 class="mt-2">
                                The Difference Great Lighting Makes
                            </h5>
                            <p class="text-secondary">
                                Lighting can change the mood of a venue, highlight key details and help create a warm atmosphere for guests.
                            </p>
                            <a href="{{ route('services') }}" class="fw-bold" style="color:var(--ue-pink-dark)">Explore services →</a>
                        </div>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4">
                    <article class="blog-card">
                        <img src="https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=900&q=85" alt="Event sound">
                        <div class="card-body">
                            <div class="blog-meta">
                                EVENT CHECKLIST · 3 MIN READ
                            </div>
                            <h5 class="mt-2">
                                Your Event-Day Sound Checklist
                            </h5>
                            <p class="text-secondary">
                                Think about microphones, music, speaker placement and a sound check before guests arrive.
                            </p>
                            <a href="{{ route('booking') }}" class="fw-bold" style="color:var(--ue-pink-dark)">Ask for a quote →</a>
                        </div>
                    </article>
                </div>
            </div>
            <div class="alert alert-light border mt-4 small">
                Sample blog articles are included as starter content. Add your own articles and images before publishing.
            </div>
        </div>
    </section>
@endif
@endsection
