@extends('layouts.app')
@section('title', 'Packages | Umerkot Events')
@section('meta_description', 'Umerkot Events - event planning, stage decoration, sound, lighting and tent services in Umerkot, Sindh.')
@section('content')
<section class="page-hero">
    <div class="container position-relative">
        <div class="hero-kicker">
            Our packages
        </div>
        <h1 class="mt-2">
            The Right Setup for<br><span style="color:#f0c4d3">Your Kind of Event.</span>
        </h1>
        <p class="text-white-50 col-lg-7 mt-3">
            Choose a package as a starting point. Final pricing depends on event date, venue, guest count and selected services.
        </p>
    </div>
</section>
@if (count($packages))
    <section class="section-pad">
        <div class="container">
            <div class="row g-4">
                @foreach ($packages as $package)
                    <div class="col-md-4">
                        <div class="package-card h-100">
                            <span class="badge badge-gold rounded-pill mb-3">{{ data_get($package, 'label', 'Package') }}</span>
                            <h3>
                                {{ data_get($package, 'name') }}
                            </h3>
                            <div class="package-price">
                                {{ data_get($package, 'price_label', data_get($package, 'price') !== null ? number_format((float) data_get($package, 'price'), 2) : 'Request a quote') }}
                            </div>
                            <p class="text-secondary">
                                {{ data_get($package, 'description') }}
                            </p>
                            @php($features = data_get($package, 'features', data_get($package, 'items', [])))
                            @if (is_array($features) && count($features))
                                <ul>
                                    @foreach ($features as $feature)
                                        <li>
                                            {{ is_array($feature) ? data_get($feature, 'name') : $feature }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                            <a class="btn btn-ue w-100" href="{{ route('booking', ['package' => data_get($package, 'id', data_get($package, 'slug'))]) }}">Choose Package</a>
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
                <div class="col-md-4">
                    <div class="package-card ">
                        <span class="badge badge-gold rounded-pill mb-3">Essential</span>
                        <h3>
                            Silver
                        </h3>
                        <div class="package-price">
                            Custom quote
                        </div>
                        <p class="text-secondary">
                            A flexible package tailored to your celebration.
                        </p>
                        <ul>
                            <li>
                                Basic event setup
                            </li>
                            <li>
                                Standard stage arrangement
                            </li>
                            <li>
                                Essential sound system
                            </li>
                            <li>
                                Basic lighting
                            </li>
                        </ul>
                        <a href="{{ route('booking', ['package' => 'silver']) }}" class="btn btn-outline-ue w-100">Choose Silver</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="package-card featured">
                        <span class="badge text-bg-dark rounded-pill mb-3">Most Popular</span>
                        <h3>
                            Gold
                        </h3>
                        <div class="package-price">
                            Custom quote
                        </div>
                        <p class="text-secondary">
                            A flexible package tailored to your celebration.
                        </p>
                        <ul>
                            <li>
                                Enhanced stage decoration
                            </li>
                            <li>
                                Sound and lighting setup
                            </li>
                            <li>
                                Tent arrangement options
                            </li>
                            <li>
                                Event planning support
                            </li>
                        </ul>
                        <a href="{{ route('booking', ['package' => 'gold']) }}" class="btn btn-ue w-100">Choose Gold</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="package-card ">
                        <span class="badge badge-gold rounded-pill mb-3">Premium</span>
                        <h3>
                            Platinum
                        </h3>
                        <div class="package-price">
                            Custom quote
                        </div>
                        <p class="text-secondary">
                            A flexible package tailored to your celebration.
                        </p>
                        <ul>
                            <li>
                                Premium stage and venue styling
                            </li>
                            <li>
                                Complete sound and lighting
                            </li>
                            <li>
                                Full tent setup options
                            </li>
                            <li>
                                Dedicated event coordination
                            </li>
                        </ul>
                        <a href="{{ route('booking', ['package' => 'platinum']) }}" class="btn btn-outline-ue w-100">Choose Platinum</a>
                    </div>
                </div>
            </div>
            <p class="small text-secondary text-center mt-4">
                Package names and inclusions are sample content. Update them with your confirmed services and rates before publishing.
            </p>
        </div>
    </section>
@endif
<section class="soft-section section-pad">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h2 class="section-title">
                    Have a different requirement?
                </h2>
                <p class="text-secondary mb-0">
                    We can prepare a custom quotation based on your event plan and budget.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('booking') }}" class="btn btn-ue">Get a Custom Quote</a>
            </div>
        </div>
    </div>
</section>
@endsection
