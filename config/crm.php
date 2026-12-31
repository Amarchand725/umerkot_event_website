<?php

return [
    'base_url' => env('CRM_API_BASE_URL'),
    'token' => env('CRM_API_TOKEN'),
    'timeout' => env('CRM_API_TIMEOUT', 10),

    // Change these paths to match the actual routes exposed by your CRM.
    'endpoints' => [
        'settings' => env('CRM_SETTINGS_ENDPOINT', 'business-settings'),
        'sliders' => env('CRM_SLIDERS_ENDPOINT', 'sliders'),
        'packages' => env('CRM_PACKAGES_ENDPOINT', 'packages'),
        'services' => env('CRM_SERVICES_ENDPOINT', 'services'),
        'service_detail' => env('CRM_SERVICE_DETAIL_ENDPOINT', 'services/{id}'),
        'gallery' => env('CRM_GALLERY_ENDPOINT', 'galleries'),
        'blogs' => env('CRM_BLOGS_ENDPOINT', 'blogs'),
        'blog_detail' => env('CRM_BLOG_DETAIL_ENDPOINT', 'blogs/{id}'),
        'contact' => env('CRM_CONTACT_ENDPOINT', 'contact-us'),
        'booking' => env('CRM_BOOKING_ENDPOINT'),
        'reviews' => env('CRM_REVIEWS_ENDPOINT', 'reviews'),
        'faqs' => env('CRM_FAQS_ENDPOINT', 'faqs'),
    ],
];
