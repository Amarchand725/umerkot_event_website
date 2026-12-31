@extends('layouts.app')
@section('title', data_get($service, 'name', 'Service') . ' | Umerkot Events')
@section('meta_description', data_get($service, 'description', 'Learn more about our event services in Umerkot.'))
@section('content')
@php
    $serviceName = strtolower((string) data_get($service, 'name', ''));
    $serviceImage = data_get($service, 'image_url');
    if (!filled($serviceImage)) {
        $serviceImage = match (true) {
            str_contains($serviceName, 'stage'), str_contains($serviceName, 'decor') => 'https://images.unsplash.com/photo-1507504031003-b417219a0?auto=format&fit=crop&w=1200&q=85',
            str_contains($serviceName, 'sound'), str_contains($serviceName, 'music'), str_contains($serviceName, 'audio') => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=1200&q=85',
            str_contains($serviceName, 'light') => 'https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=1200&q=85',
            str_contains($serviceName, 'tent') => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1200&q=85',
            str_contains($serviceName, 'plan'), str_contains($serviceName, 'coordinat') => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1200&q=85',
            default => 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1200&q=85',
        };
    }
@endphp
<section class="page-hero">
    <div class="container position-relative">
        <div class="hero-kicker">Our services</div>
        <h1 class="mt-2">{{ data_get($service, 'name', 'Event service') }}</h1>
        <p class="text-white-50 col-lg-7 mt-3">Discover how we can help make your event special.</p>
    </div>
</section>
<section class="section-pad">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <img class="img-fluid rounded-4 shadow-sm w-100" src="{{ $serviceImage }}" alt="{{ data_get($service, 'name', 'Event service') }}" loading="lazy">
            </div>
            <div class="col-lg-6">
                <div class="section-kicker">Umerkot Events</div>
                <h2 class="section-title mt-2">{{ data_get($service, 'name', 'Event service') }}</h2>
                <p class="text-secondary mt-3">{{ data_get($service, 'description', 'Contact our team to discuss this service for your event.') }}</p>
                @if (data_get($service, 'price') !== null)
                    <p class="fw-semibold">Price: {{ number_format((float) data_get($service, 'price'), 2) }}@if (data_get($service, 'unit.name')) / {{ data_get($service, 'unit.name') }}@endif</p>
                @endif
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a class="btn btn-ue" href="{{ route('booking', ['service' => data_get($service, 'id')]) }}">Enquire about this service</a>
                    <a class="btn btn-outline-ue" href="{{ route('services') }}">All services</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
