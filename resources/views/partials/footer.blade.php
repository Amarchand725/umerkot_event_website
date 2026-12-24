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
                <div class="social-links d-flex flex-wrap gap-2 mt-4" aria-label="Social media links">
                    <a class="social-link" href="{{ data_get($siteSettings, 'facebook_url', '#') }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a><a class="social-link" href="{{ data_get($siteSettings, 'instagram_url', '#') }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a><a class="social-link" href="{{ data_get($siteSettings, 'tiktok_url', '#') }}" target="_blank" rel="noopener" aria-label="TikTok"><i class="bi bi-tiktok"></i></a><a class="social-link" href="{{ data_get($siteSettings, 'youtube_url', '#') }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="bi bi-youtube"></i></a><a class="social-link" href="{{ data_get($siteSettings, 'whatsapp_url', '#') }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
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
                    <li>
                        Stage & decor
                    </li>
                    <li>
                        Sound system
                    </li>
                    <li>
                        Lighting
                    </li>
                    <li>
                        Tent arrangements
                    </li>
                    <li>
                        Event planning
                    </li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="text-white">
                    Get in touch
                </h6>
                <p class="text-white-50 mb-1">
                    {{ data_get($siteSettings, 'address', 'Umerkot, Sindh, Pakistan') }}
                </p>
                <p class="text-white-50 mb-1">
                    Phone: {{ data_get($siteSettings, 'phone', 'Contact us') }}
                </p>
                <p class="text-white-50">
                    WhatsApp: {{ data_get($siteSettings, 'whatsapp', 'Contact us') }}
                </p>
                <a class="btn btn-outline-ue btn-sm mt-2" href="{{ route('contact') }}">Contact us</a>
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
