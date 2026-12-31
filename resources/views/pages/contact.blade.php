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
                        @if (filled(data_get($siteSettings, 'phone')))<a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) data_get($siteSettings, 'phone')) }}">{{ data_get($siteSettings, 'phone') }}</a>@else Contact us @endif<br><small>Call our team</small>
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
                        @if (filled(data_get($siteSettings, 'email')))<a href="mailto:{{ data_get($siteSettings, 'email') }}">{{ data_get($siteSettings, 'email') }}</a>@else Contact us @endif<br><small>Email our team</small>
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
                            Email (optional)
                        </label>
                        <input class="form-control" type="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" placeholder="you@example.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            Phone (optional)
                        </label>
                        <input class="form-control" type="tel" name="phone" value="{{ old('phone') }}" maxlength="40" autocomplete="tel" placeholder="Your phone number">
                        <div class="form-text">Please provide an email address or phone number.</div>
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
                @if (collect(['facebook_url', 'instagram_url', 'twitter_url', 'linkedin_url', 'tiktok_url', 'youtube_url', 'whatsapp_url'])->contains(fn ($key) => filled(data_get($siteSettings, $key))))
                    <div class="social-links mb-4">
                        @foreach (['facebook_url' => ['Facebook', 'facebook'], 'instagram_url' => ['Instagram', 'instagram'], 'twitter_url' => ['Twitter', 'twitter'], 'linkedin_url' => ['LinkedIn', 'linkedin'], 'tiktok_url' => ['TikTok', 'tiktok'], 'youtube_url' => ['YouTube', 'youtube'], 'whatsapp_url' => ['WhatsApp', 'whatsapp']] as $key => [$label, $icon])
                            @if (filled(data_get($siteSettings, $key)))
                                <a class="social-link" style="background:#17100c;color:#f5df8a" href="{{ data_get($siteSettings, $key) }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }}"><i class="bi bi-{{ $icon }}"></i></a>
                            @endif
                        @endforeach
                    </div>
                @endif
                <div class="section-kicker">
                    Find us
                </div>
                <h2 class="section-title mt-2">
                    {{ data_get($siteSettings, 'address', 'Umerkot, Sindh') }}
                </h2>
                <p class="text-secondary">
                    Find our business location.
                </p>
                <iframe class="map-frame" loading="lazy" allowfullscreen src="https://www.google.com/maps?q={{ urlencode((string) data_get($siteSettings, 'address', 'Umerkot, Sindh, Pakistan')) }}&output=embed" title="Map of {{ data_get($siteSettings, 'address', 'Umerkot, Sindh, Pakistan') }}"></iframe>
            </div>
        </div>
    </div>
</section>
@endsection
