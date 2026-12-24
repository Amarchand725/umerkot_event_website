# CRM API integration contract

This website is a Blade frontend. It makes CRM requests from the Laravel server using `CrmApiService`; private API tokens are not sent to the browser.

The endpoint paths below are defaults only. Update the matching `.env` endpoint variable to match the actual CRM routes.

## Read endpoints

| Purpose | `.env` key | Default path |
|---|---|---|
| Website settings | `CRM_SETTINGS_ENDPOINT` | `api/website/settings` |
| Homepage data | `CRM_HOME_ENDPOINT` | `api/website/home` |
| Packages | `CRM_PACKAGES_ENDPOINT` | `api/website/packages` |
| Services | `CRM_SERVICES_ENDPOINT` | `api/website/services` |
| Gallery | `CRM_GALLERY_ENDPOINT` | `api/website/gallery` |
| Blog list | `CRM_BLOGS_ENDPOINT` | `api/website/blogs` |
| Blog detail | `CRM_BLOG_DETAIL_ENDPOINT` | `api/website/blogs/{slug}` |
| Reviews | `CRM_REVIEWS_ENDPOINT` | `api/website/reviews` |
| FAQs | `CRM_FAQS_ENDPOINT` | `api/website/faqs` |

## Write endpoints

| Purpose | `.env` key | Default path |
|---|---|---|
| Contact form | `CRM_CONTACT_ENDPOINT` | `api/website/contact` |
| Booking request | `CRM_BOOKING_ENDPOINT` | `api/website/bookings` |

## Expected JSON response shape

The GET client accepts either a Laravel-style `{ "data": ... }` response or a direct JSON response.

### Website settings

```json
{
  "data": {
    "site_name": "Umerkot Events",
    "logo_url": "https://example.com/logo.png",
    "address": "Umerkot, Sindh, Pakistan",
    "phone": "+923001234567",
    "whatsapp": "+923001234567",
    "whatsapp_url": "https://wa.me/923001234567",
    "email": "info@example.com",
    "facebook_url": "https://facebook.com/example",
    "instagram_url": "https://instagram.com/example",
    "tiktok_url": "https://tiktok.com/@example",
    "youtube_url": "https://youtube.com/@example"
  }
}
```

### Homepage

```json
{
  "data": {
    "sliders": [
      {
        "title": "Make Your Moments Unforgettable",
        "subtitle": "Umerkot Events",
        "description": "Event planning and decoration in Umerkot.",
        "image_url": "https://example.com/slider.jpg",
        "button_text": "Plan Your Event",
        "button_url": "/booking"
      }
    ],
    "reviews": [
      { "review": "Excellent service.", "customer_name": "Customer", "rating": 5 }
    ],
    "faqs": [
      { "question": "How can I book?", "answer": "Submit the booking form." }
    ]
  }
}
```

### Packages

```json
{
  "data": [
    {
      "name": "Gold",
      "slug": "gold",
      "label": "Most Popular",
      "price_label": "Request a quote",
      "description": "A package for your event.",
      "features": ["Stage decoration", "Sound system", "Lighting"]
    }
  ]
}
```

### Services

```json
{
  "data": [
    {
      "name": "Stage Decoration",
      "slug": "stage-decoration",
      "description": "Stage styling and decoration.",
      "image_url": "https://example.com/service.jpg"
    }
  ]
}
```

### Gallery

```json
{
  "data": [
    {
      "title": "Wedding stage",
      "image_url": "https://example.com/gallery.jpg"
    }
  ]
}
```

### Blogs

```json
{
  "data": [
    {
      "title": "Wedding planning guide",
      "slug": "wedding-planning-guide",
      "excerpt": "A short article introduction.",
      "category": "Event planning",
      "reading_time": "5 min read",
      "image_url": "https://example.com/blog.jpg"
    }
  ]
}
```

Blog detail should return one object with `title`, optional `meta_title`, `meta_description`, `category`, `image_url`, and plain-text `content`.

## Form payloads

Contact request:

```json
{
  "name": "Customer name",
  "contact": "Phone or email",
  "message": "Customer message"
}
```

Booking request:

```json
{
  "name": "Customer name",
  "phone": "03001234567",
  "email": "customer@example.com",
  "event_type": "Wedding",
  "event_date": "2027-01-15",
  "expected_guests": 200,
  "location": "Umerkot",
  "services": ["Stage Decoration", "Sound System"],
  "message": "Additional details"
}
```

For successful POST requests, return an HTTP 2xx response. For validation failures, return a 4xx JSON response with a `message` and optional `errors` object. The website displays a success message only after the CRM confirms a successful response.

## Security and operational notes

- Keep `CRM_API_TOKEN` private in the website `.env`.
- Use HTTPS between the website and CRM in production.
- Configure CORS on the CRM only if browser-based clients need it. This Blade integration is server-to-server and does not require public browser CORS.
- Validate and rate-limit contact and booking endpoints in the CRM as well as on this website.
- The CRM should validate the booking date, package/service availability, and all prices. Never trust prices or totals submitted by a browser.
- Use a trusted image host or validate allowed image URL hosts before displaying CRM-provided image URLs.
