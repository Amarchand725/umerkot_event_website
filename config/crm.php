<?php

return [
    'base_url' => env('CRM_API_BASE_URL'),
    'token' => env('CRM_API_TOKEN'),
    'timeout' => env('CRM_API_TIMEOUT', 10),

    // Change these paths to match the actual routes exposed by your CRM.
    'endpoints' => [
        'settings' => env('CRM_SETTINGS_ENDPOINT', 'api/website/settings'),
        'home' => env('CRM_HOME_ENDPOINT', 'api/website/home'),
        'packages' => env('CRM_PACKAGES_ENDPOINT', 'api/website/packages'),
        'services' => env('CRM_SERVICES_ENDPOINT', 'api/website/services'),
        'gallery' => env('CRM_GALLERY_ENDPOINT', 'api/website/gallery'),
        'blogs' => env('CRM_BLOGS_ENDPOINT', 'api/website/blogs'),
        'blog_detail' => env('CRM_BLOG_DETAIL_ENDPOINT', 'api/website/blogs/{slug}'),
        'contact' => env('CRM_CONTACT_ENDPOINT', 'api/website/contact'),
        'booking' => env('CRM_BOOKING_ENDPOINT', 'api/website/bookings'),
        'reviews' => env('CRM_REVIEWS_ENDPOINT', 'api/website/reviews'),
        'faqs' => env('CRM_FAQS_ENDPOINT', 'api/website/faqs'),
    ],
];
