<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container py-2">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img class="nav-logo" src="{{ (data_get($siteSettings, 'logo_url') ?: asset('assets/images/umerkot-events-logo.jpg')) }}" alt="{{ data_get($siteSettings, 'site_name', 'Umerkot Events') }} logo">
        </a>
        @if (filled(data_get($siteSettings, 'phone')) || filled(data_get($siteSettings, 'email')))
            <div class="d-none d-lg-flex flex-column small me-3">
                @if (filled(data_get($siteSettings, 'phone')))
                    <a class="text-decoration-none text-secondary" href="tel:{{ preg_replace('/[^0-9+]/', '', (string) data_get($siteSettings, 'phone')) }}">{{ data_get($siteSettings, 'phone') }}</a>
                @endif
                @if (filled(data_get($siteSettings, 'email')))
                    <a class="text-decoration-none text-secondary" href="mailto:{{ data_get($siteSettings, 'email') }}">{{ data_get($siteSettings, 'email') }}</a>
                @endif
            </div>
        @endif
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('packages') ? 'active' : '' }}" href="{{ route('packages') }}">Packages</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('blogs.*') ? 'active' : '' }}" href="{{ route('blogs.index') }}">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                </li>
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-ue btn-sm mt-2 mt-lg-0" href="{{ route('booking') }}">Book Your Event</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
