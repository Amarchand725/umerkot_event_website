<?php

namespace App\Http\Controllers;

use App\Services\CrmApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WebsiteController extends Controller
{
    public function __construct(private readonly CrmApiService $crm)
    {
    }

    public function home(): View
    {
        return view('pages.home', [
            'sliders' => $this->crm->get('sliders'),
            'packages' => $this->crm->get('packages'),
            'services' => $this->crm->get('services'),
            'reviews' => $this->crm->get('reviews'),
            'faqs' => $this->crm->get('faqs'),
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function services(): View
    {
        return view('pages.services', ['services' => $this->crm->get('services')]);
    }

    public function serviceShow(string $id): View
    {
        $service = $this->crm->get('service_detail', ['id' => $id]);

        abort_if(empty($service), 404);

        return view('pages.service-show', compact('service'));
    }

    public function packages(): View
    {
        return view('pages.packages', ['packages' => $this->crm->get('packages')]);
    }

    public function gallery(): View
    {
        $gallery = collect($this->crm->get('gallery'))
            ->flatMap(fn ($item) => collect(data_get($item, 'images', []))->map(fn ($image) => [
                'title' => data_get($image, 'title', data_get($item, 'title')),
                'image_url' => data_get($image, 'url'),
            ]))
            ->values()
            ->all();

        return view('pages.gallery', compact('gallery'));
    }

    public function blogs(): View
    {
        return view('pages.blogs', ['blogs' => $this->crm->get('blogs')]);
    }

    public function blogShow(string $slug): View
    {
        $blog = $this->crm->get('blog_detail', ['id' => $slug]);

        return view('pages.blog-show', compact('blog', 'slug'));
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'required_without:phone', 'email', 'max:255'],
            'phone' => ['nullable', 'required_without:email', 'string', 'max:40'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $result = $this->crm->submit('contact', $validated);

        if (!$result['success']) {
            return back()->withInput()->withErrors(['crm' => $result['message']]);
        }

        return back()->with('success', 'Thank you. Your message has been sent successfully.');
    }

    public function booking(): View
    {
        return view('pages.booking', ['services' => $this->crm->get('services')]);
    }

    public function bookingStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:190'],
            'event_type' => ['required', 'string', 'max:100'],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'expected_guests' => ['nullable', 'integer', 'min:1'],
            'location' => ['nullable', 'string', 'max:255'],
            'services' => ['nullable', 'array'],
            'services.*' => ['string', 'max:100'],
            'package' => ['nullable', 'string', 'max:100'],
            'service' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:5000'],
        ]);

        $result = $this->crm->submit('booking', $validated);

        if (!$result['success']) {
            return back()->withInput()->withErrors(['crm' => $result['message']]);
        }

        return back()->with('success', 'Thank you. Your booking request has been submitted.');
    }
}
