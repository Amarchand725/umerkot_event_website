<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="@yield('meta_description', 'Umerkot Events - event planning, stage decoration, sound, lighting and tent services in Umerkot, Sindh.')">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>
            @yield('title', data_get($siteSettings, 'site_name', 'Umerkot Events'))
        </title>
        @php
            $faviconSetting = trim((string) data_get($siteSettings, 'favicon', ''));
            $faviconUrl = filter_var($faviconSetting, FILTER_VALIDATE_URL)
                ? $faviconSetting
                : (str_starts_with(ltrim($faviconSetting, '/'), 'storage/') || str_starts_with(ltrim($faviconSetting, '/'), 'assets/')
                    ? asset(ltrim($faviconSetting, '/'))
                    : asset('assets/images/umerkot-events-logo.jpg'));
        @endphp
        <link rel="icon" href="{{ $faviconUrl }}">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
        @stack('styles')
    </head>
    <body>
        @include('partials.navbar')
        @yield('content')
        @include('partials.footer')
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset('assets/js/main.js') }}"></script>
        @stack('scripts')
    </body>
</html>
