@extends('layouts.app')
@section('title', 'Home | Umerkot Events')
@section('meta_description', 'Umerkot Events - event planning, stage decoration, sound, lighting and tent services in Umerkot, Sindh.')
@section('content')
@if (count($sliders))
    <section id="heroSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
            @foreach ($sliders as $index => $slide)
                <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}" aria-label="Slide {{ $index + 1 }}">
                </button>
            @endforeach
        </div>
        <div class="carousel-inner">
            @foreach ($sliders as $index => $slide)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                    <section class="hero" style="--hero-image:url('{{ data_get($slide, 'image_url') }}')">
                        <div class="container py-5">
                            <div class="hero-kicker mb-3">
                                {{ data_get($slide, 'subtitle', 'Umerkot Events') }}
                            </div>
                            <h1>
                                {{ data_get($slide, 'title') }}
                            </h1>
                            <p class="my-4">
                                {{ data_get($slide, 'description') }}
                            </p>
                            <a href="{{ data_get($slide, 'button_url', route('booking')) }}" class="btn btn-ue">{{ data_get($slide, 'button_text', 'Plan Your Event') }}</a>
                        </div>
                    </section>
                </div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </section>
@else
    <section id="heroSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="0" class="active">
            </button>
            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="1">
            </button>
            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="2">
            </button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <section class="hero" style="--hero-image:url('https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=2000&q=85')">
                    <div class="container py-5">
                        <div class="hero-kicker mb-3">
                            Umerkot Events • Plan. Celebrate. Remember.
                        </div>
                        <h1>
                            Make Your Moments <span>Unforgettable.</span>
                        </h1>
                        <p class="my-4">
                            From elegant stages to beautiful lighting and complete event planning, we bring your celebration to life.
                        </p>
                        <a href="{{ route('booking') }}" class="btn btn-ue me-2">Plan Your Event</a><a href="{{ route('services') }}" class="btn btn-outline-light rounded-pill px-4 py-3">Explore Services</a>
                    </div>
                </section>
            </div>
            <div class="carousel-item">
                <section class="hero" style="--hero-image:url('https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=2000&q=85')">
                    <div class="container py-5">
                        <div class="hero-kicker mb-3">
                            Beautiful details. Perfect celebrations.
                        </div>
                        <h1>
                            Every Celebration Deserves <span>Something Special.</span>
                        </h1>
                        <p class="my-4">
                            A trusted event partner for weddings, birthdays, engagements and special occasions.
                        </p>
                        <a href="{{ route('gallery') }}" class="btn btn-ue">View Our Gallery</a>
                    </div>
                </section>
            </div>
            <div class="carousel-item">
                <section class="hero" style="--hero-image:url('https://images.unsplash.com/photo-1507504031003-b417219a0?auto=format&fit=crop&w=2000&q=85')">
                    <div class="container py-5">
                        <div class="hero-kicker mb-3">
                            One team. Every detail.
                        </div>
                        <h1>
                            Your Event, Our <span>Passion.</span>
                        </h1>
                        <p class="my-4">
                            Sound, lighting, tent, stage and event coordination — all in one place.
                        </p>
                        <a href="{{ route('contact') }}" class="btn btn-ue">Talk to Our Team</a>
                    </div>
                </section>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </section>
@endif
<section id="why-choose-us" class="section-pad">
    <div class="container">
        <div class="row align-items-end mb-5 g-3">
            <div class="col-lg-7">
                <div class="section-kicker">
                    The Umerkot Events difference
                </div>
                <h2 class="section-title mt-2">
                    One Team. Every Detail. One Beautiful Celebration.
                </h2>
            </div>
            <div class="col-lg-5">
                <p class="section-lead mb-0">
                    A clear plan, coordinated services and a team that listens to what matters most to you.
                </p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="why-card">
                    <div class="why-number">
                        01
                    </div>
                    <h5 class="mt-3">
                        Personal Planning
                    </h5>
                    <p class="text-secondary mb-0">
                        We start by understanding your event, preferences and budget.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="why-card">
                    <div class="why-number">
                        02
                    </div>
                    <h5 class="mt-3">
                        Services Together
                    </h5>
                    <p class="text-secondary mb-0">
                        Stage, sound, lighting and tent services coordinated in one plan.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="why-card">
                    <div class="why-number">
                        03
                    </div>
                    <h5 class="mt-3">
                        Clear Communication
                    </h5>
                    <p class="text-secondary mb-0">
                        Know what is included, what is planned and what happens next.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="why-card">
                    <div class="why-number">
                        04
                    </div>
                    <h5 class="mt-3">
                        Made for Your Day
                    </h5>
                    <p class="text-secondary mb-0">
                        Flexible arrangements shaped around your occasion and venue.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="soft-section section-pad">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-kicker">
                How it works
            </div>
            <h2 class="section-title mt-2">
                From First Idea to Final Celebration
            </h2>
            <p class="section-lead mx-auto">
                A simple booking journey designed to keep your planning clear.
            </p>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="service-icon mx-auto mb-3">
                    1
                </div>
                <h5>
                    Share Your Vision
                </h5>
                <p class="text-secondary">
                    Tell us your event date, venue, guest count and the services you need.
                </p>
            </div>
            <div class="col-md-4">
                <div class="service-icon mx-auto mb-3">
                    2
                </div>
                <h5>
                    Receive Your Plan
                </h5>
                <p class="text-secondary">
                    Discuss options and receive a tailored quotation for your requirements.
                </p>
            </div>
            <div class="col-md-4">
                <div class="service-icon mx-auto mb-3">
                    3
                </div>
                <h5>
                    Celebrate with Ease
                </h5>
                <p class="text-secondary">
                    Confirm the arrangements and let the event preparation begin.
                </p>
            </div>
        </div>
    </div>
</section>
<section class="section-pad">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-kicker">
                What we do
            </div>
            <h2 class="section-title mt-2">
                Everything You Need to Celebrate
            </h2>
            <p class="section-lead mx-auto">
                Creative ideas, dependable arrangements and thoughtful execution for events of every size.
            </p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <img src="https://images.unsplash.com/photo-1507504031003-b417219a0?auto=format&fit=crop&w=900&q=80" alt="Wedding stage decor">
                    <div class="card-body">
                        <div class="service-icon mb-3">
                            ✦
                        </div>
                        <h5>
                            Stage Decoration
                        </h5>
                        <p class="text-secondary mb-0">
                            Beautiful stage concepts, backdrops and event styling.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <img src="https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=900&q=80" alt="Event sound and lighting">
                    <div class="card-body">
                        <div class="service-icon mb-3">
                            ♫
                        </div>
                        <h5>
                            Sound System
                        </h5>
                        <p class="text-secondary mb-0">
                            Clear sound and professional audio setup for your gathering.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <img src="https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=900&q=80" alt="Event lighting">
                    <div class="card-body">
                        <div class="service-icon mb-3">
                            ✧
                        </div>
                        <h5>
                            Lighting
                        </h5>
                        <p class="text-secondary mb-0">
                            Atmospheric lighting to set the perfect celebration mood.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('services') }}" class="btn btn-outline-ue">See All Services</a>
        </div>
    </div>
</section>
<section class="soft-section section-pad">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img class="img-fluid rounded-4 shadow" src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1100&q=85" alt="Elegant event setup">
            </div>
            <div class="col-lg-6">
                <div class="section-kicker">
                    A little about us
                </div>
                <h2 class="section-title mt-2">
                    We Make Planning Feel Easy.
                </h2>
                <div class="gold-line">
                </div>
                <p class="section-lead">
                    Umerkot Events brings together creative planning and essential event services to help make your special day smooth, beautiful and memorable.
                </p>
                <p class="text-secondary">
                    Whether you are planning a wedding, family celebration or corporate gathering, our team can help coordinate the details from setup to the final moments.
                </p>
                <a href="{{ route('about') }}" class="btn btn-ue mt-2">Discover Our Story</a>
            </div>
        </div>
    </div>
</section>
<section class="section-pad">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-kicker">
                Simple choices
            </div>
            <h2 class="section-title mt-2">
                Packages for Every Celebration
            </h2>
            <p class="section-lead mx-auto">
                Choose a starting point. We can tailor the details to your event and budget.
            </p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="package-card">
                    <span class="badge badge-gold rounded-pill mb-3">Essential</span>
                    <h4>
                        Silver
                    </h4>
                    <div class="package-price">
                        Custom quote
                    </div>
                    <ul>
                        <li>
                            Basic event setup
                        </li>
                        <li>
                            Essential sound arrangement
                        </li>
                        <li>
                            Standard lighting
                        </li>
                        <li>
                            Event-day coordination
                        </li>
                    </ul>
                    <a href="{{ route('booking') }}" class="btn btn-outline-ue w-100">Request Details</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="package-card featured">
                    <span class="badge text-bg-dark rounded-pill mb-3">Most Popular</span>
                    <h4>
                        Gold
                    </h4>
                    <div class="package-price">
                        Custom quote
                    </div>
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
                    <a href="{{ route('booking') }}" class="btn btn-ue w-100">Request Details</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="package-card">
                    <span class="badge badge-gold rounded-pill mb-3">Premium</span>
                    <h4>
                        Platinum
                    </h4>
                    <div class="package-price">
                        Custom quote
                    </div>
                    <ul>
                        <li>
                            Premium event styling
                        </li>
                        <li>
                            Complete sound and lighting
                        </li>
                        <li>
                            Full tent and stage setup
                        </li>
                        <li>
                            Complete event coordination
                        </li>
                    </ul>
                    <a href="{{ route('booking') }}" class="btn btn-outline-ue w-100">Request Details</a>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="app-coming section-pad" aria-labelledby="appComingTitle">
    <div class="container">
        <div class="app-promo-card">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-7">
                    <div class="app-kicker">
                        <span class="app-kicker-dot"></span> THE UMERKOT EVENTS APP
                    </div>
                    <div class="app-coming-label">
                        COMING SOON
                    </div>
                    <h2 id="appComingTitle" class="app-title">
                        Your celebrations,<br><span>closer than ever.</span>
                    </h2>
                    <p class="app-copy">
                        A new way to plan and manage your events is on the way. Soon, you will be able to explore our services, send booking requests and keep up with your event updates right from your phone.
                    </p>
                    <div class="app-platforms">
                        <span><i class="bi bi-android2"></i> Android</span><span><i class="bi bi-apple"></i> iOS</span>
                    </div>
                    <p class="app-note mb-0">
                        Launching soon on Google Play and the App Store.
                    </p>
                </div>
                <div class="col-lg-5">
                    <div class="app-device-wrap" aria-hidden="true">
                        <div class="app-orbit app-orbit-one">
                        </div>
                        <div class="app-orbit app-orbit-two">
                        </div>
                        <div class="app-phone">
                            <div class="app-phone-notch">
                            </div>
                            <div class="app-phone-screen">
                                <div class="app-screen-brand">
                                    UE<span>✦</span>
                                </div>
                                <div class="app-screen-kicker">
                                    PLAN • CELEBRATE
                                </div>
                                <div class="app-screen-title">
                                    Make every<br>moment special.
                                </div>
                                <div class="app-screen-photo">
                                </div>
                                <div class="app-screen-line">
                                </div>
                                <div class="app-screen-line short">
                                </div>
                                <div class="app-screen-button">
                                    Plan your event
                                </div>
                            </div>
                        </div>
                        <div class="app-float-icon app-float-calendar">
                            <i class="bi bi-calendar-heart"></i>
                        </div>
                        <div class="app-float-icon app-float-star">
                            ✦
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="payment-coming section-pad" aria-labelledby="paymentComingTitle">
    <div class="container">
        <div class="payment-promo-card">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="payment-kicker">
                        <i class="bi bi-qr-code-scan"></i> A SIMPLER WAY TO BOOK
                    </div>
                    <div class="payment-coming-label">
                        COMING SOON
                    </div>
                    <h2 id="paymentComingTitle" class="payment-title">
                        Book online. Pay your advance with a QR code.
                    </h2>
                    <p class="payment-copy">
                        Soon, you will be able to send your event booking request, review your approved quotation and pay your advance online using supported banking and mobile wallet apps.
                    </p>
                    <div class="payment-methods">
                        <span><i class="bi bi-phone"></i> Mobile wallets</span><span><i class="bi bi-bank"></i> Bank / Raast</span><span><i class="bi bi-shield-check"></i> Payment verification</span>
                    </div>
                    <p class="payment-note mb-0">
                        Your payment will be confirmed after it is verified by Umerkot Events. Official payment QR details will be shared when this service launches.
                    </p>
                </div>
                <div class="col-lg-4">
                    <div class="payment-qr-art" aria-hidden="true">
                        <div class="payment-qr-frame">
                            <i class="bi bi-qr-code"></i>
                        </div>
                        <div class="payment-qr-caption">
                            SCAN &amp; PAY
                        </div>
                        <div class="payment-qr-sub">
                            QR PAYMENT
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@if (!count($reviews))
    <section class="soft-section section-pad">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-kicker">
                    Kind words
                </div>
                <h2 class="section-title mt-2">
                    What Customers Say
                </h2>
                <p class="section-lead mx-auto">
                    Every celebration is personal. We aim to make every customer feel heard and cared for.
                </p>
            </div>
            <div id="reviewsSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6500">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="review-card text-center">
                                    <div class="review-stars mb-3">
                                        ★★★★★
                                    </div>
                                    <p class="review-quote">
                                        “The team was helpful throughout the planning and paid attention to the little details that made our event feel special.”
                                    </p>
                                    <div class="d-flex align-items-center justify-content-center gap-3 mt-4">
                                        <div class="review-avatar">
                                            C
                                        </div>
                                        <div class="text-start">
                                            <strong>Customer Review</strong>
                                            <div class="small text-secondary">
                                                Wedding celebration
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="review-card text-center">
                                    <div class="review-stars mb-3">
                                        ★★★★★
                                    </div>
                                    <p class="review-quote">
                                        “From the setup to the event atmosphere, everything came together beautifully. Thank you for helping us celebrate.”
                                    </p>
                                    <div class="d-flex align-items-center justify-content-center gap-3 mt-4">
                                        <div class="review-avatar">
                                            C
                                        </div>
                                        <div class="text-start">
                                            <strong>Customer Review</strong>
                                            <div class="small text-secondary">
                                                Family event
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="review-card text-center">
                                    <div class="review-stars mb-3">
                                        ★★★★★
                                    </div>
                                    <p class="review-quote">
                                        “Good coordination and a lovely presentation. We appreciated having the event arrangements managed in one place.”
                                    </p>
                                    <div class="d-flex align-items-center justify-content-center gap-3 mt-4">
                                        <div class="review-avatar">
                                            C
                                        </div>
                                        <div class="text-start">
                                            <strong>Customer Review</strong>
                                            <div class="small text-secondary">
                                                Special occasion
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center gap-2 mt-4">
                    <button class="btn btn-outline-ue btn-sm" type="button" data-bs-target="#reviewsSlider" data-bs-slide="prev">
                        Previous
                    </button>
                    <button class="btn btn-outline-ue btn-sm" type="button" data-bs-target="#reviewsSlider" data-bs-slide="next">
                        Next
                    </button>
                </div>
            </div>
            <p class="text-center small text-secondary mt-3 mb-0">
                Review examples are placeholders. Replace with genuine customer feedback and obtain permission before publishing names or photos.
            </p>
        </div>
    </section>
@endif
@if (!count($faqs))
    <section id="home-faq" class="section-pad">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5">
                    <div class="section-kicker">
                        Good to know
                    </div>
                    <h2 class="section-title mt-2">
                        Frequently Asked Questions
                    </h2>
                    <p class="section-lead">
                        A few quick answers to help you get started. If you have a different question, just contact our team.
                    </p>
                    <a href="{{ route('contact') }}" class="btn btn-outline-ue mt-2">Ask a Question</a>
                </div>
                <div class="col-lg-7">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item faq-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqOne">
                                    How early should I book my event?
                                </button>
                            </h3>
                            <div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We recommend contacting us as early as possible, especially for popular dates. Availability can be discussed when you share your event date.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqTwo">
                                    Can I book only one service?
                                </button>
                            </h3>
                            <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes. You can enquire about individual services such as stage decoration, sound, lighting or tent arrangements, subject to availability.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqThree">
                                    How is the package price calculated?
                                </button>
                            </h3>
                            <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Pricing depends on your event date, venue, guest count, setup requirements and selected services. We provide a tailored quotation after discussing your needs.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item faq-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqFour">
                                    Do you cover locations outside Umerkot?
                                </button>
                            </h3>
                            <div id="faqFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Please share your event location with us. Our team can confirm service availability and any travel or setup arrangements.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
<section class="section-pad pt-0">
    <div class="container">
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
            <div>
                <div class="section-kicker">
                    Ideas & inspiration
                </div>
                <h2 class="section-title mt-2 mb-0">
                    Latest from the Journal
                </h2>
            </div>
            <a href="{{ route('blogs.index') }}" class="btn btn-outline-ue">Visit Our Blog</a>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <article class="blog-card">
                    <img src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=800&q=80" alt="Wedding planning inspiration">
                    <div class="card-body">
                        <div class="blog-meta">
                            EVENT PLANNING
                        </div>
                        <h5 class="mt-2">
                            How to Start Planning a Memorable Wedding
                        </h5>
                        <a href="{{ route('blogs.index') }}" class="fw-bold" style="color:var(--ue-pink-dark)">Read the journal →</a>
                    </div>
                </article>
            </div>
            <div class="col-md-4">
                <article class="blog-card">
                    <img src="https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=800&q=80" alt="Event lighting ideas">
                    <div class="card-body">
                        <div class="blog-meta">
                            DECOR & LIGHTING
                        </div>
                        <h5 class="mt-2">
                            The Difference Great Lighting Makes
                        </h5>
                        <a href="{{ route('blogs.index') }}" class="fw-bold" style="color:var(--ue-pink-dark)">Read the journal →</a>
                    </div>
                </article>
            </div>
            <div class="col-md-4">
                <article class="blog-card">
                    <img src="https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=800&q=80" alt="Event sound checklist">
                    <div class="card-body">
                        <div class="blog-meta">
                            EVENT CHECKLIST
                        </div>
                        <h5 class="mt-2">
                            Your Event-Day Sound Checklist
                        </h5>
                        <a href="{{ route('blogs.index') }}" class="fw-bold" style="color:var(--ue-pink-dark)">Read the journal →</a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
<section class="container pb-5">
    <div class="cta-band d-lg-flex align-items-center justify-content-between gap-4">
        <div>
            <div class="hero-kicker">
                Let's make it happen
            </div>
            <h2 class="section-title text-white mt-2 mb-2">
                Your special day starts here.
            </h2>
            <p class="text-white-50 mb-lg-0">
                Tell us what you are celebrating and we'll help plan the details.
            </p>
        </div>
        <a href="{{ route('booking') }}" class="btn btn-ue flex-shrink-0 mt-3 mt-lg-0">Book Your Event</a>
    </div>
</section>
@if (count($reviews))
    <section class="section-pad soft-section">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-kicker">
                    Testimonials
                </div>
                <h2 class="section-title mt-2">
                    What Our Customers Say
                </h2>
            </div>
            <div class="row g-4">
                @foreach ($reviews as $review)
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card p-4 h-100">
                            <div class="text-warning mb-2">
                                ★★★★★
                            </div>
                            <p class="text-secondary">
                                {{ data_get($review, 'review') }}
                            </p>
                            <strong>{{ data_get($review, 'customer_name', 'Customer') }}</strong>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
@if (count($faqs))
    <section class="section-pad">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-kicker">
                    Questions & answers
                </div>
                <h2 class="section-title mt-2">
                    Frequently Asked Questions
                </h2>
            </div>
            <div class="accordion" id="crmFaqAccordion">
                @foreach ($faqs as $faq)
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#crmFaq{{ $loop->index }}">
                                {{ data_get($faq, 'question') }}
                            </button>
                        </h2>
                        <div id="crmFaq{{ $loop->index }}" class="accordion-collapse collapse" data-bs-parent="#crmFaqAccordion">
                            <div class="accordion-body">
                                {{ data_get($faq, 'answer') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
\n@endsection
