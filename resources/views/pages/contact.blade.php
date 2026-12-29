@extends('layouts.app')
@section('title', 'Contact Us | Umerkot Events')
@section('meta_description', 'Umerkot Events - event planning, stage decoration, sound, lighting and tent services in Umerkot, Sindh.')
@section('content')
<section class="page-hero">
    <div class="container position-relative">
        <div class="hero-kicker">
            Get in touch
        </div>
        <h1 class="mt-2">
            Let's Talk About<br><span style="color:#f0c4d3">Your Next Event.</span>
        </h1>
        <p class="text-white-50 col-lg-7 mt-3">
            Have a question or want a quotation? Reach out to the Umerkot Events team.
        </p>
    </div>
</section>
<section class="section-pad">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="contact-tile">
                    <div class="service-icon mb-3">
                        ⌖
                    </div>
                    <h5>
                        Visit Us
                    </h5>
                    <p class="text-secondary mb-0">
                        {{ data_get($siteSettings, 'address', 'Umerkot, Sindh, Pakistan') }}<br><small>Our location</small>
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-tile">
                    <div class="service-icon mb-3">
                        ☎
                    </div>
                    <h5>
                        Call Us
                    </h5>
                    <p class="text-secondary mb-0">
                        {{ data_get($siteSettings, 'phone', 'Contact us') }}<br><small>Call our team</small>
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-tile">
                    <div class="service-icon mb-3">
                        ✉
                    </div>
                    <h5>
                        Email Us
                    </h5>
                    <p class="text-secondary mb-0">
                        {{ data_get($siteSettings, 'email', 'Contact us') }}<br><small>Email our team</small>
                    </p>
                </div>
            </div>
        </div>
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="section-kicker">
                    Send a message
                </div>
                <h2 class="section-title mt-2">
                    How can we help?
                </h2>
                <form method="POST" action="{{ route('contact.store') }}" class="mt-4">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">
                            Your name
                        </label>
                        <input class="form-control" name="name" value="{{ old('name') }}" required placeholder="Name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            Phone or email
                        </label>
                        <input class="form-control" name="contact" value="{{ old('contact') }}" required placeholder="Contact details">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            Message
                        </label>
                        <textarea class="form-control" name="message" rows="4" required placeholder="Write your message">{{ old('message') }}</textarea>
                    </div>
                    <button class="btn btn-ue">
                        Send Message
                    </button>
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
            <div class="col-lg-7">
                <div class="section-kicker">
                    Follow Our Socials
                </div>
                <h2 class="section-title mt-2">
                    Stay Connected
                </h2>
                <p class="text-secondary">
                    Follow Umerkot Events for event inspiration, new setups and celebration highlights.
                </p>
                <div class="social-links mb-4">
                    <a class="social-link" style="background:#17100c;color:#f5df8a" href="{{ data_get($siteSettings, 'facebook_url', '#') }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a><a class="social-link" style="background:#17100c;color:#f5df8a" href="{{ data_get($siteSettings, 'instagram_url', '#') }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a><a class="social-link" style="background:#17100c;color:#f5df8a" href="{{ data_get($siteSettings, 'tiktok_url', '#') }}" target="_blank" rel="noopener" aria-label="TikTok"><i class="bi bi-tiktok"></i></a><a class="social-link" style="background:#17100c;color:#f5df8a" href="{{ data_get($siteSettings, 'youtube_url', '#') }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                </div>
                <div class="section-kicker">
                    Find us
                </div>
                <h2 class="section-title mt-2">
                    Umerkot, Sindh
                </h2>
                <p class="text-secondary">
                    Replace the map search below with your exact business location or Google Maps embed before publishing.
                </p>
                <iframe class="map-frame" loading="lazy" allowfullscreen src="https://www.google.com/maps?q=Umerkot%2C%20Sindh%2C%20Pakistan&output=embed" title="Map of Umerkot, Sindh, Pakistan"></iframe>
            </div>
        </div>
    </div>
</section>
@endsection
