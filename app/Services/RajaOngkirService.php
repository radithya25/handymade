<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class RajaOngkirService
{
    public function searchDestinations(string $term, int $limit = 10): array
    {
        $term = trim($term);

        if (mb_strlen($term) < 3) {
            return [];
        }

        $cacheKey = 'rajaongkir:destination:' . md5(mb_strtolower($term)) . ':' . $limit;

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $response = Http::withHeaders(['key' => config('services.rajaongkir.key')])
                ->acceptJson()
                ->timeout(10)
                ->get(config('services.rajaongkir.base_url') . '/destination/domestic-destination', [
                    'search' => $term,
                    'limit' => $limit,
                    'offset' => 0,
                ]);
        } catch (ConnectionException $e) {
            return [];
        }

        if (! $response->successful()) {
            return [];
        }

        $data = $response->json('data') ?? [];

        Cache::put($cacheKey, $data, now()->addDay());

        return $data;
    }
}