@extends('layouts.app')
@section('title', 'Services | Umerkot Events')
@section('meta_description', 'Umerkot Events - event planning, stage decoration, sound, lighting and tent services in Umerkot, Sindh.')
@section('content')
<section class="page-hero">
    <div class="container position-relative">
        <div class="hero-kicker">
            What we offer
        </div>
        <h1 class="mt-2">
            Services for Every<br><span style="color:#f0c4d3">Kind of Celebration.</span>
        </h1>
        <p class="text-white-50 col-lg-7 mt-3">
            Flexible event services that can be booked individually or brought together as a complete package.
        </p>
    </div>
</section>
@if (count($services))
    <section class="section-pad">
        <div class="container">
            <div class="row g-4">
                @foreach ($services as $service)
                    @php
                        $serviceName = strtolower((string) data_get($service, 'name', ''));
                        $serviceImage = data_get($service, 'image_url');
                        if (!filled($serviceImage)) {
                            $serviceImage = match (true) {
                                str_contains($serviceName, 'stage'), str_contains($serviceName, 'decor') => 'https://images.unsplash.com/photo-1507504031003-b417219a0?auto=format&fit=crop&w=900&q=80',
                                str_contains($serviceName, 'sound'), str_contains($serviceName, 'music'), str_contains($serviceName, 'audio') => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=900&q=80',
                                str_contains($serviceName, 'light') => 'https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=900&q=80',
                                str_contains($serviceName, 'tent') => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=900&q=80',
                                str_contains($serviceName, 'plan'), str_contains($serviceName, 'coordinat') => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=900&q=80',
                                default => 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=900&q=80',
                            };
                        }
                    @endphp
                    <div class="col-md-6 col-lg-4">
                        <div class="service-card h-100">
                            <img alt="{{ data_get($service, 'name', 'Event service') }}" src="{{ $serviceImage }}" loading="lazy">
                            <div class="card-body">
                                <h5>
                                    {{ data_get($service, 'name') }}
                                </h5>
                                <p class="text-secondary">
                                    {{ data_get($service, 'description') }}
                                </p>
                                <a class="fw-bold" href="{{ route('booking', ['service' => data_get($service, 'id', data_get($service, 'slug'))]) }}" style="color:var(--ue-pink-dark)">Enquire about this service →</a>
                            </div>
                        </div>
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
                    <div class="service-card">
                        <img src="https://images.unsplash.com/photo-1507504031003-b417219a0?auto=format&fit=crop&w=900&q=80" alt="Stage Decoration">
                        <div class="card-body">
                            <h5>
                                Stage Decoration
                            </h5>
                            <p class="text-secondary">
                                Stage backdrops, decorative elements and styling that create a beautiful focal point.
                            </p>
                            <a class="fw-bold" style="color:var(--ue-pink-dark)" href="{{ route('booking') }}">Enquire about this service →</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <img src="https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=900&q=80" alt="Sound System">
                        <div class="card-body">
                            <h5>
                                Sound System
                            </h5>
                            <p class="text-secondary">
                                Audio equipment and sound arrangements for speeches, music and celebrations.
                            </p>
                            <a class="fw-bold" style="color:var(--ue-pink-dark)" href="{{ route('booking') }}">Enquire about this service →</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <img src="https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=900&q=80" alt="Lighting">
                        <div class="card-body">
                            <h5>
                                Lighting
                            </h5>
                            <p class="text-secondary">
                                Ambient and decorative lighting to transform your venue and create the right mood.
                            </p>
                            <a class="fw-bold" style="color:var(--ue-pink-dark)" href="{{ route('booking') }}">Enquire about this service →</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=900&q=80" alt="Tent Services">
                        <div class="card-body">
                            <h5>
                                Tent Services
                            </h5>
                            <p class="text-secondary">
                                Tent and venue setup options for gatherings, weddings and outdoor events.
                            </p>
                            <a class="fw-bold" style="color:var(--ue-pink-dark)" href="{{ route('booking') }}">Enquire about this service →</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=900&q=80" alt="Event Planning">
                        <div class="card-body">
                            <h5>
                                Event Planning
                            </h5>
                            <p class="text-secondary">
                                Planning support, timelines, coordination and help managing event details.
                            </p>
                            <a class="fw-bold" style="color:var(--ue-pink-dark)" href="{{ route('booking') }}">Enquire about this service →</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <img src="https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=900&q=80" alt="Complete Event Setup">
                        <div class="card-body">
                            <h5>
                                Complete Event Setup
                            </h5>
                            <p class="text-secondary">
                                Combine services into one coordinated solution based on your requirements.
                            </p>
                            <a class="fw-bold" style="color:var(--ue-pink-dark)" href="{{ route('booking') }}">Enquire about this service →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
<section class="soft-section section-pad">
    <div class="container text-center">
        <div class="section-kicker">
            Need a custom setup?
        </div>
        <h2 class="section-title mt-2">
            Tell us what you have in mind.
        </h2>
        <p class="section-lead mx-auto">
            We can discuss a combination of services that suits your venue, guest count and budget.
        </p>
        <a href="{{ route('booking') }}" class="btn btn-ue mt-3">Request a Quote</a>
    </div>
</section>
@endsection
