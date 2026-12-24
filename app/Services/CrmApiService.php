<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class CrmApiService
{
    protected function client(): PendingRequest
    {
        $request = Http::baseUrl(rtrim((string) config('crm.base_url'), '/').'/')
            ->acceptJson()
            ->asJson()
            ->timeout((int) config('crm.timeout', 10))
            ->retry(1, 200, throw: false);

        if (config('crm.token')) {
            $request = $request->withToken(config('crm.token'));
        }

        return $request;
    }

    public function get(string $key, array $query = []): array
    {
        $endpoint = config("crm.endpoints.{$key}");

        if (!$endpoint || !config('crm.base_url')) {
            return [];
        }

        foreach ($query as $parameter => $value) {
            $placeholder = '{'.$parameter.'}';
            if (str_contains($endpoint, $placeholder)) {
                $endpoint = str_replace($placeholder, rawurlencode((string) $value), $endpoint);
                unset($query[$parameter]);
            }
        }

        try {
            $response = $this->client()->get(ltrim($endpoint, '/'), $query);

            if (!$response->successful()) {
                Log::warning('CRM API GET failed', ['key' => $key, 'status' => $response->status()]);
                return [];
            }

            $data = $response->json('data', $response->json());

            return is_array($data) ? $data : [];
        } catch (Throwable $exception) {
            Log::warning('CRM API GET exception', ['key' => $key, 'message' => $exception->getMessage()]);
            return [];
        }
    }

    public function submit(string $key, array $payload): array
    {
        $endpoint = config("crm.endpoints.{$key}");

        if (!$endpoint || !config('crm.base_url')) {
            return ['success' => false, 'message' => 'Website API integration is not configured yet.'];
        }

        try {
            $response = $this->client()->post(ltrim($endpoint, '/'), $payload);

            if ($response->successful()) {
                return ['success' => true, 'data' => $response->json()];
            }

            return [
                'success' => false,
                'message' => $response->json('message') ?? 'We could not submit your request. Please try again.',
                'errors' => $response->json('errors', []),
            ];
        } catch (Throwable $exception) {
            Log::error('CRM API submission exception', ['key' => $key, 'message' => $exception->getMessage()]);
            return ['success' => false, 'message' => 'We could not connect to the booking service. Please try again later.'];
        }
    }

    public function settings(): array
    {
        return cache()->remember('website.crm.settings', now()->addMinutes(10), fn () => $this->get('settings'));
    }

    public function clearSettingsCache(): void
    {
        cache()->forget('website.crm.settings');
    }
}
