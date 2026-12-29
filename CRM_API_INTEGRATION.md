# Umerkot Events API integration

This website calls the Umerkot Events backend from Laravel using `CrmApiService`. Set `CRM_API_BASE_URL` to the backend origin plus `/api/v1/website/`; for the local setup that is `http://127.0.0.1:8000/api/v1/website/`.

## Available read endpoints

| Purpose | Endpoint |
|---|---|
| Homepage sliders | `sliders` |
| Packages | `packages` |
| Services | `services` |
| Gallery | `galleries` |
| Blog list | `blogs` |
| Blog detail | `blogs/{id}` using a ULID |
| Reviews | `reviews` |
| FAQs | `faqs` |

Collection responses use Laravel's resource shape: `{ "data": [...], "links": {...}, "meta": {...}, "success": true }`. Individual resources use `{ "data": {...}, "success": true }`.

The website maps the backend resources as follows:

- Sliders provide `title`, `description`, and `image_url`.
- Services provide `id`, `name`, `description`, `price`, and optional `unit`.
- Packages provide `id`, `name`, `description`, `price`, and `items`.
- Gallery entries provide `title` and nested `images` with `title` and `url`.
- Blogs provide `id` (ULID), `title`, `description`, and `image_url`.
- Reviews provide `customer_name`, `rating`, and `message`.
- FAQs provide `question` and `answer`.

## Forms

The backend route table currently has no settings, contact, or booking endpoints. Contact and booking submissions remain unconfigured; the website will not claim a request was sent until the backend exposes those POST routes.

## Configuration

Keep `CRM_API_TOKEN` private in the website `.env`. The current public read routes do not require a token. Use HTTPS for a production backend. The API's list endpoints support an optional `per_page` query parameter (1 to 100).
