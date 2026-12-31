<footer>
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="footer-brand">
                    {{ data_get($siteSettings, 'site_name', 'Umerkot Events') }}
                </div>
                <p class="mt-3 text-white-50">
                    Thoughtful planning, beautiful details and unforgettable celebrations. Your occasion, our passion.
                </p>
                @if (collect(['facebook_url', 'instagram_url', 'twitter_url', 'linkedin_url', 'tiktok_url', 'youtube_url', 'whatsapp_url'])->contains(fn ($key) => filled(data_get($siteSettings, $key))))
                    <div class="social-links d-flex flex-wrap gap-2 mt-4" aria-label="Social media links">
                        @foreach (['facebook_url' => ['Facebook', 'facebook'], 'instagram_url' => ['Instagram', 'instagram'], 'twitter_url' => ['Twitter', 'twitter'], 'linkedin_url' => ['LinkedIn', 'linkedin'], 'tiktok_url' => ['TikTok', 'tiktok'], 'youtube_url' => ['YouTube', 'youtube'], 'whatsapp_url' => ['WhatsApp', 'whatsapp']] as $key => [$label, $icon])
                            @if (filled(data_get($siteSettings, $key)))
                                <a class="social-link" href="{{ data_get($siteSettings, $key) }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }}"><i class="bi bi-{{ $icon }}"></i></a>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="text-white">
                    Explore
                </h6>
                <ul class="list-unstyled lh-lg">
                    <li>
                        <a href="{{ route('about') }}">About us</a>
                    </li>
                    <li>
                        <a href="{{ route('services') }}">Services</a>
                    </li>
                    <li>
                        <a href="{{ route('packages') }}">Packages</a>
                    </li>
                    <li>
                        <a href="{{ route('gallery') }}">Gallery</a>
                    </li>
                    <li>
                        <a href="{{ route('blogs.index') }}">Blog</a>
                    </li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6 class="text-white">
                    Our services
                </h6>
                <ul class="list-unstyled lh-lg">
                    @forelse ($footerServices as $service)
                        @if (filled(data_get($service, 'id')))
                            <li><a href="{{ route('services.show', data_get($service, 'id')) }}">{{ data_get($service, 'name', 'Service') }}</a></li>
                        @endif
                    @empty
                        <li><a href="{{ route('services') }}">View all services</a></li>
                    @endforelse
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="text-white">
                    Get in touch
                </h6>

                <p class="text-white-50 mb-1">
                    {{ data_get($siteSettings, 'address', 'Umerkot, Sindh, Pakistan') }}
                </p>
                @if (filled(data_get($siteSettings, 'phone')))
                    <p class="text-white-50 mb-1">Phone: <a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) data_get($siteSettings, 'phone')) }}">{{ data_get($siteSettings, 'phone') }}</a></p>
                @endif
                @if (filled(data_get($siteSettings, 'email')))
                    <p class="text-white-50 mb-1">Email: <a href="mailto:{{ data_get($siteSettings, 'email') }}">{{ data_get($siteSettings, 'email') }}</a></p>
                @endif
                @if (filled(data_get($siteSettings, 'whatsapp')))
                    <p class="text-white-50">WhatsApp: {{ data_get($siteSettings, 'whatsapp') }}</p>
                @endif
                <a class="btn btn-outline-ue btn-sm mt-2" style="color:#fff" href="{{ route('contact') }}">Contact us</a>
            </div>
        </div>
        <div class="footer-app-promo d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <div class="footer-app-kicker">
                    COMING SOON
                </div>
                <strong>Umerkot Events is coming to your phone.</strong>
                <div class="small text-white-50">
                    Android &amp; iOS app launching soon.
                </div>
                <div class="footer-payment-note">
                    <i class="bi bi-qr-code-scan"></i> Online booking &amp; QR advance payments coming soon.
                </div>
            </div>
            <div class="footer-app-platforms">
                <span><i class="bi bi-android2"></i> Android</span><span><i class="bi bi-apple"></i> iOS</span>
            </div>
        </div>
        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>
                © <span data-year></span> 
                Umerkot Events. All rights reserved.
            </span>
            <span>Designed for celebrations that matter.</span>
        </div>
    </div>
</footer>
