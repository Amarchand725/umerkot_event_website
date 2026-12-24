@extends('layouts.app')
@section('title', 'Book Your Event | Umerkot Events')
@section('meta_description', 'Umerkot Events - event planning, stage decoration, sound, lighting and tent services in Umerkot, Sindh.')
@section('content')
<section class="page-hero">
    <div class="container position-relative">
        <div class="hero-kicker">
            Let's plan together
        </div>
        <h1 class="mt-2">
            Book Your Event.
        </h1>
        <p class="text-white-50 col-lg-7 mt-3">
            Share a few details and our team can follow up to discuss your event and prepare a quotation.
        </p>
    </div>
</section>
<section class="section-pad">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="feature-card p-4 p-md-5">
                    <h2 class="section-title fs-2">
                        Event Booking Request
                    </h2>
                    <p class="text-secondary">
                        Fields marked * are required.
                    </p>
                    <form method="POST" action="{{ route('booking.store') }}">
                        @csrf
                        <input type="hidden" name="package" value="{{ old('package', request('package')) }}"><input type="hidden" name="service" value="{{ old('service', request('service')) }}">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    Full name *
                                </label>
                                <input class="form-control" required name="name" placeholder="Your full name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    Phone / WhatsApp *
                                </label>
                                <input class="form-control" required type="tel" name="phone" placeholder="03XX XXXXXXX">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    Email (optional)
                                </label>
                                <input class="form-control" type="email" name="email" placeholder="you@example.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    Event type *
                                </label>
                                <select class="form-select" name="event_type" required><option value="">Choose event type</option><option>Wedding</option><option>Engagement</option><option>Birthday</option><option>Corporate event</option><option>Other</option></select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    Event date *
                                </label>
                                <input class="form-control" type="date" name="event_date" min="{{ now()->toDateString() }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    Expected guests
                                </label>
                                <input class="form-control" type="number" name="expected_guests" min="1" placeholder="e.g. 200">
                            </div>
                            <div class="col-12">
                                <label class="form-label">
                                    Event location / venue
                                </label>
                                <input class="form-control" name="location" placeholder="Area, venue or city">
                            </div>
                            <div class="col-12">
                                <label class="form-label">
                                    Services required
                                </label>
                                <div class="row g-2">
                                    <div class="col-sm-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="Stage Decoration" name="services[]" id="s0">
                                            <label class="form-check-label" for="s0">
                                                Stage Decoration
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="Sound System" name="services[]" id="s1">
                                            <label class="form-check-label" for="s1">
                                                Sound System
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="Lighting" name="services[]" id="s2">
                                            <label class="form-check-label" for="s2">
                                                Lighting
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="Tent Services" name="services[]" id="s3">
                                            <label class="form-check-label" for="s3">
                                                Tent Services
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="Event Planning" name="services[]" id="s4">
                                            <label class="form-check-label" for="s4">
                                                Event Planning
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="Complete Event Setup" name="services[]" id="s5">
                                            <label class="form-check-label" for="s5">
                                                Complete Event Setup
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">
                                    Tell us more
                                </label>
                                <textarea class="form-control" name="message" rows="4" placeholder="Describe your event, ideas and budget (optional)"></textarea>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-ue" type="submit">
                                    Send Booking Request
                                </button>
                            </div>
                            <div class="col-12">
                            </div>
                        </div>
                        @if (session('success'))
                            <div class="alert alert-success mt-3" role="status">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger mt-3" role="alert">
                                {{ $errors->first() }}
                            </div>
                        @endif
                    </form>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="section-kicker">
                    What happens next?
                </div>
                <h3 class="section-title fs-2 mt-2">
                    A simple process.
                </h3>
                <div class="gold-line">
                </div>
                <div class="d-flex gap-3 mb-4">
                    <div class="service-icon flex-shrink-0">
                        1
                    </div>
                    <div>
                        <h6>
                            Send your request
                        </h6>
                        <p class="text-secondary small">
                            Tell us about your event and the services you need.
                        </p>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-4">
                    <div class="service-icon flex-shrink-0">
                        2
                    </div>
                    <div>
                        <h6>
                            Discuss the details
                        </h6>
                        <p class="text-secondary small">
                            We contact you to understand your requirements.
                        </p>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <div class="service-icon flex-shrink-0">
                        3
                    </div>
                    <div>
                        <h6>
                            Confirm your event
                        </h6>
                        <p class="text-secondary small">
                            Review the quotation and confirm arrangements.
                        </p>
                    </div>
                </div>
                <div class="alert alert-warning small mt-4">
                    This starter form is front-end only. Connect it to your Laravel CRM booking/inquiry endpoint before going live.
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
